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


                
                if(!(is_null($ficha->gradoa)))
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

                        $inscripcionNormal = Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 AND nivel_aplica = ? ',[$ficha->gradoa->grado->nivel])->first();
                        
                        if(count($inscripcionNormal) > 0)
                        {
                            $inscripcionPromo = Cargos::whereRaw('activo = 1 AND id_cargo_sin_promo = ? AND fecha_fin_promo <= ?  ',[$inscripcionNormal->id, Carbon::now()->format('Y-m-d')." 23.59.59"])->first();

                            $vencioPromo = 0;
                            $vencioNormal = 0;
                             

                            
                                if(count($inscripcionPromo)>0){

                                    $inscripcionPagada = FichaInscripcionCargos::whereRaw('(ciclo_grado_cargo_id = ? OR cargo_id = ? ) AND ficha_inscripcion_id = ?',[$inscripcionPromo->id,$inscripcionPromo->id,$ficha->id])->get();

                                    
                                    $inscripcionpagadafichatraslado = array();
                                    $fichaparaverificartraslado = $ficha->id;
                                    $existefichatraslado = false;
                                     do{
                                        $tienefichatraslado = FichaTraslados::where('ficha_inscripcion_id_destino',$fichaparaverificartraslado)->first();
                                        if(count($tienefichatraslado)>0){
                                            $inscripcionpagadafichatraslado = FichaInscripcionCargos::whereRaw('(ciclo_grado_cargo_id = ? OR cargo_id = ? ) AND ficha_inscripcion_id = ?',[$inscripcionPromo->id,$inscripcionPromo->id,$tienefichatraslado->ficha_inscripcion_id_origen])->get();

                                                $fichaparaverificartraslado = $tienefichatraslado->ficha_inscripcion_id_origen;
                                                $existefichatraslado = true;

                                         }else{
                                            $existefichatraslado = false;
                                         }

                                     }while($existefichatraslado);

                                    


                                    if(count($inscripcionPagada) <= 0 && count($inscripcionpagadafichatraslado)<=0 ){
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
                                }
                                else{

                                    $inscripcionPagada = FichaInscripcionCargos::whereRaw('(ciclo_grado_cargo_id = ? OR cargo_id = ? ) AND ficha_inscripcion_id = ? ',[$inscripcionNormal->id,$inscripcionNormal->id,$ficha->id])->get();


                                    $inscripcionpagadafichatraslado = array();
                                    $fichaparaverificartraslado = $ficha->id;
                                    $existefichatraslado = false;
                                    
                                    do{

                                        $tienefichatraslado = FichaTraslados::where('ficha_inscripcion_id_destino',$fichaparaverificartraslado)->first();
                                        if(count($tienefichatraslado) > 0){

                                            $inscripcionpagadafichatraslado = FichaInscripcionCargos::whereRaw('(ciclo_grado_cargo_id = ? OR cargo_id = ? ) AND ficha_inscripcion_id = ?',[$inscripcionNormal->id,$inscripcionNormal->id,$tienefichatraslado->ficha_inscripcion_id_origen])->get();
                                            $fichaparaverificartraslado = $tienefichatraslado->ficha_inscripcion_id_origen;
                                            $existefichatraslado = true;
                                        }else{
                                            $existefichatraslado = false;
                                        }

                                    }while($existefichatraslado);
                                    

                                    if(count($inscripcionPagada) <= 0 && count($inscripcionpagadafichatraslado) <= 0)
                                    {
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
                    $grado = $ficha->gradoa->grado->nombre;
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
                        'first_name' => $estudiante->first_name,
                        'last_name' => $estudiante->last_name,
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


    public function cargosFichaEditar(Request $request, $idcargoficha)
    {

        try
        {
                \DB::beginTransaction();
                $id = Hashids::decode($idcargoficha)[0];
                $fichainscripcioncargo = FichaInscripcionCargos::find($id);

                if($fichainscripcioncargo)
                {
                    $fichainscripcioncargo->update([
                            'monto' => $request->monto
                        ]);

                    \DB::commit();
                    $this->message = "Se edito exitosamene.";
                    $this->result = true;
                    $this->records = Hashids::encode($fichainscripcioncargo->ficha_inscripcion_id);
                    $this->statusCode = 200;
                }
                else
                {
                    $this->message = "No se pudo editar.";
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

    public function getCargosXfichaEstudiante($idficha)
    {
        try 
        {
            $id =   Hashids::decode($idficha)[0];
            $ficha = FichaInscripciones::with('estudiante','ciclo_grado')->find($id);
            $nivelgrado = $ficha->ciclo_grado->grado->nivel;

            $cargos_estudiante = FichaInscripcionCargos::with('cargo','cargo_grado')->where('ficha_inscripcion_id',$id)->get();
            if($cargos_estudiante->count() > 0)
            {

                $arraycargos = array(
                        'estudiante' => $ficha->estudiante->first_name ." ".$ficha->estudiante->last_name,
                        'cargos' => array()
                        );

                foreach ($cargos_estudiante as $key => $value) {
                    
                   if((!is_null($value->cargo_grado) && $value->cargo_grado->cargo->nivel_aplica == $nivelgrado))
                   {
                        $pusharr = array(
                        'id' => Hashids::encode($value->id),
                        'monto' => $value->monto,
                        'estado' => $value->estado,
                        'cargo' => (!is_null($value->cargo) ? $value->cargo->descripcion : $value->cargo_grado->cargo->descripcion)
                        );
                        array_push($arraycargos['cargos'],$pusharr);    
                    }
                }
                
                $this->message = "Cargos consultados correctamente";
                $this->records = $arraycargos;
                $this->result = true;
                $this->statusCode = 200;

            }
            else
            {
                $this->message = "No existen cargos";
                $this->result = false;
                $this->statusCode = 200;
                
            }

        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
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


    public function EliminarCargosXfichaEstudiante($idcargoficha)
    {
        try
        {
                \DB::beginTransaction();
                $id = Hashids::decode($idcargoficha)[0];
                $fichainscripcioncargo = FichaInscripcionCargos::find($id);

                if($fichainscripcioncargo)
                {
                    $fichainscripcioncargo->delete();

                    \DB::commit();
                    $this->message = "Se Elimino exitosamene.";
                    $this->result = true;
                    $this->records = Hashids::encode($fichainscripcioncargo->ficha_inscripcion_id);
                    $this->statusCode = 200;
                }
                else
                {
                    $this->message = "No existe el registro.";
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


}
