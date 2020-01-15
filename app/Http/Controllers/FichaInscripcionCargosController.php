<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;
use App\FichaTraslados;
use App\User;
use App\Cargos;
use Hashids;
use Carbon\Carbon;

class FichaInscripcionCargosController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;


    public function cargosFicha($id)
    {
        try {
            $id = Hashids::decode($id)[0];
            $ficha = FichaInscripciones::with('gradoa', 'cargos', 'estudiante')->find($id);
            if ($ficha) {
                $estudiante = $ficha->estudiante;
                $idficha;
                $ciclo;
                $grado;
                $seccion;
                $jornada;
                $arreglo = array();
                $inscripcion = array();
                $arregloMeses = array();
                $arregloOtros = array();
                $arregloVarios = array();
                $arregloCargosFicha = array();
                $es_becado = 0;
                $inscripcion_pagada = false;
                $inscripcion_pagada_fichaActual = array();
                $inscripcion_pagada_fichaTraslado = array();
                $inscripcion_pagada_fichaAbonoTraslado = array();


                $array_cargos_inscripciones = Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 ')->get();

                foreach ($array_cargos_inscripciones as $key => $value) {
                    $inscripcionpagadafichatraslado = array();
                    $inscripcionenabonofichatraslado = array();
                    $fichaparaverificartraslado = $ficha->id;
                    $existefichatraslado = false;

                    $inscripcionPagada = FichaInscripcionCargos::whereRaw('cargo_id = ?  AND (estado = 1 OR estado = 5) AND ficha_inscripcion_id = ?', [$value->id, $ficha->id])->get();

                    if (count($inscripcionPagada) > 0) {
                        $inscripcion_pagada_fichaActual = $inscripcionPagada;
                    }
                    do {
                        $tienefichatraslado = FichaTraslados::where('ficha_inscripcion_id_destino', $fichaparaverificartraslado)->first();
                        if (count($tienefichatraslado) > 0) {
                            $inscripcionpagadafichatraslado = FichaInscripcionCargos::whereRaw('cargo_id = ?  AND (estado = 1 OR estado = 5)AND ficha_inscripcion_id = ?', [$value->id, $tienefichatraslado->ficha_inscripcion_id_origen])->get();

                            if (count($inscripcionpagadafichatraslado) > 0) {
                                $inscripcion_pagada_fichaTraslado = $inscripcionpagadafichatraslado;
                            }

                            $inscripcionenabonofichatraslado =  FichaInscripcionCargos::whereRaw('cargo_id = ?  AND estado = 4 AND ficha_inscripcion_id = ?', [$value->id, $tienefichatraslado->ficha_inscripcion_id_origen])->first();

                            if (count($inscripcionenabonofichatraslado) > 0) {
                                $inscripcion_pagada_fichaAbonoTraslado = $inscripcionenabonofichatraslado;
                            }
                            $fichaparaverificartraslado = $tienefichatraslado->ficha_inscripcion_id_origen;
                            $existefichatraslado = true;
                        } else {
                            $existefichatraslado = false;
                        }
                    } while ($existefichatraslado);
                }

                if (count($inscripcion_pagada_fichaActual) > 0 || count($inscripcion_pagada_fichaTraslado) > 0) {
                    $inscripcion_pagada = true;
                }

                if (!$inscripcion_pagada) {
                    $inscripcionNormal = Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 AND nivel_aplica = ? ', [$ficha->gradoa->grado->nivel])->first();

                    if (count($inscripcionNormal) > 0) {
                        $inscripcionPromo = Cargos::whereRaw('activo = 1 AND id_cargo_sin_promo = ? AND fecha_fin_promo >= ?', [$inscripcionNormal->id, Carbon::now()->format('Y-m-d') . " 23.59.59"])->first();
                        

                        if (count($inscripcionPromo) > 0) {

                            $yaexisteEnFichaInscripcionCargosPromocion = FichaInscripcionCargos::whereRaw('cargo_id = ? AND ficha_inscripcion_id = ?', [$inscripcionPromo->id, $ficha->id])->first();


                            $inscripconPromoRetornar  = array();
                            

                            if (count($inscripcion_pagada_fichaAbonoTraslado) > 0 && empty($yaexisteEnFichaInscripcionCargosPromocion)) {
                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionPromo->id),
                                    'monto' => $inscripcion_pagada_fichaAbonoTraslado->monto,
                                    'descripcion' => $inscripcionPromo->descripcion,
                                    'mes_pago' => $inscripcionPromo->mes_pago,
                                    'vencio' => $inscripcionPromo->latePay($ficha->grado->ciclo->ciclo),
                                    'cobrar_mora' => $inscripcionPromo->cobrar_mora,
                                    'fecha_limite_pago' => $inscripcionPromo->dateLimitPay($ficha->grado->ciclo->ciclo),
                                    'frecuencia_aplicada' => $inscripcionPromo->frecuenciaAplicada($ficha->grado->ciclo->ciclo),
                                    'monto_mora_aplicada' => $inscripcionPromo->monto_frecuencia,
                                    'total_frecuencia_atrasada' => $inscripcionPromo->totalFrecuenciaAtrasada($ficha->grado->ciclo->ciclo),
                                    'total_mora_atrasada' => $inscripcionPromo->totalMoraAtrasada($ficha->grado->ciclo->ciclo)
                                ];
                            } else if (count($yaexisteEnFichaInscripcionCargosPromocion) > 0 && ($yaexisteEnFichaInscripcionCargosPromocion->estado == 0 || $yaexisteEnFichaInscripcionCargosPromocion->estado == 4)) {
                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionPromo->id),
                                    'monto' => $yaexisteEnFichaInscripcionCargosPromocion->monto,
                                    'descripcion' => $inscripcionPromo->descripcion,
                                    'mes_pago' => $inscripcionPromo->mes_pago,
                                    'vencio' => $inscripcionPromo->latePay($ficha->grado->ciclo->ciclo),
                                    'cobrar_mora' => $inscripcionPromo->cobrar_mora,
                                    'fecha_limite_pago' => $inscripcionPromo->dateLimitPay($ficha->grado->ciclo->ciclo),
                                    'frecuencia_aplicada' => $inscripcionPromo->frecuenciaAplicada($ficha->grado->ciclo->ciclo),
                                    'monto_mora_aplicada' => $inscripcionPromo->monto_frecuencia,
                                    'total_frecuencia_atrasada' => $inscripcionPromo->totalFrecuenciaAtrasada($ficha->grado->ciclo->ciclo),
                                    'total_mora_atrasada' => $inscripcionPromo->totalMoraAtrasada($ficha->grado->ciclo->ciclo)
                                ];
                            } else if (empty($yaexisteEnFichaInscripcionCargosPromocion)) {
                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionPromo->id),
                                    'monto' => $inscripcionPromo->monto,
                                    'descripcion' => $inscripcionPromo->descripcion,
                                    'mes_pago' => $inscripcionPromo->mes_pago,
                                    'vencio' => $inscripcionPromo->latePay($ficha->grado->ciclo->ciclo),
                                    'cobrar_mora' => $inscripcionPromo->cobrar_mora,
                                    'fecha_limite_pago' => $inscripcionPromo->dateLimitPay($ficha->grado->ciclo->ciclo),
                                    'frecuencia_aplicada' => $inscripcionPromo->frecuenciaAplicada($ficha->grado->ciclo->ciclo),
                                    'monto_mora_aplicada' => $inscripcionPromo->monto_frecuencia,
                                    'total_frecuencia_atrasada' => $inscripcionPromo->totalFrecuenciaAtrasada($ficha->grado->ciclo->ciclo),
                                    'total_mora_atrasada' => $inscripcionPromo->totalMoraAtrasada($ficha->grado->ciclo->ciclo)
                                ];
                            }
                        } else {

                            $yaexisteEnFichaInscripcionCargosNormal = FichaInscripcionCargos::whereRaw('cargo_id = ?  AND (estado != 1 AND estado != 5) AND ficha_inscripcion_id = ?', [$inscripcionNormal->id, $ficha->id])->first();

                            $inscripcionNormalRetornar = array();

                            if (count($inscripcion_pagada_fichaAbonoTraslado) > 0 && empty($yaexisteEnFichaInscripcionCargosNormal)) {
                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionNormal->id),
                                    'monto' => $inscripcion_pagada_fichaAbonoTraslado->monto,
                                    'descripcion' => $inscripcionNormal->descripcion,
                                    'mes_pago' => $inscripcionNormal->mes_pago,
                                    'vencio' => $inscripcionNormal->latePay($ficha->grado->ciclo->ciclo),
                                    'cobrar_mora' => $inscripcionNormal->cobrar_mora,
                                    'fecha_limite_pago' => $inscripcionNormal->dateLimitPay($ficha->grado->ciclo->ciclo),
                                    'frecuencia_aplicada' => $inscripcionNormal->frecuenciaAplicada($ficha->grado->ciclo->ciclo),
                                    'monto_mora_aplicada' => $inscripcionNormal->monto_frecuencia,
                                    'total_frecuencia_atrasada' => $inscripcionNormal->totalFrecuenciaAtrasada($ficha->grado->ciclo->ciclo),
                                    'total_mora_atrasada' => $inscripcionNormal->totalMoraAtrasada($ficha->grado->ciclo->ciclo)
                                ];
                            } else if (count($yaexisteEnFichaInscripcionCargosNormal) > 0 && ($yaexisteEnFichaInscripcionCargosNormal->estado == 0 || $yaexisteEnFichaInscripcionCargosNormal->estado == 4)) {
                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionNormal->id),
                                    'monto' => $yaexisteEnFichaInscripcionCargosNormal->monto,
                                    'descripcion' => $inscripcionNormal->descripcion,
                                    'mes_pago' => $inscripcionNormal->mes_pago,
                                    'vencio' => $inscripcionNormal->latePay($ficha->grado->ciclo->ciclo),
                                    'cobrar_mora' => $inscripcionNormal->cobrar_mora,
                                    'fecha_limite_pago' => $inscripcionNormal->dateLimitPay($ficha->grado->ciclo->ciclo),
                                    'frecuencia_aplicada' => $inscripcionNormal->frecuenciaAplicada($ficha->grado->ciclo->ciclo),
                                    'monto_mora_aplicada' => $inscripcionNormal->monto_frecuencia,
                                    'total_frecuencia_atrasada' => $inscripcionNormal->totalFrecuenciaAtrasada($ficha->grado->ciclo->ciclo),
                                    'total_mora_atrasada' => $inscripcionNormal->totalMoraAtrasada($ficha->grado->ciclo->ciclo)
                                ];
                            } else if (empty($yaexisteEnFichaInscripcionCargosNormal)) {
                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionNormal->id),
                                    'monto' => $inscripcionNormal->monto,
                                    'descripcion' => $inscripcionNormal->descripcion,
                                    'mes_pago' => $inscripcionNormal->mes_pago,
                                    'vencio' => $inscripcionNormal->latePay($ficha->grado->ciclo->ciclo),
                                    'cobrar_mora' => $inscripcionNormal->cobrar_mora,
                                    'fecha_limite_pago' => $inscripcionNormal->dateLimitPay($ficha->grado->ciclo->ciclo),
                                    'frecuencia_aplicada' => $inscripcionNormal->frecuenciaAplicada($ficha->grado->ciclo->ciclo),
                                    'monto_mora_aplicada' => $inscripcionNormal->monto_frecuencia,
                                    'total_frecuencia_atrasada' => $inscripcionNormal->totalFrecuenciaAtrasada($ficha->grado->ciclo->ciclo),
                                    'total_mora_atrasada' => $inscripcionNormal->totalMoraAtrasada($ficha->grado->ciclo->ciclo)
                                ];
                                //$inscripcionNormalRetornar = $inscripcionNormal;
                            }
                        }
                    }
                }


                if (!(is_null($ficha->gradoa))) {
                    foreach ($ficha->cargos as $key => $cargo) {
                        if (!empty($cargo->ciclo_grado_cargo_id)) {

                            $cargoItem = [
                                $cargo->cargo_grado->cargo_id
                            ];

                            array_push($arregloCargosFicha, $cargoItem);

                            if ($cargo->cargo_grado->cargo->tipo_cargo == 1 && ($ficha->gradoa->grado->nivel == $cargo->cargo_grado->cargo->nivel_aplica)) {
                                $meses = [
                                    'ficha_inscripcion_cargo_id' => Hashids::encode($cargo->id),
                                    'monto' => ($ficha->es_becado == 1 ? ($cargo->aplica_becados == 1 ? $cargo->monto_becado : $cargo->monto) : $cargo->monto), //$cargo->monto,
                                    'descripcion' => $cargo->cargo_grado->cargo->descripcion,
                                    'mes_pago' => $cargo->cargo_grado->cargo->mes_pago,
                                    'vencio' => $cargo->pago_vencido,
                                    'cobrar_mora' => $cargo->cobrar_mora,
                                    'fecha_limite_pago' => $cargo->fecha_limite_pago,
                                    'frecuencia_aplicada' => $cargo->frecuencia_aplicada,
                                    'monto_mora_aplicada' => $cargo->monto_mora_aplicada,
                                    'total_frecuencia_atrasada' => $cargo->total_frecuencia_atrasada,
                                    'total_mora_atrasada' => $cargo->total_mora_atrasada
                                ];
                                array_push($arregloMeses, $meses);
                            } else if (($ficha->gradoa->grado->nivel == $cargo->cargo_grado->cargo->nivel_aplica) && ($cargo->cargo_grado->cargo->tipo_cargo == 0)) {
                                $otros = [
                                    'ficha_inscripcion_cargo_id' => Hashids::encode($cargo->id),
                                    'monto' => ($ficha->es_becado == 1 ? ($cargo->aplica_becados == 1 ? $cargo->monto_becado : $cargo->monto) : $cargo->monto), //$cargo->monto,
                                    'descripcion' => $cargo->cargo_grado->cargo->descripcion,
                                    'mes_pago' => $cargo->cargo_grado->cargo->mes_pago,
                                    'vencio' => $cargo->pago_vencido,
                                    'cobrar_mora' => $cargo->cobrar_mora,
                                    'fecha_limite_pago' => $cargo->fecha_limite_pago,
                                    'frecuencia_aplicada' => $cargo->frecuencia_aplicada,
                                    'monto_mora_aplicada' => $cargo->monto_mora_aplicada,
                                    'total_frecuencia_atrasada' => $cargo->total_frecuencia_atrasada,
                                    'total_mora_atrasada' => $cargo->total_mora_atrasada
                                ];
                                array_push($arregloOtros, $otros);
                            }
                        }
                    }

                    $idficha = Hashids::encode($ficha->id);
                    $ciclo = $ficha->gradoa->ciclo->ciclo;
                    $grado = $ficha->gradoa->grado->nombre;
                    $seccion = $ficha->gradoa->seccion->letra;
                    $jornada = $ficha->gradoa->grado->descripcion_nivel;

                    if ($ficha->es_becado == 1)
                        $es_becado = 1;


                    $cargos = Cargos::whereNotIn('id', $arregloCargosFicha)->whereRaw('activo = 1 AND tipo_cargo = 0 AND nivel_aplica = 0')->get();

                    foreach ($cargos as $key => $cargo) {
                        $monto = 0;

                        $fichaCargos = FichaInscripcionCargos::whereRaw('ficha_inscripcion_id = ? AND cargo_id = ?', [$ficha->id, $cargo->id])->first();

                        if (!$fichaCargos) {
                            if ($es_becado == 1 && $cargo->aplica_becados == 1)
                                $monto = $cargo->monto_becado;
                            else
                                $monto = $cargo->monto;

                            $varios = [
                                'cargo_id' => Hashids::encode($cargo->id),
                                'monto' => $monto,
                                'descripcion' => $cargo->descripcion,
                                'mes_pago' => $cargo->mes_pago,
                                'vencio' => $cargo->latePay($ficha->grado->ciclo->ciclo),
                                'cobrar_mora' => $cargo->cobrar_mora,
                                'fecha_limite_pago' => $cargo->dateLimitPay($ficha->grado->ciclo->ciclo),
                                'frecuencia_aplicada' => $cargo->frecuenciaAplicada($ficha->grado->ciclo->ciclo),
                                'monto_mora_aplicada' => $cargo->monto_frecuencia,
                                'total_frecuencia_atrasada' => $cargo->totalFrecuenciaAtrasada($ficha->grado->ciclo->ciclo),
                                'total_mora_atrasada' => $cargo->totalMoraAtrasada($ficha->grado->ciclo->ciclo)
                            ];
                            array_push($arregloVarios, $varios);
                        }
                    }
                    $mesesordenados = collect($arregloMeses)->sortBy('mes_pago');



                    $arreglo = [
                        'idficha' => $idficha,
                        'identification' => $estudiante->carnet,
                        'name' => $estudiante->nombre_completo,
                        'photo'    => $estudiante->path_profile,
                        'grade' => $ficha->gradoa->gradocompleto,
                        'inscripcion' => $inscripcion,
                        'mensualidades' => $mesesordenados->values()->all(),
                        'otros' => $arregloOtros,
                        'varios' => $arregloVarios,
                    ];




                    $this->records = $arreglo;
                    $this->message = "Datos y cargos del estudiante.";
                    $this->result = true;
                    $this->statusCode = 200;
                }
            } else {
                $this->message = "No existe el estudiante.";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }


    public function cargosFichaEditar(Request $request, $idcargoficha)
    {

        try {
            \DB::beginTransaction();
            $id = Hashids::decode($idcargoficha)[0];
            $fichainscripcioncargo = FichaInscripcionCargos::find($id);

            if ($fichainscripcioncargo) {
                $fichainscripcioncargo->update([
                    'monto' => $request->monto
                ]);

                \DB::commit();
                $this->message = "Se edito exitosamene.";
                $this->result = true;
                $this->records = Hashids::encode($fichainscripcioncargo->ficha_inscripcion_id);
                $this->statusCode = 200;
            } else {
                $this->message = "No se pudo editar.";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function getCargosXfichaEstudiante($idficha)
    {
        try {
            $id =   Hashids::decode($idficha)[0];
            $ficha = FichaInscripciones::with('estudiante', 'ciclo_grado')->find($id);
            $nivelgrado = $ficha->ciclo_grado->grado->nivel;
            $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);

            $cargos_estudiante = FichaInscripcionCargos::with('cargo', 'cargo_grado')->where('ficha_inscripcion_id', $id)->where('estado','!=',1)->get();
            if ($cargos_estudiante->count() > 0) {

                $arraycargos = array(
                    'estudiante' => $ficha->estudiante->first_name . " " . $ficha->estudiante->last_name,
                    'cargos' => array()
                );

                foreach ($cargos_estudiante as $key => $value) {

                    if ((!is_null($value->cargo_grado) && $value->cargo_grado->cargo->nivel_aplica == $nivelgrado)) {
                        $pusharr = array(
                            'id' => Hashids::encode($value->id),
                            'monto' => $value->monto,
                            'estado' => $value->estado,
                            'cargo' => (!is_null($value->cargo) ? $value->cargo->descripcion : $value->cargo_grado->cargo->descripcion),
                            'aplica_mora' => $value->cobrar_mora,
                            'fecha_limite_pago' => $value->fecha_limite_pago,
                            'frecuencia_aplicada' => $value->frecuencia_aplicada,
                            'monto_mora_aplicada' => $moneda->formatCurrency($value->monto_mora_aplicada, 'GTQ')
                        );
                        array_push($arraycargos['cargos'], $pusharr);
                    }
                }

                $this->message = "Cargos consultados correctamente";
                $this->records = $arraycargos;
                $this->result = true;
                $this->statusCode = 200;
            } else {
                $this->message = "No existen cargos";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }


    public function EliminarCargosXfichaEstudiante($idcargoficha)
    {
        try {
            \DB::beginTransaction();
            $id = Hashids::decode($idcargoficha)[0];
            $fichainscripcioncargo = FichaInscripcionCargos::find($id);

            if ($fichainscripcioncargo) {
                $fichainscripcioncargo->delete();

                \DB::commit();
                $this->message = "Se Elimino exitosamene.";
                $this->result = true;
                $this->records = Hashids::encode($fichainscripcioncargo->ficha_inscripcion_id);
                $this->statusCode = 200;
            } else {
                $this->message = "No existe el registro.";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }
}
