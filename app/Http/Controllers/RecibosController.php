<?php

namespace App\Http\Controllers;

use App\CajaSesionDetalles;
use App\Establecimiento\ParametrosDePantalla;
use App\Establecimiento\TalonarioRecibos;
use App\CajaSesiones;
use App\Cargos;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;
use App\FichaTraslados;
use App\Http\Requests\CrearCobroRequest;
use App\Fel\TurnoDeRecibo;
use App\Impl\ReciboFelImpl;
use App\PrintTransacciones;
use App\ReciboDetalles;
use App\Recibos;
use Carbon\Carbon;
use Hashids;
use Illuminate\Http\Request;
use Log;
use App\FelFrases;

class RecibosController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
    private $total = 0;
    private $reciboGenerado = array();

    public function CrearCobro(CrearCobroRequest $request)
    {
        try
        {
            if (session()->get('cajero')->caja->sesion->estado != 2) {
                $this->message = "Usted no tiene permitido estar aqui.";
                $this->result = false;
                $this->statusCode = 200;
            } else {

                $this->recibo($request->all());

                $this->records = $this->reciboGenerado;
                $this->message = "Recibo creado exitosamente.";
                $this->result = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    private function recibo($request)
    {

        return \DB::transaction(function () use ($request) {
            $id_ficha = Hashids::decode($request['id_ficha'])[0];

            $idDocument = intval($request['id_documento']);
            $talonario = $this->talonarioDeLaFicha($id_ficha);

            $recibo = Recibos::create(array_merge([
                'ficha_inscripcion_id' => $id_ficha,
                'id_documento' => $idDocument,
                'caja_sesion_id' => session()->get('cajero')->caja->sesion->id,
                'no_recibo' => Recibos::getDocumentNumber($idDocument, $talonario),
                'vuelto' => $request['vuelto'],
            ], TalonarioRecibos::columna($talonario)));

            if ($recibo) {
                $this->detalle($recibo, $request);
            } else {
                throw new \Exception("No fue posible realizar el cobro");
            }
        });
    }

    private function talonarioDeLaFicha($idFicha)
    {
        $nivel = FichaInscripciones::find($idFicha)->gradoa->grado->nivel;

        return TalonarioRecibos::delNivel(session()->get('PARAMETROS'), $nivel);
    }

    private function certificar($recibo, $idDocument)
    {

        $printTicket = session()->get('PARAMETROS')['IMPRIMIR_RECIBO'] == "TRUE" ? true : false;
        $estadoImpresion = $printTicket ? 1 : 3;

        if (session()->get('PARAMETROS')['EMISOR_FEL'] === "TRUE") {
            $fel = new ReciboFelImpl();
            $responseFel = $fel->toSign($recibo);

            Log::info($responseFel);

            if (!$responseFel['resultado']) {
                $estadoImpresion = 3;
                throw new \Exception("No fue posible certificar el recibo en la SAT." . $responseFel['mensaje']);
            } else {
                $reciboCertificado = $recibo->update([
                    'uuid' => $responseFel['records']['uuid'],
                    'serie' => $responseFel['records']['serie'],
                    'numero' => $responseFel['records']['numero'],
                    'xml_certificado' => $responseFel['records']['xml_certificado'],
                    'xml_enviado' => $responseFel['records']['xml_enviado'],
                ]);

                if (!$reciboCertificado) {
                    throw new \Exception("No fue posible actualizar la certificacion del recibo.");
                }
            }
        }

        $printtransacciones = PrintTransacciones::create([
            'cod_transaccion' => $recibo->id,
            'cod_documento' => $idDocument,
            'fecha_recepcion' => Carbon::now()->format('Y-m-d'),
            'fecha_ejecucion' => Carbon::now()->format('Y-m-d'),
            'estado' => $estadoImpresion,
        ]);

        if (!$printtransacciones) {
            throw new \Exception("No fue posible agregar a la cola de impresion.");
        }

    }

    private function detalle($recibo, $request)
    {
        return \DB::transaction(function () use ($request, $recibo) {

            $recibo_lineas = json_decode($request['recibo_lineas'], true);

            foreach ($recibo_lineas as $key => $linea) {
                $moraAplicada = $linea['mora_aplicada'];
                $montoMora = $moraAplicada ? $linea['monto_mora'] : 0;

                if (!empty($linea['ficha_inscripcion_cargo_id'])) {
                    $ficha_inscripcion_cargo_id = Hashids::decode($linea['ficha_inscripcion_cargo_id'])[0];

                    $ficha_inscripcion_cargo = FichaInscripcionCargos::find($ficha_inscripcion_cargo_id);

                    if ($ficha_inscripcion_cargo->estado == 0) {

                        $detalle = ReciboDetalles::create([
                            'recibo_id' => $recibo->id,
                            'ficha_inscripcion_cargo_id' => $ficha_inscripcion_cargo_id,
                            'monto' => $ficha_inscripcion_cargo->monto,
                            'cantidad' => 1,
                            'estado' => 1,
                            'mora_aplicada' => $moraAplicada,
                            'monto_mora' => $montoMora,
                        ]);

                        $this->cambiarEstadoFichaInscripcionCargo($ficha_inscripcion_cargo);
                        $this->total += ($detalle->monto * $detalle->cantidad) + $detalle->monto_mora;
                    } else {
                        throw new \Exception("Estos cargos ya estan pagados");
                    }
                } else if (!empty($linea['cargo_id'])) {
                    $cargo_id = Hashids::decode($linea['cargo_id'])[0];
                    $id_ficha = Hashids::decode($request['id_ficha'])[0];
                    $monto = $linea['monto'];

                    $nuevoCargoFicha = $this->crearCargoFicha($cargo_id, $id_ficha, $linea, $monto);
                    $detalle = ReciboDetalles::create([
                        'recibo_id' => $recibo->id,
                        'ficha_inscripcion_cargo_id' => $nuevoCargoFicha->id,
                        'monto' => $monto,
                        'cantidad' => $linea['cantidad'],
                        'estado' => 1,
                        'mora_aplicada' => $moraAplicada,
                        'monto_mora' => $montoMora,

                    ]);

                    //$this->cambiarEstadoFichaInscripcionCargo($nuevoCargoFicha);
                    $this->total += ($detalle->monto * $detalle->cantidad) + $detalle->monto_mora;
                }
            }

            if ($detalle) {
                $this->certificar($recibo, intval($request['id_documento']));
                $this->actualizarSesion($recibo);
            } else {
                throw new \Exception("Error, creando el item.");

            }
        });
    }

    private function crearCargoFicha($cargo_id, $id_ficha, $linea, $monto_cliente)
    {
        return \DB::transaction(function () use ($cargo_id, $id_ficha, $linea, $monto_cliente) {

            $tipo_pago_inscripcion = array_key_exists('tipo_pago_inscripcion', $linea) ? $linea['tipo_pago_inscripcion'] : "";
            $fechaLimitePago = Carbon::createFromFormat('d-m-Y', $linea['fecha_limite_pago'])->format('Y-m-d');
            $fechaEfectuoPago = Carbon::now();
            $frecuenciaAplicada = $linea['frecuencia_aplicada'];
            $montoMoraAplicada = $linea['monto_mora_aplicada'];
            $totalMoraAtrasada = $linea['total_mora_atrasada'];

            $cargo = Cargos::find($cargo_id);
            $ficha = FichaInscripciones::find($id_ficha);
            $verificarSiExisteElPago = FichaInscripcionCargos::where('ficha_inscripcion_id', $id_ficha)->where('cargo_id', $cargo_id)->first();
            $array_cargos_inscripciones = Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 ')->get();

            $pendiente_inscripcionPorAbono_en_otro_grado = array();
            $nuevoCargoFicha = array();

            foreach ($array_cargos_inscripciones as $key => $value) {
                $inscripcionenabonofichatraslado = array();
                $fichaparaverificartraslado = $ficha->id;
                $existefichatraslado = false;
                do {
                    $tienefichatraslado = FichaTraslados::where('ficha_inscripcion_id_destino', $fichaparaverificartraslado)->first();
                    if (count($tienefichatraslado) > 0) {

                        $inscripcionenabonofichatraslado = FichaInscripcionCargos::whereRaw('cargo_id = ?  AND (estado = 1 OR estado = 4)AND ficha_inscripcion_id = ?', [$value->id, $tienefichatraslado->ficha_inscripcion_id_origen])->first();

                        $fichaparaverificartraslado = $tienefichatraslado->ficha_inscripcion_id_origen;
                        $existefichatraslado = true;

                    } else {
                        $existefichatraslado = false;
                    }

                } while ($existefichatraslado);

                if ($inscripcionenabonofichatraslado) {
                    $pendiente_inscripcionPorAbono_en_otro_grado = $inscripcionenabonofichatraslado;
                }
            }

            if ($verificarSiExisteElPago) {
                $nuevoCargoFicha = $verificarSiExisteElPago;
                $monto_real = $verificarSiExisteElPago->monto;
                if (!empty($tipo_pago_inscripcion)) {
                    switch ($tipo_pago_inscripcion) {
                        case 1:
                            $nuevoCargoFicha->update([
                                'monto' => $monto_real,
                                'estado' => 1,
                                'fecha_limite_pago' => $fechaLimitePago,
                                'fecha_efectuo_pago' => $fechaEfectuoPago,
                                'frecuencia_aplicada' => $frecuenciaAplicada,
                                'monto_mora_aplicada' => $montoMoraAplicada,
                                'total_mora_atrasada' => $totalMoraAtrasada,
                            ]);
                            break;
                        case 2:
                            $nuevoCargoFicha->update([
                                'monto' => $monto_real,
                                'estado' => 1,
                                'fecha_limite_pago' => $fechaLimitePago,
                                'fecha_efectuo_pago' => $fechaEfectuoPago,
                                'frecuencia_aplicada' => $frecuenciaAplicada,
                                'monto_mora_aplicada' => $montoMoraAplicada,
                                'total_mora_atrasada' => $totalMoraAtrasada,
                            ]);
                            break;
                        case 3:
                            if ($monto_real > $monto_cliente) {
                                $nuevoCargoFicha->update([
                                    'monto' => ($monto_real - $monto_cliente),
                                    'estado' => 4,
                                    'fecha_limite_pago' => $fechaLimitePago,
                                    'fecha_efectuo_pago' => $fechaEfectuoPago,
                                    'frecuencia_aplicada' => $frecuenciaAplicada,
                                    'monto_mora_aplicada' => $montoMoraAplicada,
                                    'total_mora_atrasada' => $totalMoraAtrasada,
                                ]);
                            } else if ($monto_real == $monto_cliente) {
                                $nuevoCargoFicha->update([
                                    'monto' => ($monto_real - $monto_cliente),
                                    'estado' => 5,
                                    'fecha_limite_pago' => $fechaLimitePago,
                                    'fecha_efectuo_pago' => $fechaEfectuoPago,
                                    'frecuencia_aplicada' => $frecuenciaAplicada,
                                    'monto_mora_aplicada' => $montoMoraAplicada,
                                    'total_mora_atrasada' => $totalMoraAtrasada,
                                ]);
                            } else if ($monto_real < $monto_cliente) {
                                throw new \Exception("Usted esta intentando ingresar un monto mas alto , que la deuda de Q." . $monto_real);
                            }
                            break;
                    }

                } else {
                    $nuevoCargoFicha->update([
                        'monto' => $monto_real,
                        'estado' => 1,
                        'fecha_limite_pago' => $fechaLimitePago,
                        'fecha_efectuo_pago' => $fechaEfectuoPago,
                        'frecuencia_aplicada' => $frecuenciaAplicada,
                        'monto_mora_aplicada' => $montoMoraAplicada,
                        'total_mora_atrasada' => $totalMoraAtrasada,
                    ]);
                }
            } else {
                //$monto_real = ($ficha->es_becado == 1 && $cargo->aplica_becados == 1 ? $cargo->monto_becado : $cargo->monto);
                if (count($pendiente_inscripcionPorAbono_en_otro_grado) > 0) {
                    $monto_real = $pendiente_inscripcionPorAbono_en_otro_grado->monto;
                } else {
                    $monto_real = $cargo->monto;
                }

                if (!empty($tipo_pago_inscripcion)) {
                    switch ($tipo_pago_inscripcion) {
                        case 1:
                            $nuevoCargoFicha = FichaInscripcionCargos::create([
                                'ficha_inscripcion_id' => $id_ficha,
                                'cargo_id' => $cargo_id,
                                'monto' => $monto_real,
                                'estado' => 1,
                                'fecha_limite_pago' => $fechaLimitePago,
                                'fecha_efectuo_pago' => $fechaEfectuoPago,
                                'frecuencia_aplicada' => $frecuenciaAplicada,
                                'monto_mora_aplicada' => $montoMoraAplicada,
                                'total_mora_atrasada' => $totalMoraAtrasada,
                            ]);
                            break;
                        case 2:
                            $nuevoCargoFicha = FichaInscripcionCargos::create([
                                'ficha_inscripcion_id' => $id_ficha,
                                'cargo_id' => $cargo_id,
                                'monto' => $monto_real,
                                'estado' => 1,
                                'fecha_limite_pago' => $fechaLimitePago,
                                'fecha_efectuo_pago' => $fechaEfectuoPago,
                                'frecuencia_aplicada' => $frecuenciaAplicada,
                                'monto_mora_aplicada' => $montoMoraAplicada,
                                'total_mora_atrasada' => $totalMoraAtrasada,
                            ]);
                            break;
                        case 3:
                            if ($monto_real > $monto_cliente) {
                                $nuevoCargoFicha = FichaInscripcionCargos::create([
                                    'ficha_inscripcion_id' => $id_ficha,
                                    'cargo_id' => $cargo_id,
                                    'monto' => ($monto_real - $monto_cliente),
                                    'estado' => 4,
                                    'fecha_limite_pago' => $fechaLimitePago,
                                    'fecha_efectuo_pago' => $fechaEfectuoPago,
                                    'frecuencia_aplicada' => $frecuenciaAplicada,
                                    'monto_mora_aplicada' => $montoMoraAplicada,
                                    'total_mora_atrasada' => $totalMoraAtrasada,
                                ]);
                            } else if ($monto_real == $monto_cliente) {
                                $nuevoCargoFicha = FichaInscripcionCargos::create([
                                    'ficha_inscripcion_id' => $id_ficha,
                                    'cargo_id' => $cargo_id,
                                    'monto' => ($monto_real - $monto_cliente),
                                    'estado' => 5,
                                    'fecha_limite_pago' => $fechaLimitePago,
                                    'fecha_efectuo_pago' => $fechaEfectuoPago,
                                    'frecuencia_aplicada' => $frecuenciaAplicada,
                                    'monto_mora_aplicada' => $montoMoraAplicada,
                                    'total_mora_atrasada' => $totalMoraAtrasada,
                                ]);
                            } else if ($monto_real < $monto_cliente) {
                                throw new \Exception("Usted esta intentando ingresar un monto mas alto , que la deuda de Q." . $monto_real);
                            }
                            break;
                    }
                } else {
                    $nuevoCargoFicha = FichaInscripcionCargos::create([
                        'ficha_inscripcion_id' => $id_ficha,
                        'cargo_id' => $cargo_id,
                        'monto' => $monto_real,
                        'estado' => 1,
                        'fecha_limite_pago' => $fechaLimitePago,
                        'fecha_efectuo_pago' => $fechaEfectuoPago,
                        'frecuencia_aplicada' => $frecuenciaAplicada,
                        'monto_mora_aplicada' => $montoMoraAplicada,
                        'total_mora_atrasada' => $totalMoraAtrasada,
                    ]);
                }
            }

            if (count($nuevoCargoFicha) > 0) {
                return $nuevoCargoFicha;
            } else {
                throw new \Exception("Error, creando nuevo cargo a la ficha.");
            }
        });
    }

    private function actualizarSesion($recibo)
    {
        $cajasesion = CajaSesiones::find(session()->get('cajero')->caja->sesion->id);
        $cajasesion->no_transacciones = $cajasesion->no_transacciones + 1;
        $cajasesion->efectivo_cerro = $cajasesion->efectivo_cerro + ($this->total);
        $cajasesion->save();

        if ($cajasesion) {
            $this->crearDetalleSesion($cajasesion, $recibo);
        } else {
            throw new \Exception("No fue posible actualizar la sesion.");
        }
    }

    private function crearDetalleSesion($cajasesion, $recibo)
    {
        return \DB::transaction(function () use ($cajasesion, $recibo) {

            $detalleSesionCaja = CajaSesionDetalles::create([
                'recibo_id' => $recibo->id,
                'caja_sesion_id' => $cajasesion->id,
                'tipo' => 1,
                'monto' => $this->total,
                'descripcion' => "Recibo de pagos.",
            ]);
            if ($detalleSesionCaja) {
                $this->datosRecibo($recibo);
            } else {
                throw new \Exception("No fue posible crear el detalle de la sesion de la caja.");
            }
        });
    }

    private function cambiarEstadoFichaInscripcionCargo($ficha_inscripcion_cargo)
    {
        $ficha_inscripcion_cargo->estado = 1;
        $ficha_inscripcion_cargo->save();

        if ($ficha_inscripcion_cargo) {
            return $ficha_inscripcion_cargo;
        } else {
            throw new \Exception("No fue posible actualizar el pago en la tabla de cargos del estudiante.");
        }
    }

    private function datosRecibo($recibo)
    {
        $datos = array();
        $detalle = array();
        $cargos = array();
        $cargosVarios = array();
        $moneda = new \NumberFormatter('es_GT', \NumberFormatter::CURRENCY);

        $ficha = FichaInscripciones::with('estudiante', 'grado')->find($recibo->ficha_inscripcion_id);
        $reciboDetalle = Recibos::with('detalle')->find($recibo->id);

        $estudiante = $ficha->estudiante->nombre_completo;
        $direccion = $ficha->estudiante->full_address;
        $telefonos = $ficha->estudiante->phones;
        $ciclo = $ficha->grado->ciclo->ciclo;
        $grado = $ficha->grado->grado->nombre . " " . $ficha->grado->seccion->letra . " " . $ficha->grado->grado->descripcion_nivel;

        $nombreCajero = ucfirst(session()->get('cajero')->first_name);
        $apellidoCajero = ucfirst(session()->get('cajero')->last_name);
        $sesionActiva = session()->get('cajero')->caja->sesion_activa;

        $cajero = $nombreCajero[0] . strtok($apellidoCajero, " ") . $sesionActiva;

        $noRecibo = $reciboDetalle->no_recibo;
        $fechaHora = Carbon::createFromFormat('Y-m-d H:i:s', $reciboDetalle->created_at)->format('d-m-Y H:i:s');

        foreach ($reciboDetalle->detalle as $key => $detalle) {
            $cargo = [];
            $subtotal = ($detalle->monto * $detalle->cantidad) + $detalle->monto_mora;
            if (!empty($detalle->ficha_cargo->cargo_grado)) {
                $cargo = [
                    'descripcion' => $detalle->ficha_cargo->cargo_grado->cargo->descripcion,
                    'monto' => $moneda->formatCurrency($detalle->monto, 'GTQ'),
                    'cantidad' => $detalle->cantidad,
                    'aplica_mora' => $detalle->mora_aplicada,
                    'monto_mora' => $detalle->monto_mora,
                    'subtotal' => $moneda->formatCurrency($subtotal, 'GTQ'),
                ];
            } else if (!empty($detalle->ficha_cargo->cargo)) {
                $cargo = [
                    'descripcion' => $detalle->ficha_cargo->cargo->descripcion,
                    'monto' => $moneda->formatCurrency($detalle->monto, 'GTQ'),
                    'cantidad' => $detalle->cantidad,
                    'aplica_mora' => $detalle->mora_aplicada,
                    'monto_mora' => $detalle->monto_mora,
                    'subtotal' => $moneda->formatCurrency($subtotal, 'GTQ'),
                ];
                //array_push($cargosVarios, $varios);
            }
            array_push($cargos, $cargo);
        }

        $detalle = [
            'cargos' => $cargos,
            //'cargos_varios' => $cargosVarios
        ];

        $felFrases = FelFrases::all();
        $frases = array();
        foreach ($felFrases as $key => $value) {
            $frase = [
                "frase" => $value->detalle()->descripcion,
            ];
            array_push($frases, $frase);
        }

        $datos = [
            'carnet' => $ficha->estudiante->carnet,
            'estudiante' => $estudiante,
            'direccion' => $direccion,
            'telefonos' => $telefonos,
            'encargado' => $ficha->estudiante->manager() ? $ficha->estudiante->manager()->nombre_completo : '',
            'ciclo' => $ciclo,
            'grado' => $grado,
            'atendido_por' => $cajero,
            'no_recibo' => $noRecibo,
            'sumatoriasubtotal' => $moneda->formatCurrency($this->total, 'GTQ'),
            'vuelto' => $moneda->formatCurrency($reciboDetalle->vuelto, 'GTQ'),
            'total' => $moneda->formatCurrency(($reciboDetalle->vuelto - $this->total), 'GTQ'),
            'fecha_hora' => $fechaHora,
            'certificate' => $recibo->certificate,
            'uuid' => $recibo->uuid,
            'serie' => $recibo->serie,
            'numero' => $recibo->numero,
            'emisor_fel' => session()->get('PARAMETROS')['EMISOR_FEL'] == 'TRUE',
            'link_fel' => session()->get('PARAMETROS')['CERTIFICADOR.INFILE.URL.DOCUMENTO'] . $recibo->uuid,
            'nombre_comercial' => session()->get('PARAMETROS')['NOMBRE_COMERCIAL'],
            'nombre_emisor' => session()->get('PARAMETROS')['NOMBRE_COMERCIAL'],
            'direccion_comercial' => session()->get('PARAMETROS')['DIRECCION'] . ', ' . session()->get('PARAMETROS')['MUNICIPIO'] . ', ' . session()->get('PARAMETROS')['DEPARTAMENTO'],
            'certificador' => session()->get('PARAMETROS')['CERTIFICADOR.INFILE.NOMBRE'],
            'nit_certificador' => session()->get('PARAMETROS')['CERTIFICADOR.INFILE.NIT'],
            'frases' => $frases,
            'detalle' => $detalle,
            'parametros' => ParametrosDePantalla::delNivel(session()->get('PARAMETROS'), $ficha->grado->grado->nivel),
        ];

        return $this->reciboGenerado = $datos;
    }

    public function show($id)
    {
        try
        {
            //$id = Hashids::decode($idficha)[0];
            $recibo = Recibos::with('cajasesion', 'detalle', 'estudiante')->find($id);
            $moneda = new \NumberFormatter('es_GT', \NumberFormatter::CURRENCY);

            if (count($recibo) > 0) {
                $estudiante = $recibo->estudiante->solo_estudiante;

                $nombreCajero = ucfirst($recibo->cajasesion->caja->cajero->first_name);
                $apellidoCajero = ucfirst($recibo->cajasesion->caja->cajero->last_name);
                $sesionActiva = $recibo->caja_sesion_id;
                $cajero = $nombreCajero[0] . strtok($apellidoCajero, " ") . $sesionActiva;
                $detalle = array();
                $sumatoriasubtotal = 0;
                $vuelto = (!empty($recibo->vuelto)) ? $recibo->vuelto : 0;
                foreach ($recibo->detalle as $llave => $valor) {
                    $sumatoriasubtotal += (($valor['monto'] * $valor['cantidad']) + $valor['monto_mora']);
                    $arrdetalle = array(
                        'cargo' => (!is_null($valor['ficha_cargo']['cargo_grado']) ? $valor['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $valor['ficha_cargo']['cargo']['descripcion']),
                        'monto' => $moneda->formatCurrency($valor['monto'], 'GTQ'),
                        'cantidad' => $valor['cantidad'],
                        'subtotal' => $moneda->formatCurrency($sumatoriasubtotal, 'GTQ'),
                    );
                    array_push($detalle, $arrdetalle);
                }
                $arrayrec = array(
                    'idrecibo' => $recibo->id,
                    'estado' => $recibo->estado,
                    'no_recibo' => $recibo->no_recibo,
                    'cajero' => $cajero,
                    'estudiante' => $estudiante->nombre_completo,
                    'estudiantedireccion' => $estudiante->direccion,
                    'estudiantetelefono' => $estudiante->telefonos,
                    'caja_sesion_id' => $recibo->caja_sesion_id,
                    'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $recibo->created_at)->toDateTimeString(),
                    'sumatoriasubtotal' => $moneda->formatCurrency($sumatoriasubtotal, 'GTQ'),
                    'vuelto' => $moneda->formatCurrency($vuelto, 'GTQ'),
                    'total' => $moneda->formatCurrency(($vuelto - $sumatoriasubtotal), 'GTQ'),
                    'created_format' => $recibo->created_format,
                    'payer' => $recibo->payer,
                    'receiver' => $recibo->receiver,
                    'certificate' => $recibo->certificate,
                    'uuid' => $recibo->uuid,
                    'serie' => $recibo->serie,
                    'numero' => $recibo->numero,
                    'detalles' => (count($detalle) > 0 ? $detalle : array()),
                );
                $this->result = true;
                $this->message = "Los datos se consultaron correctamente";
                $this->statusCode = 200;
                $this->records = $arrayrec;
            } else {
                $this->result = false;
                $this->message = "No existe registros";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function ConsultarRecibosXSesionCaja($idsesion)
    {
        try {
            //$id = Hashids::decode($idsesion)[0];
            $recibos = Recibos::with('estudiante')->where('caja_sesion_id', $idsesion)->orderBy('id', 'desc')->get();
            $arr_recibos = array();
            if (count($recibos) > 0) {
                foreach ($recibos as $key => $value) {
                    array_push($arr_recibos, array(
                        'id' => Hashids::encode($value->id),
                        'no' => $value->no_recibo,
                        'estudiante' => $value->estudiante->solo_estudiante->nombre_completo,
                        'grado' => $value->estudiante->ciclogrado_reporte->gradocompleto,
                        'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                        'fel' => $value->fel,
                        'certificate' => $value->certificate,
                        'uuid' => $value->uuid,
                        'anulado' => $value->estado == 0,
                        'idrecibo' => $value->id,
                    ));
                }
            }

            if (count($arr_recibos) > 0) {
                $this->result = true;
                $this->message = "Se consultaron correctamente los recibos";
                $this->records = $arr_recibos;
                $this->statusCode = 200;
            } else {
                $this->result = false;
                $this->message = "No existen recibos !";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }

    }

    public function RecibosXFicha($idficha)
    {
        try
        {
            $id = Hashids::decode($idficha)[0];
            $recibos = Recibos::where('ficha_inscripcion_id', $id)
                ->orderBy('id', 'desc')
                ->get();
            if (count($recibos) > 0) {
                $this->result = true;
                $this->message = "Los recibos se consultaron correctamente";
                $this->statusCode = 200;
                $this->records = $recibos;
            } else {
                $this->result = false;
                $this->message = "No existe registros";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function AnularRecibo(Request $request)
    {
        $turno = new TurnoDeRecibo($request->id);
        $enTransaccion = false;

        try
        {
            if (!$turno->tomar()) {
                $this->result = false;
                $this->message = "El recibo se está procesando en otro lugar. Espera un momento y revisa la lista.";

                return; // La respuesta la arma el finally
            }

            $recibo = Recibos::find($request->id);

            if ($recibo && $recibo->estado == 0) {
                $this->result = false;
                $this->message = "El recibo #" . $recibo->no_recibo . " ya estaba anulado.";

                return; // La respuesta la arma el finally
            }

            $anulacionEnSat = $this->anularEnLaSat($recibo, $request->motivo);

            // La transacción empieza después de la SAT: así los cobros no esperan, y el saldo y la caja se leen recién ahora
            \DB::beginTransaction();
            $enTransaccion = true;

            $recibo = Recibos::with('cajasesion', 'detalle', 'estudiante')->lockForUpdate()->find($request->id);

            if ($anulacionEnSat && !$recibo->update($anulacionEnSat)) {
                throw new \Exception("No fue posible actualizar la anulacion del recibo.");
            }

            if (count($recibo) > 0) {
                if (count($recibo->detalle) > 0) {
                    $arrayeditados = array();
                    foreach ($recibo->detalle as $key => $value) {
                        $statusupdated = false;
                        $fichainscripcioncargos = FichaInscripcionCargos::with('cargo_grado', 'cargo')->find($value->ficha_inscripcion_cargo_id);
                        if (!empty($fichainscripcioncargos->cargo_grado)) {
                            $editadofichainscripcion = $fichainscripcioncargos->update([
                                'estado' => 0,
                            ]);
                            if ($editadofichainscripcion) {
                                $statusupdated = true;
                            }

                        } else if (!empty($fichainscripcioncargos->cargo)) {

                            switch ($fichainscripcioncargos->estado) {
                                case 1:
                                    $editadofichainscripcion = $fichainscripcioncargos->update([
                                        'estado' => 0,
                                        'monto' => $fichainscripcioncargos->monto,
                                    ]);
                                    break;
                                case 4:
                                    if ($fichainscripcioncargos->monto == 0) {
                                        $editadofichainscripcion = $fichainscripcioncargos->update([
                                            'estado' => 0,
                                            'monto' => ($fichainscripcioncargos->monto + $value->monto),
                                        ]);
                                    } else {
                                        $editadofichainscripcion = $fichainscripcioncargos->update([
                                            'estado' => 4,
                                            'monto' => ($fichainscripcioncargos->monto + $value->monto),
                                        ]);
                                    }
                                    break;
                                case 5:
                                    $editadofichainscripcion = $fichainscripcioncargos->update([
                                        'estado' => 4,
                                        'monto' => ($fichainscripcioncargos->monto + $value->monto),
                                    ]);
                                    break;
                            }

                            if ($editadofichainscripcion) {
                                $statusupdated = true;
                            }
                        }
                        if ($statusupdated) {
                            $editadodetalle = ReciboDetalles::find($value->id)->update([
                                'estado' => 0,
                            ]);

                            if ($editadodetalle) {
                                array_push($arrayeditados, $editadodetalle);
                            }
                        }
                    }

                    if (count($arrayeditados) > 0) {
                        $reciboeditado = $recibo->update([
                            'estado' => 0,
                        ]);

                        if ($reciboeditado) {
                            $this->actualizarSesionReciboAnulado($recibo);
                            \DB::commit();
                            $this->result = true;
                            $this->message = "Recibo #" . $recibo->no_recibo . " Anulado exitosamente !";
                            $this->statusCode = 200;
                            $this->records = $recibo->id;
                        } else {

                            \DB::rollback();
                            $this->result = false;
                            $this->message = "No se pudo anular !";
                            $this->statusCode = 200;
                        }
                    }
                } else {
                    $reciboeditado = $recibo->update([
                        'estado' => 0,
                    ]);

                    if ($reciboeditado) {
                        $this->actualizarSesionReciboAnulado($recibo);
                        \DB::commit();
                        $this->result = true;
                        $this->message = "Recibo" . $reciboeditado->no_recibo . " Anulado exitosamente !";
                        $this->statusCode = 200;
                        $this->records = $recibo->id;
                    } else {
                        \DB::rollback();
                        $this->result = false;
                        $this->message = "El recibo no se pudo anular !";
                        $this->statusCode = 200;
                    }
                }
            } else {
                \DB::rollback();
                $this->result = false;
                $this->message = "El recibo No se pudo anular !";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            if ($enTransaccion) {
                \DB::rollback();
            }
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $turno->soltar();

            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    /** Lo que hay que guardar en el recibo, o nada si el colegio no usa factura electrónica. */
    private function anularEnLaSat($recibo, $motivo)
    {
        if (session()->get('PARAMETROS')['EMISOR_FEL'] !== "TRUE") {
            return [];
        }

        $responseFel = app(ReciboFelImpl::class)->toCancelSign($recibo, $motivo);

        Log::info($responseFel);

        if (!$responseFel['resultado']) {
            throw new \Exception("No fue posible anular el recibo en la SAT. " . $responseFel['mensaje']);
        }

        return [
            'motivo_anulacion' => $motivo,
            'xml_anulacion' => $responseFel['records']['xml_enviado'],
            'fecha_anulacion' => Carbon::now(),
        ];
    }

    private function actualizarSesionReciboAnulado($receipt)
    {
        $cajasesion = CajaSesiones::find($receipt->caja_sesion_id);
        $cajasesion->no_transacciones = $cajasesion->no_transacciones + 1;
        $cajasesion->efectivo_cerro = $cajasesion->efectivo_cerro - ($receipt->total_receipt);
        $cajasesion->save();
        if ($cajasesion) {
            return $cajasesion;
        } else {
            throw new \Exception("No fue posible anular el recibo.");
        }
    }

    public function imprimirRecibosXSesion(Request $request)
    {
        try
        {
            $recibos = json_decode($request->recibos, true);
            $arr_imprimio = array();
            foreach ($recibos as $key => $value) {
                $id = Hashids::decode($value['id'])[0];
                $updatedStatus = PrintTransacciones::where('cod_transaccion', $id)
                    ->first();
                if ($updatedStatus) {
                    $updatedStatus->update([
                        'estado' => 1,
                    ]);

                    if ($updatedStatus) {
                        array_push($arr_imprimio, $id);
                    }
                }
            }

            if (count($arr_imprimio) > 0) {
                $this->result = true;
                $this->message = "Se imprimieron correctamente los recibos";
                $this->statusCode = 200;
            } else {
                $this->result = false;
                $this->message = "No se imprimieron los recibos";
                $this->statusCode = 200;
            }

        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }

    }

}
