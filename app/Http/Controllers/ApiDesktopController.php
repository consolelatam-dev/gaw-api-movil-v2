<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Asistencias;
use App\FichaInscripciones;
use Auth;
use Carbon\Carbon;

class ApiDesktopController extends Controller
{
	private $result = false;
	private $message = ''    ;
	private $records = array();
	private $statusCode = 200;


	public function cargarAsistencias(Request $request)
	{
		try
		{
			\DB::beginTransaction();
			$email = $request->input('email');
	        $password = $request->input('password');        
	        $seCompletoTransferencia = false;

	        if(Auth::attempt(['email' => $email, 'password' => $password]))
	        {   
	        	if($request->asistencias)	
	        	{
	        		$asistencias = json_decode($request->asistencias, true);

	        		foreach ($asistencias as $key => $asistencia) 
	        		{
	        			$existeFicha = FichaInscripciones::where('carnet', $asistencia['carnet'])->first();

	        			if($existeFicha)
	        			{
	        				$nuevaAsistencia = new Asistencias();
	        				$nuevaAsistencia->ficha_inscripcion_id = $existeFicha->id;
	        				$nuevaAsistencia->observaciones = "Ingreso al establecimiento.";
	        				$nuevaAsistencia->estado = 1;
	        				$nuevaAsistencia->fechahora = Carbon::createFromFormat('d/m/Y H:i:s', $asistencia['fechahora'])->toDateTimeString();
	        				$nuevaAsistencia->save();

	        				if($nuevaAsistencia)
	        				{
	        					$seCompletoTransferencia = true;
	        				}
	        				else
	        				{
	        					\DB::rollback();
				        		$this->message = "No se completo la transferencia.";
					          	$this->result = false;
				            	$this->statusCode = 200;
	        				}
	        			}
	        		}

	        		if($seCompletoTransferencia)
	        		{
	        			\DB::commit();
		        		$this->message = "Se completo la transferencia de las asistencias exitosamente.";
			          	$this->result = true;
		            	$this->statusCode = 200;	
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
	        		\DB::rollback();
	        		$this->message = "No se esta enviando el paquete de asistencias.";
		          	$this->result = false;
	            	$this->statusCode = 200;
	        	}
	        }
	        else
	        {
	        	\DB::rollback();
	            $this->message = "Sus  credenciales son incorrectas.";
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
