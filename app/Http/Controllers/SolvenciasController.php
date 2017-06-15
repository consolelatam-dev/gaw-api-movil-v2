<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Carbon\Carbon;
use Hashids;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;
use App\CicloGrados;
class SolvenciasController extends Controller
{
	private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
	//Carbon::now()->month
    public function ConsultarAlumnosSolventesActual(Request $request){
    	try {
    		/*$grados = CicloGrados::with('grado','seccion','fichas')->where('ciclo_id', session()->get('ciclo')->id)->get();
    		$estudiantes = array();
    		if(count($grados) > 0){
    			foreach($grados as $grado){
	    			  foreach ($grado->fichas as $key => $value) {
	    			   if($value->estado == 1){
		    				array_push($estudiantes,[
		    					'idficha' => $value->id,
		    					'carnet' => $value->carnet,



		    				])
	    				}
	    			}
    			}
    		}*/






    	} catch (\Exception $e) {
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->statusCode = 200;
    	}
    	finally{
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];   			

    		return response()->json($this->statusCode,$response);
    	}
    }
}
