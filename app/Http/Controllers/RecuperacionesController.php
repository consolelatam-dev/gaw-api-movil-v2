<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\repositories\RecuperacionesRepository;
use App\Cursos;
use App\CicloGrados;
use App\DocenteCursos;
use App\FichaInscripciones;
use App\Notas;
use Hashids;
use Validator;

use App\Http\Requests\AsignarRecuperacionesRequest;
class RecuperacionesController extends Controller
{
	protected $statusCode = 200;
    protected $message = "";
    protected $result = false;
    protected $records = array();
	protected $repositoryRecuperacion;

	protected $mensaje_error = '';


    public function __construct(RecuperacionesRepository $repositoryRecuperacion){
			$this->repositoryRecuperacion = $repositoryRecuperacion;
	}

	public function ConsultarRecuperacionesGradoYCurso(Request $request){
		try {
			$idgrado = Hashids::decode($request->idgrado)[0];
			$idcurso = Hashids::decode($request->idcurso)[0];


	        $consultarrecuperaciones = $this->repositoryRecuperacion->GradoYCursosConRecuperaciones($idgrado,$idcurso);
	        $existeperdieron = count($consultarrecuperaciones['perdieron']);
	        $existerecuperan = count($consultarrecuperaciones['recuperacion']);

			if($existeperdieron > 0 || $existerecuperan > 0){
				$this->result = true;
				$this->message = "Recuperaciones consultadas exitosamente !";
				$this->records = $consultarrecuperaciones;
				$this->statusCode = 200;
			}else{
				$this->result = false;
				$this->message = "No Existen estudiantes con recuperaciones o que perdieron el curso";
				$this->statusCode = 200;
			}
		} catch (\Exception $e) {
			$this->result = false;
			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.';
			$this->statusCode = 500;
		}
		finally{
			$response = [
				'result' => $this->result,
				'message' => $this->message,
				'records' => $this->records
			];

			return response()->json($response,$this->statusCode);
		}
	}

	public function ConsultarCursosPerdidosXFicha($id){
		try {
			
	        $consultarcursosperdidos = $this->repositoryRecuperacion->CursosPerdidosPorEstudiante($id);

			if(count($consultarcursosperdidos) > 0){
				$this->result = true;
				$this->message = "Recuperaciones consultadas exitosamente !";
				$this->records = $consultarcursosperdidos[0];
				$this->statusCode = 200;
			}else{
				$this->result = false;
				$this->message = "No se encontro ningún curso perdido";
				$this->statusCode = 200;
			}
		} catch (\Exception $e) {
			$this->result = false;
			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.';
			$this->statusCode = 500;
		}
		finally{
			$response = [
				'result' => $this->result,
				'message' => $this->message,
				'records' => $this->records
			];

			return response()->json($response,$this->statusCode);
		}
	}

	public function AsignarRecuperaciones(AsignarRecuperacionesRequest $request){
		try 
        {
        	\DB::beginTransaction();

			$array_notasguardadas = array();
        	$notas = json_decode($request->notas, true);
			$nota = $request->nota;
			$accion = $request->accion;
			//case : crear, editar
			
        	$array_errores = array();
        										 
			if(count($notas) > 0){
				foreach ($notas as $key => $value) {
		    		$idnota = $value['idnota'];//Hashids::decode($value['idnota'])[0];
					$validator = Validator::make(collect($value)->all(), [
				            'idnota' => 'required',
				            'nota_recuperacion' => 'required|numeric|between:0,100',
				    ]);

				    if ($validator->fails()) {
				        $this->mensaje_error = implode(', ',$validator->errors()->all()); 
				        //array_push($array_errores, $validator->errors());
				    }else{
				    	$updatenota = Notas::with('fichaestudiante')->find($idnota);
			        	if($updatenota->fichaestudiante->estado == 1){
			        		switch ($accion) {
			        			case 'crear':
			        				$updatenota->nota_recuperacion = $value['nota_recuperacion'];
			        				$updatenota->save();

			        				if($updatenota) array_push($array_notasguardadas, $updatenota);
			        			break;
			        			case 'editar':
			        				$updatenota->nota_recuperacion = $value['nota_recuperacion'];
			        				$updatenota->save();
			        		
			        				if($updatenota) array_push($array_notasguardadas, $updatenota);
			        			break;
			        		}
		    			}else{
		    				$this->mensaje_error = "El estudiante no esta activo.";
		    			}
				    }
	    		}
			}else{
				$this->mensaje_error = "No se recibieron notas !";
			}
			
			if(count($array_notasguardadas) > 0){
				\DB::commit();
		    	$this->message = "notas asignadas correctamente";
	    		$this->result = true;
	    		$this->statusCode = 200;
			}else{
				\DB::rollback();
				$this->message = $this->mensaje_error;
				$this->result = false;
				$this->statusCode = 200;
			}	
			//nota : nota , accion : "crear", docente_curso_id: iddocentecursoactivo ,notas : JSON.stringify(arreglonotas)
         } 
        catch (\Exception $e) 
        {
        	\DB::rollback();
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

    public function FinalizarRecuperacionXId($id){
		try {
			\DB::beginTransaction();

			$updateNotas = Notas::find($id)->update([
				'finalizar_ingreso_recuperaciones' => 1,
			]);

			if($updateNotas){
				\DB::commit();
				$this->result = true;
				$this->message = "Se finalizo el ingreso de recuperacion exitosamente!";
				$this->statusCode = 200;
			}else{
				\DB::rollback();
				$this->result = false;
				$this->message = "No se pudo finalizar la recuperación";
				$this->statusCode = 200;
			}


			
		} catch (\Exception $e) {
			\DB::rollback();
			$this->result = false;
			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.';
			$this->statusCode = 500;
		}
		finally{
			$response = [
				'result' => $this->result,
				'message' => $this->message,
				'records' => $this->records
			];

			return response()->json($response,$this->statusCode);
		}



    }




 




}
