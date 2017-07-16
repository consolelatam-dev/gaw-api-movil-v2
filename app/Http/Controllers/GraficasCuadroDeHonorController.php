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
          }
    }

    public function FiltrarCuadroDeHonorPorCiclo($ciclo){
         /*$grados = CicloGrados::with('grado','seccion','graficascuadrodehonoralumnosdestacados')->where('ciclo_id', $ciclo)->get();
         $array_estudiantes = array();

         if(count($grados) > 0){
            foreach ($grados as $key => $grado) {
                if(count($grado->fichas) > 0){
                    foreach ($grado->graficascuadrodehonoralumnosdestacados as $key => $ficha) {
                        array_push($array_estudiantes,$ficha);
                    }
                }
            }
         }

         return $array_estudiantes;*/
    }
}
