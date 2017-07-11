<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GraficasCuadroDeHonorController extends Controller
{
	protected $result = false;
	protected $message = "";
	protected $records = array();
	protected $statusCode = 200;
    public function ConsultarProbableCuadroDeHonor(Request $Request){
    	try 
    	{
    		$arrayCuadroDehonor = array();
    		$arrayCuadroDehonor = $this->FiltrosCuadroDeHonor($reqquest);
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

    public function FiltrosCuadroDeHonor($reqquest){
    	 $ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
         $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
         $nivel = ($request->nivel === 0 || empty($request->nivel)) ?  0 : $request->nivel;

    }
}
