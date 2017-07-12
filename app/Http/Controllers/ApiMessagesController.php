<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Nexmo;

class ApiMessagesController extends Controller 
{

	protected $result = false;
	protected $message = "";
	protected $records = array();
	protected $statusCode = 200;
    public function smsCobranza()
    {
    	try
    	{

	    	$sendmessage = 	Nexmo::message()->send([
			    'to' => '50244792274',
			    'from' => 'NEXMO',
			    'text' => 'Hola estoy enviando desde laravel.'
			]);

			if($sendmessage)
			{
				$responsemss = array('to' => $sendmessage['to'],'message-id' => $sendmessage['message-id'],'status' => $sendmessage['status']);

				$this->result =true;
				$this->message = "se enviaron correctamente los mensajes";
				$this->records = $responsemss;
				$this->statusCode = 200;
			}
    	}
    	catch(\Exception $e)
    	{
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->statusCode = 200;
 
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
