<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\AbrirCajaRequest;
use Illuminate\Support\Facades\Crypt;


use App\Asistencias;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;
use App\FichaTraslados;
use App\User;
use App\Cargos;
use App\Cajas;
use App\CajaSesiones;
use App\Recibos;
use App\ReciboDetalles;
use App\CajaSesionDetalles;
use App\PrintTransacciones;
use App\Ciclos;
use App\CicloGrados;
use Auth;
use Carbon\Carbon;
use Hashids;

use App\Http\Requests\CrearCobroRequest;
class ApiDesktopController extends Controller
{
	private $result = false;
	private $message = '';
	private $records = array();
	private $statusCode = 200;
    private $total = 0;
    private $reciboGenerado = array();


    public function cargarAsistencias(Request $request)
    {
        try
        {
            \DB::beginTransaction();
<<<<<<< HEAD
            $email = $request->input('email');
            $password = $request->input('password');        
            $seCompletoTransferencia = false;
            $ciclo = Ciclos::where('ciclo',Carbon::now()->format('Y'))->first();
            if($ciclo){
                if(Auth::attempt(['email' => $email, 'password' => $password]))
                {   
                    if($request->asistencias)   
                    {
                        $asistencias = json_decode($request->asistencias, true);
                        /*$fichainscripciones = array();
                        $grados = CicloGrados::with('grado','fichasimple')->where('ciclo_id',$ciclo->id)->get();
                        foreach ($grados as $key => $value) {
                            if(count($value->fichasimple) > 0){
                                foreach ($value->fichasimple as  $ficha) {
                                    if($ficha->estado == 1){
                                        array_push($fichainscripciones,array(
                                            'id' => $ficha->id,
                                            'carnet' => $ficha->solo_estudiante->carnet
                                        ));
                                    }
                                }
                            }
                        }*/
                        $guardados  = array();
                        foreach ($asistencias as $key => $asistencia) 
                        {
                            $usuario = User::whereRaw('carnet = ?', $asistencia['carnet'])->first();

                            if($usuario){
                                if($usuario->role == 5){
                                    $ciclo_id = $ciclo->id;
                                    $findFicha = FichaInscripciones::with(['gradoa' => function($query) use ($ciclo_id){
                                        $query->where('ciclo_id',$ciclo_id);
                                    }])->whereHas('gradoa', function($query) use ($ciclo_id){
                                        $query->where('ciclo_id',$ciclo_id);
                                    })->whereRaw('estudiante_id = ? AND estado = 1',$usuario->id)->first();

                                    if($findFicha){
                                        $nuevaAsistencia = new Asistencias();
=======
            if($this->login($request)){
                if(!empty($this->cicloActual())) {
                    if($request->asistencias){
                        $asistencias = json_decode($request->asistencias, true);
                        $guardados = array();
                        foreach ($asistencias as $key => $asistencia){
                            $usuario = User::where('carnet',$asistencia['carnet'])->first();   
                            if($usuario){
                                if ($usuario->role == 5) {
                                    $ciclo_id  = $this->cicloActual()->id;
                                    $findFicha = FichaInscripciones::with(['gradoa' => function ($query) use ($ciclo_id) {
                                        $query->where('ciclo_id', $ciclo_id);
                                    }])->whereHas('gradoa', function ($query) use ($ciclo_id) {
                                        $query->where('ciclo_id', $ciclo_id);
                                    })->whereRaw('estudiante_id = ? AND estado = 1', $usuario->id)->first();

                                    if ($findFicha) {
                                        $nuevaAsistencia                       = new Asistencias();
>>>>>>> master
                                        $nuevaAsistencia->ficha_inscripcion_id = $findFicha->id;
                                        $nuevaAsistencia->observaciones = "Marcaje exitoso.";
                                        $nuevaAsistencia->estado = (!empty($asistencia['tipo']) ? $asistencia['tipo'] : 1);
                                        $nuevaAsistencia->fechahora = Carbon::createFromFormat('d/m/Y H:i:s', $asistencia['fechahora'])->toDateTimeString();
                                        $nuevaAsistencia->save();
                                        array_push($guardados, $nuevaAsistencia);
                                    }
<<<<<<< HEAD
                                } else{
                                    $nuevaAsistencia = new Asistencias();
                                        $nuevaAsistencia->user_id = $usuario->id;
                                        $nuevaAsistencia->observaciones = "Marcaje exitoso.";
                                        $nuevaAsistencia->estado = (!empty($asistencia['tipo']) ? $asistencia['tipo'] : 1);
                                        $nuevaAsistencia->fechahora = Carbon::createFromFormat('d/m/Y H:i:s', $asistencia['fechahora'])->toDateTimeString();
                                        $nuevaAsistencia->save();

                                        array_push($guardados, $nuevaAsistencia);
=======
                                } else {
                                    $nuevaAsistencia                = new Asistencias();
                                    $nuevaAsistencia->user_id       = $usuario->id;
                                    $nuevaAsistencia->observaciones = "Marcaje exitoso.";
                                    $nuevaAsistencia->estado        = (!empty($asistencia['tipo']) ? $asistencia['tipo'] : 1);
                                    $nuevaAsistencia->fechahora     = Carbon::createFromFormat('d/m/Y H:i:s', $asistencia['fechahora'])->toDateTimeString();
                                    $nuevaAsistencia->save();
                                    array_push($guardados, $nuevaAsistencia);
>>>>>>> master
                                }
                            }
                        }
                        if(count($guardados) > 0)
                        {
                            \DB::commit();
<<<<<<< HEAD
                            $this->message = "Se completo la transferencia de las asistencias exitosamente.";
                            $this->result = true;
                            $this->statusCode = 200;  
                            $this->records = $guardados;  
                        }
                        else
                        {
                            \DB::rollback();
                            $this->message = "No fue posible realizar la transferencia.";
                            $this->result = false;
                            $this->statusCode = 200;
                        }
                    }
                    else
                    {
=======
                            $this->message    = "Se completo la transferencia de las asistencias exitosamente. Asistencias: ". count($guardados);
                            $this->result     = true;
                            $this->statusCode = 200;
                            $this->records    = count($guardados);
                        } else {
                            \DB::rollback();
                            $this->message    = "No se cargo ninguna asistencia.";
                            $this->result     = false;
                            $this->statusCode = 200;
                        }
                    }else{
>>>>>>> master
                        \DB::rollback();
                        $this->message = "No se esta enviando el paquete de asistencias.";
                        $this->result = false;
                        $this->statusCode = 200;
                    }
<<<<<<< HEAD
                }
                else
                {
                    \DB::rollback();
                    $this->message = "Sus  credenciales son incorrectas.";
                    $this->result = false;
                    $this->statusCode = 200;          
                }
            }else{
                $this->result = false;
                $this->message = "No existe un ciclo";
                $this->statusCode = 200;
            }
        }
        catch (\Exception $e) 
        {
=======
                }else{
                    \DB::rollback();
                    $this->result     = false;
                    $this->message    = "No existe un ciclo";
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->message    = "Sus  credenciales son incorrectas.";
                $this->result     = false;
                $this->statusCode = 200;
            } 
        } catch (\Exception $e) {
>>>>>>> master
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        } 
    }

<<<<<<< HEAD
	 public function cargosFicha($id)
=======
    private function cicloActual(){
        return Ciclos::where('ciclo', Carbon::now()->format('Y'))->first();
    }

    private function login($request){
        return Auth::attempt(['email' => $request->email, 'password' => $request->password]);
    }

    public function cargosFicha($id)
>>>>>>> master
    {
    	try
    	{
    		$id = Hashids::decode($id)[0];
            $ficha = FichaInscripciones::with('gradoa','cargos','estudiante')->find($id);
            if($ficha){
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

                $array_cargos_inscripciones = Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 ')->get();

                $inscripcion_pagada = false;
                foreach ($array_cargos_inscripciones as $key => $value) {
                        $inscripcionPagada = FichaInscripcionCargos::whereRaw('cargo_id = ?  AND ficha_inscripcion_id = ?',[$value->id,$ficha->id])->get();          
                        $inscripcionpagadafichatraslado = array();
                        $fichaparaverificartraslado = $ficha->id;
                        $existefichatraslado = false;
                        do{
                            $tienefichatraslado = FichaTraslados::where('ficha_inscripcion_id_destino',$fichaparaverificartraslado)->first();
                            if(count($tienefichatraslado)>0){
                                $inscripcionpagadafichatraslado = FichaInscripcionCargos::whereRaw('cargo_id = ?  AND ficha_inscripcion_id = ?',[$value->id,$tienefichatraslado->ficha_inscripcion_id_origen])->get();
    
                                    $fichaparaverificartraslado = $tienefichatraslado->ficha_inscripcion_id_origen;
                                    $existefichatraslado = true;

                            }else{
                                $existefichatraslado = false;
                             }

                         }while($existefichatraslado);


                         if(count($inscripcionPagada) > 0 || count($inscripcionpagadafichatraslado) >0 ){
                            $inscripcion_pagada = true; 
                         }
                }

                if(!$inscripcion_pagada){
                        $inscripcionNormal = Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 AND nivel_aplica = ? ',[$ficha->gradoa->grado->nivel])->first();
                

                        if(count($inscripcionNormal) > 0)
                        {
                            $inscripcionPromo = Cargos::whereRaw('activo = 1 AND id_cargo_sin_promo = ? AND fecha_fin_promo >= ?',[$inscripcionNormal->id, Carbon::now()->format('Y-m-d')." 23.59.59"])->first();
                            $vencioPromo = 0;
                            $vencioNormal = 0;
                            
                            if(count($inscripcionPromo)>0){
                                if(Carbon::now()->month > $inscripcionPromo->mes_pago)
                                    $vencioPromo = 1;

                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionPromo->id),
                                    'monto' => ($ficha->es_becado == 1 ? ($inscripcionPromo->aplica_becados == 1 ? $inscripcionPromo->monto_becado : $inscripcionPromo->monto) : $inscripcionPromo->monto),
                                    'descripcion' => $inscripcionPromo->descripcion,
                                    'mes_pago' => $inscripcionPromo->mes_pago,
                                    'vencio' => $vencioPromo
                                ];
                                
                            }
                            else{

                                if(Carbon::now()->month > $inscripcionNormal->mes_pago)
                                    $vencioNormal = 1;

                                $inscripcion = [
                                    'cargo_id' => Hashids::encode($inscripcionNormal->id),
                                    'monto' => ($ficha->es_becado == 1 ? ($inscripcionNormal->aplica_becados == 1 ? $inscripcionNormal->monto_becado : $inscripcionNormal->monto) : $inscripcionNormal->monto),
                                    'descripcion' => $inscripcionNormal->descripcion,
                                    'mes_pago' => $inscripcionNormal->mes_pago,
                                    'vencio' => $vencioNormal
                                ];
                                                         
                            }
                            
                        }
                }





                if(!is_null($ficha->gradoa))
                {
                    foreach ($ficha->cargos as $key => $cargo) 
                    {
                        $vencio = 0;

                        $cargoItem = [
                            $cargo->cargo_grado->cargo_id
                        ];

                        array_push($arregloCargosFicha, $cargoItem);

                        if(Carbon::now()->month > $cargo->cargo_grado->cargo->mes_pago)
                            $vencio = 1;

                       
                        if($cargo->cargo_grado->cargo->tipo_cargo == 1 && ($ficha->gradoa->grado->nivel == $cargo->cargo_grado->cargo->nivel_aplica))
                        {
                            $meses = [
                                'ficha_inscripcion_cargo_id' => Hashids::encode($cargo->id),
                                'monto' => ($ficha->es_becado == 1 ? ($cargo->aplica_becados == 1 ? $cargo->monto_becado : $cargo->monto) : $cargo->monto),//$cargo->monto,
                                'descripcion' => $cargo->cargo_grado->cargo->descripcion,
                                'mes_pago' => $cargo->cargo_grado->cargo->mes_pago,
                                'vencio' => $vencio
                            ];
                            array_push($arregloMeses, $meses);
                        }
                        else if(($ficha->gradoa->grado->nivel == $cargo->cargo_grado->cargo->nivel_aplica) && ($cargo->cargo_grado->cargo->tipo_cargo==0))
                        {
                            $otros = [
                                'ficha_inscripcion_cargo_id' => Hashids::encode($cargo->id),
                                'monto' => ($ficha->es_becado == 1 ? ($cargo->aplica_becados == 1 ? $cargo->monto_becado : $cargo->monto) : $cargo->monto),//$cargo->monto,
                                'descripcion' => $cargo->cargo_grado->cargo->descripcion,
                                'mes_pago' => $cargo->cargo_grado->cargo->mes_pago,
                                'vencio' => $vencio
                            ];
                            array_push($arregloOtros, $otros);
                        }
                    }

                    $idficha = Hashids::encode($ficha->id);
                    $ciclo = $ficha->gradoa->ciclo->ciclo;
                    $grado = $ficha->gradoa->grado->nombre." ".$ficha->gradoa->seccion->letra." ".$ficha->gradoa->grado->descripcion_nivel;
                    $seccion = $ficha->gradoa->seccion->letra;
                    $jornada = $ficha->gradoa->grado->descripcion_nivel;

                    if($ficha->es_becado == 1)
                        $es_becado = 1;
                    
                    
                    $cargos = Cargos::whereNotIn('id', $arregloCargosFicha)->whereRaw('activo = 1 AND tipo_cargo = 0 AND nivel_aplica = 0')->get();

                    foreach ($cargos as $key => $cargo) 
                    {
                        $monto = $vencio = 0;

                        $fichaCargos = FichaInscripcionCargos::whereRaw('ficha_inscripcion_id = ? AND cargo_id = ?',[$ficha->id, $cargo->id])->first();

                        if(!$fichaCargos)
                        {
                            if($es_becado == 1 && $cargo->aplica_becados == 1)
                                $monto = $cargo->monto_becado;
                            else
                                $monto = $cargo->monto;

                            if(Carbon::now()->month > $cargo->mes_pago)
                                    $vencio = 1;

                            $varios = [
                                'cargo_id' => Hashids::encode($cargo->id),
                                'monto' => $monto,
                                'descripcion' => $cargo->descripcion,
                                'mes_pago' => $cargo->mes_pago,
                                'vencio' => $vencio
                            ];
                            array_push($arregloVarios, $varios);
                        }
                    }
                    $mesesordenados = collect($arregloMeses)->sortBy('mes_pago');


                    $arreglo = [
                        'idficha' => $idficha,
                        'nombrecompleto' => $estudiante->nombrecompleto,
                        //'first_name' => $estudiante->first_name,
                        //'last_name' => $estudiante->last_name,
                        'ciclo' => $ciclo,
                        'grado' => $grado,
                        'seccion' => $seccion,
                        'jornada' => $jornada,
                        'inscripcion' => $inscripcion,
                        'mensualidades' => $mesesordenados->values()->all(),
                        'otros' => $arregloOtros,
                        'varios' => $arregloVarios
                    ];


                    $this->records = $arreglo;
                    $this->message = "Datos y cargos del estudiante.";
                    $this->result = true;
                    $this->statusCode = 200;
                        
                }
            }else{
                    $this->message = "No existe el estudiante.";
                    $this->result = false;
                    $this->statusCode = 200;
            }
    	
    	}
    	catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }



    public function abrirCaja(AbrirCajaRequest $request)
    {
       try
        {
            \DB::beginTransaction();
            
            //$clave = Crypt::encrypt($request->clave);
            //$cajero =Cajas::with('cajero')->whereRaw('codigo = ? AND clave = ?',[$request->codigo,$clave])->first();
            $cajero = Cajas::where('codigo','=',$request->codigo)->first();
            if($cajero)
            {
                
                if(Crypt::decrypt($cajero->clave) == $request->clave){
                    switch ($cajero->estado) {
                        case 0:
                            $cajasesion = new CajaSesiones();
                            $cajasesion->caja_user_id = $cajero->cajero->id;
                            $cajasesion->efectivo_abrio = empty($request->efectivo_abrio) ? 0 : $request->efectivo_abrio;
                            $cajasesion->observaciones_abrio = $request->input("observaciones_abrio","");
                            $cajasesion->fecha_hora_abrio = Carbon::now();
                            $cajasesion->cantidad_accesos = 1;
                            $cajasesion->ip_abrio =  $request->input("ip_abrio","");//\Request::ip();
                            $cajasesion->latitud_abrio = $request->input("latitud_abrio","");
                            $cajasesion->longitud_abrio = $request->input("longitud_abrio","");
                            $cajasesion->estado = 2;
                            $cajasesion->save();

                            $cajero->sesion_activa = $cajasesion->id;
                            $cajero->estado = 1;
                            $cajero->save();

                            $nombreCajero = ucfirst($cajero->cajero->first_name);
                            $apellidoCajero = ucfirst($cajero->cajero->last_name);
                            $sesionActiva = $cajasesion->id;

                            $nicknamecajero = $nombreCajero[0].strtok($apellidoCajero, " ").$sesionActiva;

                            $datoscajero = array(
                                'nickname' => $nicknamecajero,
                                //'cajeroid' => $cajero->id,
                                'usuario' => array(
                                    'nombre' => $cajero->cajero->nombrecompleto,
                                ),
                                'sesion' => array(
                                    'sessionappconnect' =>  env('APP_CLIENT').'_'.Hashids::encode($cajasesion->id),
                                    'id' => Hashids::encode($cajasesion->id),
                                    'cantidad_accesos' => $cajasesion->cantidad_accesos,
                                    'fecha_hora_abrio' => $cajasesion->fecha_hora_abrio,
                                    'no_transacciones' => $cajasesion->no_transacciones,
                                    'efectivo_cerro'   => $cajasesion->efectivo_cerro
                                )
                                //'sesionactiva' => $cajasesion->id,
                            );

                            \DB::commit();
                            $this->records = $datoscajero;
                            $this->message = "Bienvenid@, ".$cajero->cajero->nombrecompleto;
                            $this->result = true;
                            $this->statusCode = 200;
                        break;
                        case 1:
                            $sesionactiva = CajaSesiones::find($cajero->sesion_activa);
                            $sesionactiva->cantidad_accesos = $sesionactiva->cantidad_accesos + 1;
                            //$sesionactiva->ip_abrio = \Request::ip();
                            $sesionactiva->estado = 2;
                            $sesionactiva->save();

                            $nombreCajero = ucfirst($cajero->cajero->first_name);
                            $apellidoCajero = ucfirst($cajero->cajero->last_name);
                            $sesionActiva = $sesionactiva->id;

                            $nicknamecajero = $nombreCajero[0].strtok($apellidoCajero, " ").$sesionActiva;


                            $datoscajero = array(
                                'nickname' => $nicknamecajero,
                                //'cajeroid' => $cajero->id,
                                'usuario' => array(
                                    'nombre' => $cajero->cajero->nombrecompleto,
                                ),
                                'sesion' => array(
                                    'sessionappconnect' =>  env('APP_CLIENT').'_'.Hashids::encode($sesionactiva->id),
                                    'id' => Hashids::encode($sesionactiva->id),
                                    'cantidad_accesos' => $sesionactiva->cantidad_accesos,
                                    'fecha_hora_abrio' => $sesionactiva->fecha_hora_abrio,
                                    'no_transacciones' => $sesionactiva->no_transacciones,
                                    'efectivo_cerro'   => $sesionactiva->efectivo_cerro
                                )
                                //'sesionactiva' => $sesionactiva->id,
                            );

                            \DB::commit();
                            $this->records = $datoscajero;
                            $this->message = "Bienvenid@ de nuevo, ".$cajero->cajero->nombrecompleto;
                            $this->result = true;
                            $this->statusCode = 200;
                        break;
                        case 2:
                             \DB::rollback();
                            $this->message = "Se le ha desactivado su caja, contacte con el administrador.";
                            $this->result = false;
                            $this->statusCode = 200; 
                        break;
                    }
                }else{                
                    \DB::rollback();
                    $this->message = "Sus credenciales no son correctas.";
                    $this->result = false;
                    $this->statusCode = 200;
                }
            }
            else
            {
                \DB::rollback();
                $this->message = "No coincide el código.";
                $this->result = false;
                $this->statusCode = 200;
            }
        }
        catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }


    public function informacionSesionCaja($idsesion){
        try 
        {

            $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
            
            $id = Hashids::decode($idsesion)[0];
            $registro = CajaSesiones::find($id);
            if(empty($registro))
            {   
                $this->result = false;
                $this->message = 'No existe el registro.';
                $this->statusCode = 200;
            }
            else
            {
                $cajasesion = array(
                    
                    'cantidad_accesos' => $registro->cantidad_accesos,
                    'diferencia' =>     (!is_null($registro->diferencia) ? $moneda->formatCurrency($registro->diferencia, 'GTQ') : $moneda->formatCurrency(0,'GTQ')),
                    'efectivo_abrio' => (!is_null($registro->efectivo_abrio) ? $moneda->formatCurrency($registro->efectivo_abrio, 'GTQ') : $moneda->formatCurrency(0, 'GTQ')),
                    'efectivo_cerro' => (!is_null($registro->efectivo_cerro) ? $moneda->formatCurrency($registro->efectivo_cerro, 'GTQ') : $moneda->formatCurrency(0, 'GTQ')), 
                    'fecha_hora_abrio' => Carbon::createFromFormat('Y-m-d H:i:s', $registro->fecha_hora_abrio)->toDateTimeString(),
                    'fecha_hora_cerro' => (!is_null($registro->fecha_hora_cerro) ? Carbon::createFromFormat('Y-m-d H:i:s', $registro->fecha_hora_cerro)->toDateTimeString() : ''), 
                    'no_transacciones' => $registro->no_transacciones,
                );
                 $this->result = true;
                 $this->message = 'Consulta satisfactoria.';
                 $this->records = $cajasesion;
                 $this->statusCode = 200; 
            }
        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }

    }


    public function CrearCobro(CrearCobroRequest $request)
    {
        try
        {
            \DB::beginTransaction();
            $id_ficha = Hashids::decode($request['id_ficha'])[0];
            $no_recibo = count(Recibos::all()) > 0 ? intval(Recibos::all()->last()->no_recibo) + 1 : 1;
            $cajasesionid = Hashids::decode($request->caja_sesion_id)[0];
            $recibo = Recibos::create([
                'ficha_inscripcion_id' => $id_ficha,
                'caja_sesion_id' => $cajasesionid,
                'no_recibo' => $no_recibo,
                'vuelto' => $request->vuelto,
            ]);

            if($recibo)
            {
                    $detalle = array();
                    $arraysepago = array();
                    $recibo_lineas = json_decode($request->recibo_lineas, true);

                    $printtransacciones = PrintTransacciones::create([
                        'cod_transaccion' => $recibo->id,
                        'cod_documento' => 1,
                        'fecha_recepcion' =>  Carbon::now()->format('Y-m-d'),
                        'fecha_ejecucion' => CArbon::now()->format('Y-m-d'),
                        'estado' => 1
                    ]);

                    foreach ($recibo_lineas as $key => $linea) 
                    {
                        if(!empty($linea['ficha_inscripcion_cargo_id']))
                        {
                            $ficha_inscripcion_cargo_id = Hashids::decode($linea['ficha_inscripcion_cargo_id'])[0];
                        
                            $ficha_inscripcion_cargo = FichaInscripcionCargos::find($ficha_inscripcion_cargo_id);

                            if($ficha_inscripcion_cargo->estado == 0)
                            {
                                $detalle = ReciboDetalles::create([
                                    'recibo_id' => $recibo->id,
                                    'ficha_inscripcion_cargo_id' => $ficha_inscripcion_cargo_id,
                                    'monto' => $ficha_inscripcion_cargo->monto,
                                    'cantidad' => 1,
                                    'estado' => 1
                                ]); 
                                $ficha_inscripcion_cargo->estado = 1;
                                $ficha_inscripcion_cargo->save();
                                $this->total += $detalle->monto; 
                            }
                            else
                            {
                                \DB::rollback();
                                $this->message = "Estos cargos ya estan pagados.";
                                $this->result = false;
                                $this->statusCode = 200; 
                            }
                        }
                        else if(!empty($linea['cargo_id']))
                        {
                            $cargo_id = Hashids::decode($linea['cargo_id'])[0];
                            $id_ficha = Hashids::decode($request->id_ficha)[0];

                            $cargo = Cargos::find($cargo_id);
                            $ficha = FichaInscripciones::find($id_ficha);
                            $nuevoCargoFicha = FichaInscripcionCargos::create([
                                'ficha_inscripcion_id' => $id_ficha,
                                'cargo_id' => $cargo_id,
                                'monto' => $ficha->es_becado == 1 && $cargo->aplica_becados == 1 ? $cargo->monto_becado : $cargo->monto,
                                'estado' => 0
                            ]);

                            $detalle = ReciboDetalles::create([
                                'recibo_id' => $recibo->id,
                                'ficha_inscripcion_cargo_id' => $nuevoCargoFicha->id,
                                'monto' => $nuevoCargoFicha->monto,
                                'cantidad' => $linea['cantidad'],
                                'estado' => 1
                            ]); 


                            array_push($arraysepago, $detalle);

                            $nuevoCargoFicha->estado = 1;
                            $nuevoCargoFicha->save();
                            $this->total += $detalle->monto * $detalle->cantidad;
                        }  
                    }
                    if($detalle)
                    {   
                        $cajasesion = CajaSesiones::find($cajasesionid);
                        $cajasesion->no_transacciones = $cajasesion->no_transacciones +1;
                        $cajasesion->efectivo_cerro = $cajasesion->efectivo_cerro + ($this->total);
                        $cajasesion->save();

                        if($cajasesion)
                        {
                            $detalleSesionCaja = CajaSesionDetalles::create([
                                'recibo_id' => $recibo->id,
                                'caja_sesion_id' => $cajasesion->id,
                                'tipo' => 1,
                                'monto' => $this->total,
                                'descripcion' => "Recibo de pagos."
                            ]);
                            if($detalleSesionCaja)
                            {
                                $datos = array();
                                $detalle = array();
                                $cargos = array();
                                $cargosVarios = array();
                                //$moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
                            

                                $ficha = FichaInscripciones::with('estudiante','gradof')->find($recibo->ficha_inscripcion_id);
                                $reciboDetalle = Recibos::with('detalle','cajasesion')->find($recibo->id);

                                $datoscajero = $reciboDetalle->cajasesion->caja->cajero;
                                //$nombreCajero = empty($cajero->first_name) ? "N/T" : $cajero->first_name;
                                //$apellidoCajero = empty($cajero->last_name) ? "N/T" : $cajero->last_name;

                                $nombreCajero = ucfirst((empty($datoscajero->first_name) ? "N/T" : $datoscajero->first_name));
                                $apellidoCajero = ucfirst((empty($datoscajero->last_name) ? "N/T" : $datoscajero->last_name));
                                $sesionActiva = $cajasesionid;
                                $cajero = $nombreCajero[0].strtok($apellidoCajero, " ").$sesionActiva;

                                $nombreEstudiante = empty($ficha->estudiante->first_name) ? "N/T" : $ficha->estudiante->first_name;
                                $apellidoEstudiante = empty($ficha->estudiante->last_name) ? "N/T" : $ficha->estudiante->last_name;
                                $direccionEstudiante = empty($ficha->estudiante->direccion) ? "N/T" : $ficha->estudiante->direccion;
                                $telefonosEstudiante = empty($ficha->estudiante->telefonos) ? "N/T" : $ficha->estudiante->telefonos;
                                $estudiante = $nombreEstudiante." ".$apellidoEstudiante;
                                

                                $nombreEncargado = empty($ficha->estudiante->encargado->first_name) ? "N/T" : $ficha->estudiante->encargado->first_name;
                                $apellidoEncargado = empty($ficha->estudiante->encargado->last_name) ? "N/T" : $ficha->estudiante->encargado->last_name;
                                $encargado = $nombreEncargado." ".$apellidoEncargado;

                                $ciclo = $ficha->gradof->ciclo->ciclo;
                                $grado = $ficha->gradof->grado->nombre." ".$ficha->gradof->seccion->letra." ".$ficha->gradof->grado->descripcion_nivel;

                                $noRecibo = $reciboDetalle->no_recibo;
                                $fechaHora = Carbon::createFromFormat('Y-m-d H:i:s', $reciboDetalle->created_at)->format('d-m-Y H:i:s');

                                foreach ($reciboDetalle->detalle as $key => $detalle) 
                                {
                                    $cargo;
                                    if(!empty($detalle->ficha_cargo->cargo_grado))
                                    {
                                        $cargo = [
                                            'descripcion' => $detalle->ficha_cargo->cargo_grado->cargo->descripcion,
                                            'monto' => $detalle->monto,//$moneda->formatCurrency($detalle->monto, 'GTQ'),
                                            'cantidad' => $detalle->cantidad, 
                                            'subtotal' => $detalle->monto*$detalle->cantidad//$moneda->formatCurrency(($detalle->monto*$detalle->cantidad ),'GTQ')
                                        ];
                                    }
                                    else if(!empty($detalle->ficha_cargo->cargo))
                                    {
                                        $cargo = [
                                            'descripcion' => $detalle->ficha_cargo->cargo->descripcion,
                                            'monto' => $detalle->monto,//$moneda->formatCurrency($detalle->monto, 'GTQ'),
                                            'cantidad' => $detalle->cantidad,
                                            'subtotal' => $detalle->monto*$detalle->cantidad //$moneda->formatCurrency(($detalle->monto*$detalle->cantidad ),'GTQ') 
                                        ];
                                    }
                                    array_push($cargos, $cargo);
                                }

                                $detalle = [
                                    'cargos' => $cargos
                                    //'cargos_varios' => $cargosVarios
                                ];

                                $datos = [
                                    'estudiante' => $estudiante,
                                    'direccion' => $direccionEstudiante,
                                    'telefonos' => $telefonosEstudiante,
                                    'encargado' => $encargado,
                                    'ciclo' => $ciclo,
                                    'grado' => $grado,
                                    'atendido_por' => $cajero,
                                    'no_recibo' => $noRecibo,
                                    'sumatoriasubtotal' =>  $this->total,//$moneda->formatCurrency($this->total,'GTQ'),
                                    'vuelto' => $reciboDetalle->vuelto, //$moneda->formatCurrency($reciboDetalle->vuelto,'GTQ'),
                                    'total' =>   $reciboDetalle->vuelto-$this->total, //$moneda->formatCurrency(($reciboDetalle->vuelto-$this->total),'GTQ'),
                                    'fecha_hora' => $fechaHora,
                                    'detalle' => $detalle
                                ];


                                \DB::commit();
                                $this->records = $datos;
                                $this->message = "Recibo creado exitosamente.";
                                $this->result = true;
                                $this->statusCode = 200;
                            }
                            else
                            {                                
                                \DB::rollback();
                                $this->message = "No fue posible crear el detalle de la sesion de la caja.";
                                $this->result = false;
                                $this->statusCode = 200; 
                            }
                        }
                        else
                        {
                            \DB::rollback();
                            $this->message = "No fue posible actualizar la sesion.";
                            $this->result = false;
                            $this->statusCode = 200;

                        }
                    }
                    else
                    {
                        \DB::rollback();
                        $this->message = "Error, creando el item.";
                        $this->result = false;
                        $this->statusCode = 200;
                        
                    }            
            }
            else
            {
                \DB::rollback();
                $this->message = "No fue posible realizar el cobro";
                $this->result = false;
                $this->statusCode = 200;
            }
            
        }
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

}
