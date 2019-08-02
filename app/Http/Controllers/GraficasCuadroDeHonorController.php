<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hashids;
use App\CicloGrados;
class GraficasCuadroDeHonorController extends Controller
{
	protected $result = false;
	protected $message = "";
	protected $records = array();
	protected $statusCode = 200;
    public function ConsultarProbableCuadroDeHonor(Request $request){
    	try 
    	{
    		$arrayCuadroDehonor = array();
    		$arrayCuadroDehonor = $this->FiltrosCuadroDeHonor($request);
    		if(count($arrayCuadroDehonor) > 0)
    		{
    			$this->result = true;
    			$this->message = "Los cuadros de honor se consultaron exitosamente!. ";
    			$this->records = $arrayCuadroDehonor;
    		}
    		else
    		{
    			$this->result = false;
    			$this->message = "No se pudo obtener el cuadro de honor";
    		}
    	} 
    	catch (\Exception $e) 
    	{	
    		$this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : ' Ocurrio un error! ';
    		$this->statusCode = 200;
    	}
    	finally 
    	{
    		$records = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];

    		return response()->json($records,$this->statusCode);
    	}
    }

    public function FiltrosCuadroDeHonor($request){
    	 $ciclo =  ($request['ciclo'] === 0 || empty($request['ciclo'])) ? 0 : Hashids::decode($request['ciclo'])[0];       
         $grado = ($request['grado'] === 0 || empty($request['grado'])) ? 0 : Hashids::decode($request['grado'])[0];
         $nivel = ($request['nivel'] === 0 || empty($request['nivel'])) ?  0 : $request['nivel'];
    
         if($ciclo != 0 && $grado == 0 && $nivel == 0){
            return $this->FiltrarCuadroDeHonorPorCiclo($ciclo);
          }else if($ciclo != 0 && $grado == 0 && $nivel != 0){
            return $this->FiltrarCuadroDeHonorPorCicloYNivel($ciclo,$nivel);
          }else if($grado != 0){
            return $this->FiltrarCuadroDeHonorPorGrado($grado);
          }
    }

    public function FiltrarCuadroDeHonorPorCiclo($ciclo){
         ini_set('memory_limit', '300M');
          //ini_set("max_execution_time", 70);
         $grados = CicloGrados::with('grado','seccion','graficascuadrodehonoralumnosdestacados')->where('ciclo_id', $ciclo)->get();
         $array_cuadrodehonorporgrado = array();

         if(count($grados) > 0){
            foreach ($grados as  $grado) {
                if(count($grado->graficascuadrodehonoralumnosdestacados) > 0){
                    $array_estudiantes_delgrado = array();
                    foreach ($grado->graficascuadrodehonoralumnosdestacados as  $ficha) {
                        $numerocursos = count($ficha->notasgraficascuadrodehonor);
                        $promediocuadrodehonor = 0;

                        if(count($ficha->notasgraficascuadrodehonor)){
                            $sumatorianota1 = 0;
                            $sumatorianota2 = 0;
                            $sumatorianota3 = 0;
                            $sumatorianota4 = 0;
                            foreach ($ficha->notasgraficascuadrodehonor as  $nota) {
                                $sumatorianota1 += $this->validarNulos($nota->nota1);
                                $sumatorianota2 += $this->validarNulos($nota->nota2);
                                $sumatorianota3 += $this->validarNulos($nota->nota3);
                                $sumatorianota4 += $this->validarNulos($nota->nota4);
                            }
                            $promedionota1 = $sumatorianota1 / $numerocursos;
                            $promedionota2 = $sumatorianota2 / $numerocursos;
                            $promedionota3 = $sumatorianota3 / $numerocursos;
                            $promedionota4 = $sumatorianota4 / $numerocursos;

                            $promediocuadrodehonor = ($promedionota1 +$promedionota2 + $promedionota3)/3;
                        }
                        array_push($array_estudiantes_delgrado,array(
                            'id' => $ficha->id,
                            'nombre' => $ficha->solo_estudiante->nombre_completo,
                            'promedio' => round($promediocuadrodehonor,2)
                        ));
                    }

                    if(count($array_estudiantes_delgrado) > 0){
                        $filtrarpromediomasalto = collect($array_estudiantes_delgrado)->sortByDesc('promedio')->take(3);
                        array_push($array_cuadrodehonorporgrado,array(
                            'id' => $grado->id,
                            'nombre' => $grado->gradocompleto,
                            'alumnos' => $filtrarpromediomasalto->values()->all()
                        ));
                    }
                }
            }
         }

         return $array_cuadrodehonorporgrado;
    }

    public function FiltrarCuadroDeHonorPorCicloYNivel($ciclo,$nivel){
                 ini_set('memory_limit', '300M');
          //ini_set("max_execution_time", 70);
         $grados = CicloGrados::with('grado','seccion','graficascuadrodehonoralumnosdestacados')->where('ciclo_id', $ciclo)->get();
         $array_cuadrodehonorporgrado = array();

         if(count($grados) > 0){
            foreach ($grados as  $grado) {
               if($grado->grado->nivel == $nivel){ 
                    if(count($grado->graficascuadrodehonoralumnosdestacados) > 0){
                        $array_estudiantes_delgrado = array();
                        foreach ($grado->graficascuadrodehonoralumnosdestacados as  $ficha) {
                            $numerocursos = count($ficha->notasgraficascuadrodehonor);
                            $promediocuadrodehonor = 0;

                            if(count($ficha->notasgraficascuadrodehonor)){
                                $sumatorianota1 = 0;
                                $sumatorianota2 = 0;
                                $sumatorianota3 = 0;
                                $sumatorianota4 = 0;
                                foreach ($ficha->notasgraficascuadrodehonor as  $nota) {
                                    $sumatorianota1 += $this->validarNulos($nota->nota1);
                                    $sumatorianota2 += $this->validarNulos($nota->nota2);
                                    $sumatorianota3 += $this->validarNulos($nota->nota3);
                                    $sumatorianota4 += $this->validarNulos($nota->nota4);
                                }
                                $promedionota1 = $sumatorianota1 / $numerocursos;
                                $promedionota2 = $sumatorianota2 / $numerocursos;
                                $promedionota3 = $sumatorianota3 / $numerocursos;
                                $promedionota4 = $sumatorianota4 / $numerocursos;

                                $promediocuadrodehonor = ($promedionota1 +$promedionota2 + $promedionota3)/3;
                            }
                            array_push($array_estudiantes_delgrado,array(
                                'id' => $ficha->id,
                                'nombre' => $ficha->solo_estudiante->nombre_completo,
                                'promedio' => round($promediocuadrodehonor,2)
                            ));
                        }

                        if(count($array_estudiantes_delgrado) > 0){
                            $filtrarpromediomasalto = collect($array_estudiantes_delgrado)->sortByDesc('promedio')->take(3);
                            array_push($array_cuadrodehonorporgrado,array(
                                'id' => $grado->id,
                                'nombre' => $grado->gradocompleto,
                                'alumnos' => $filtrarpromediomasalto->values()->all()
                            ));
                        }
                    }
                }
            }
         }

         return $array_cuadrodehonorporgrado;
    }
    public function FiltrarCuadroDeHonorPorGrado($grado){
          ini_set('memory_limit', '300M');
         $grados = CicloGrados::with('grado','seccion','graficascuadrodehonoralumnosdestacados')->find($grado);
         $array_cuadrodehonorporgrado = array();

         if(count($grados) > 0){
            if(count($grados->graficascuadrodehonoralumnosdestacados) > 0){
                $array_estudiantes_delgrado = array();
                foreach ($grados->graficascuadrodehonoralumnosdestacados as  $ficha) {
                    $numerocursos = count($ficha->notasgraficascuadrodehonor);
                    $promediocuadrodehonor = 0;

                    if(count($ficha->notasgraficascuadrodehonor)){
                        $sumatorianota1 = 0;
                        $sumatorianota2 = 0;
                        $sumatorianota3 = 0;
                        $sumatorianota4 = 0;
                        foreach ($ficha->notasgraficascuadrodehonor as  $nota) {
                            $sumatorianota1 += $this->validarNulos($nota->nota1);
                            $sumatorianota2 += $this->validarNulos($nota->nota2);
                            $sumatorianota3 += $this->validarNulos($nota->nota3);
                            $sumatorianota4 += $this->validarNulos($nota->nota4);
                        }
                        $promedionota1 = $sumatorianota1 / $numerocursos;
                        $promedionota2 = $sumatorianota2 / $numerocursos;
                        $promedionota3 = $sumatorianota3 / $numerocursos;
                        $promedionota4 = $sumatorianota4 / $numerocursos;

                        $promediocuadrodehonor = ($promedionota1 +$promedionota2 + $promedionota3)/3;
                    }
                    array_push($array_estudiantes_delgrado,array(
                        'id' => $ficha->id,
                        'nombre' => $ficha->solo_estudiante->nombre_completo,
                        'promedio' => round($promediocuadrodehonor,2)
                    ));
                }

                if(count($array_estudiantes_delgrado) > 0){
                    $filtrarpromediomasalto = collect($array_estudiantes_delgrado)->sortByDesc('promedio')->take(3);
                    array_push($array_cuadrodehonorporgrado,array(
                        'id' => $grados->id,
                        'nombre' => $grados->gradocompleto,
                        'alumnos' => $filtrarpromediomasalto->values()->all()
                    ));
                }
            }
         }

         return $array_cuadrodehonorporgrado;
    }


    public function validarNulos($nota){
            return  (is_null($nota) ? 0 : $nota );
    }
}

