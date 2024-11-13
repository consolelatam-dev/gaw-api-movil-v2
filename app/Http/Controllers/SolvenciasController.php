<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Carbon\Carbon;
use Hashids;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;
use App\CicloGrados;

use Illuminate\Support\Collection;

class SolvenciasController extends Controller
{
	private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
	//Carbon::now()->month
    public function ConsultarAlumnosSolventesActual(Request $request){
        try 
        {
             $id = $request->idciclogrado;
             $idgrado = $request->idgrado;
             $estudiantes = array();
             $gradossinfiltrar = CicloGrados::with(['grado','seccion','fichasimple' => function($query) use ($request){
                $query->whereHas('solo_estudiante',function($con) use ($request){
                    $con->where(\DB::raw("CONCAT(last_name,' ',first_name)"),"LIKE","%".$request->nombreestudiante."%");
                });
             }])->where('ciclo_id', $id)->get();


             if($idgrado) {
                $grados = $gradossinfiltrar->filter(function ($grado) use ($idgrado){
                    return $grado['grado_id'] == $idgrado;
                });
             } else {
                $grados = $gradossinfiltrar;
             }

             foreach ($grados as $key => $value) {
                if(count($value->fichasimple) > 0){
                    foreach ($value->fichasimple as  $ficha){
                        //$coleccion = collect($ficha->cargost);
                        //$coleccion->where('')
                        if($ficha->estado == 1){
                            $esta_solvente = false;
                            $arreglopago = new Collection;
                            if(count($ficha->cargost) > 0){
                                foreach ($ficha->cargost as $pago) {
                                    $cargo = !is_null($pago->cargo) ? $pago->cargo : $pago->cargo_grado->cargo;
                                    $array = [
                                        'estado' => $pago->estado,
                                        'descripcion' => $cargo->descripcion,
                                        'mes_pago' => $cargo->mes_pago,
                                        'tipo_cargo' => $cargo->tipo_cargo,
                                    ];
                                    $arreglopago->push($array);
                                }
                            }

                            $pagosordenados = $arreglopago->where('tipo_cargo',1)->sortBy('mes_pago');

                            $filtro = $arreglopago->where('mes_pago',$request->messolvencia)->where('estado',1)->where('tipo_cargo',1);
                            $esta_solvente = ((count($filtro) > 0) ? true : false);
                            $nombre_mes_solvencia_seleccionado = $this->mesSolvenciaEstudiante($request->messolvencia, $pagosordenados, $esta_solvente);

                            array_push($estudiantes, array(
                                'id' =>  Hashids::encode($ficha->id),
                                'carnet' => $ficha->solo_estudiante->carnet,
                                'es_becado' =>$ficha->es_becado,                                   
                                'esta_solvente' => $esta_solvente,
                                'grado' => array(
                                    'nombre' => $value->gradocompleto,
                                    'nombresinciclo' => $value->gradosinciclo
                                ),
                                'estudiante' => array(
                                    'nombre_completo' => $ficha->solo_estudiante->nombre_completo, 
                                ),
                                'pagos' => $pagosordenados->values()->all(),
                                'nombre_mes_solvencia' => $nombre_mes_solvencia_seleccionado 
                            ));
                        }
                        
                    }
                }
            }
            $this->result = true;
            $this->message = 'se consulto';
            $this->records = $estudiantes;
            $this->statusCode = 200;    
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

    private function mesSolvenciaEstudiante($mes_solvencia, $pagosordenados, $esta_solvente) {
        $pagosordenados = $pagosordenados->toArray();
        $meses_pagados = array_filter($pagosordenados, function ($pago) {
            return $pago['estado'] == 1 && $pago['tipo_cargo'] == 1;
        });
    
        if (empty($meses_pagados)) {
            return '';
        }

        $mes_solvencia = is_numeric($mes_solvencia) ? (int)$mes_solvencia : $mes_solvencia;
        if (!filter_var($mes_solvencia, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 12]])) {
            $ultimo_indice = array_key_last($meses_pagados);
            return $meses_pagados[$ultimo_indice]['descripcion'] ?? '';
        }

        if ($esta_solvente) {
            foreach ($meses_pagados as $mespagado) {
                if ($mespagado['mes_pago'] == $mes_solvencia) {
                    return $mespagado['descripcion'] ?? '';
                }
            }
        }

        $ultimo_indice = array_key_last($meses_pagados);
        return $meses_pagados[$ultimo_indice]['descripcion'] ?? '';
    }
}
