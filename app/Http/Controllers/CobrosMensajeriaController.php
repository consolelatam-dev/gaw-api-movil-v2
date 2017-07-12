<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CicloGrados;


class CobrosMensajeriaController extends Controller
{
	protected $result = false;
	protected $message = "";
	protected $records = array();
	protected $statusCode = 200;
    public function ConsultarAlumnosDeudoresPorMesPago(Request $Request){
    	try
    	{ 
            $grados = CicloGrados::with('grado','seccion','fichas')->where('ciclo_id', 1)->get();	
            $this->result = true;
            $this->message ="se consultaron correctamente";
            $this->records = $grados;
    	}	
    	catch(\Exception $e)
    	{
    		$this->result = false;
    		$this->message = env('APP_DEBUG') ? $e->getMessage() : "Ocurrio un error!";
    	}
    	finally
    	{
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];
    		return response()->json($response,$this->statusCode);
    	}
    }
}
