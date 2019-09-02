<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notas;
use App\DocenteCursos;
use Hashids;
use Excel;
use App\Http\Requests\AsignarNotasRequest;

class NotasController extends Controller
{
	 private $message = '';
	 private $result = false;
	 private $records = array();
	 private $statusCode = 500;
	
	 public function FormatoExcelNotas($iddocentecurso){
		   $notas = array();
           $id = Hashids::decode($iddocentecurso)[0];
		   $consulta = Notas::with('fichaestudiante')->where('docente_curso_id',$id)->get();       
			
			if($consulta->count() > 0 ){
				foreach ($consulta as $key => $value) {
					if($value->fichaestudiante->estado == 1){	
						$estudiante = $value->fichaestudiante->solo_estudiante;

						if($value->fichaestudiante->ciclogrado_reporte->grado->nivel != 9 && $value->fichaestudiante->ciclogrado_reporte->grado->nivel != 10 && $value->fichaestudiante->ciclogrado_reporte->grado->es_semestral == 0){
							array_push($notas,array(
								//'ficha_inscripcion_id' => Hashids::encode($value->fichaestudiante->id),
								'nombresestudiante' => $estudiante->first_name ." ". $estudiante->last_name,
							    //'carnetestudiante' => $value->fichaestudiante->carnet,
							    'nota1' => ($value->nota1 == NULL || $value->nota1 == " " ) ? "0" : $value->nota1 ,
							    'nota2' => ($value->nota2 == NULL || $value->nota2 == " " ) ? "0" : $value->nota2,
							    'nota3' => ($value->nota3 == NULL || $value->nota3 == " " ) ? "0" : $value->nota3,
							    'nota4' => ($value->nota4 == NULL || $value->nota4 == " " ) ? "0" : $value->nota4
							));
						}else if($value->fichaestudiante->ciclogrado_reporte->grado->nivel == 9 || $value->fichaestudiante->ciclogrado_reporte->grado->nivel == 10 && $value->fichaestudiante->ciclogrado_reporte->grado->es_semestral == 1){
							array_push($notas,array(
								//'ficha_inscripcion_id' => Hashids::encode($value->fichaestudiante->id),
								'nombresestudiante' => $estudiante->first_name ." ". $estudiante->last_name,
							    //'carnetestudiante' => $value->fichaestudiante->carnet,
							    'nota1' => ($value->nota1 == NULL || $value->nota1 == " " ) ? "0" : $value->nota1 ,
							    'nota2' => ($value->nota2 == NULL || $value->nota2 == " " ) ? "0" : $value->nota2,
							));
						}
					}
				} 


	           Excel::create('formatonotas', function($excel) use ($notas) {
	     
	                $excel->sheet('formatonotas', function($sheet) use ($notas)  {
	                    //$sheet->loadView('layouts.catalogos.gestiongrados.formatonotasexcel', array('notas' => $notas));
	                	$sheet->fromArray($notas);
	                });
	            })->export('xlsx');
			}
	 }
	


     public function ConsultarNotasXCurso($iddocentecurso){
        try 
        {
        	$notas = array();
        	$id = Hashids::decode($iddocentecurso)[0];
			$consulta = Notas::with('fichaestudiante')->where('docente_curso_id',$id)->get();       
			
			if($consulta->count() > 0 ){
				foreach ($consulta as $key => $value) {
					if($value->fichaestudiante->estado == 1){
					$estudiante = $value->fichaestudiante->solo_estudiante;
					$estudiante->setInverseNames(true);
						array_push($notas,array(
							'idnota' => Hashids::encode($value->id),
							'ficha_inscripcion_id' => Hashids::encode($value->fichaestudiante->id),
							'nombresestudiante' => $estudiante->nombre_completo,
						    'carnetestudiante' => $value->fichaestudiante->carnet,
						    'nota1' => $value->nota1,
						    'nota2' => $value->nota2,
						    'nota3' => $value->nota3,
						    'nota4' => $value->nota4,
						    'finalizar_ingreso_bimestres' => $value->finalizar_ingreso_bimestres,
						    'notarecuperacion' => $value->nota_recuperacion,
						    'observaciones' => $value->observaciones,
						));
					}
				}

				if(count($notas) > 0){
					$collnota = collect($notas)->sortBy('nombresestudiante');
	                $this->message = 'Consulta exitosa.';
	                $this->result = true;
	                $this->statusCode = 200;
	                $this->records = $collnota->values()->all();
	            }else{
	                $this->message = 'No tiene asignados notas en este curso.';
	                $this->result = false;
	                $this->statusCode = 200; 	
	            } 
			}else{
                $this->message = 'No tiene asignados notas en este curso.';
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
    public function AsignarNotas(AsignarNotasRequest $request){
		try 
        {
        	\DB::beginTransaction();

			$arraynotasguardadas = array();
        	$docente_curso_id  = Hashids::decode($request->docente_curso_id)[0];
    		$notas = json_decode($request->notas, true);
			$nota = $request->nota;
			$accion = $request->accion;
			
        	$verificarsinota1tienenull = Notas::whereDoesntHave('fichaestudiante',function($query){
        		$query->where('estado','!=',1);
        	})->whereNull('nota1')
        										->where('docente_curso_id',$docente_curso_id)
        										->count();
        	$verificarsinota2tienenull = Notas::whereDoesntHave('fichaestudiante',function($query){
        		$query->where('estado','!=',1);
        	})->whereNull('nota2')
        										->where('docente_curso_id',$docente_curso_id)
        										->count();
        	$verificarsinota3tienenull = Notas::whereDoesntHave('fichaestudiante',function($query){
        		$query->where('estado','!=',1);
        	})->whereNull('nota3')
        										->where('docente_curso_id',$docente_curso_id)
        										->count();
        	$verificarsinota4tienenull = Notas::whereDoesntHave('fichaestudiante',function($query){
        		$query->where('estado','!=',1);
        	})->whereNull('nota4')
        										->where('docente_curso_id',$docente_curso_id)
        										->count();
        	$verificarsinoterminoelingresodebimestres = Notas::where('finalizar_ingreso_bimestres',0)
												 ->where('docente_curso_id',$docente_curso_id)
        										 ->count();
        										 
			$cantidadnotasdelcurso = Notas::where('docente_curso_id',$docente_curso_id)->count();
			$cantidadnotasenviadas = count($notas);
			
			switch($accion){
				case "crear" : 
					switch($nota){
						case "nota1":
							if($verificarsinota1tienenull > 0 && $verificarsinota2tienenull > 0 && $verificarsinota3tienenull > 0 && $verificarsinota4tienenull > 0){
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota1",$notas);
							}else{
								\DB::rollback();
								$this->message = "Hubo problemas al crear la nota . Ya fue asignada la nota1";
								$this->result = false;
								$this->statusCode = 200;
							}
						break;
						case "nota2":
							if($verificarsinota1tienenull <= 0 && $verificarsinota2tienenull > 0 && $verificarsinota3tienenull > 0 && $verificarsinota4tienenull > 0){
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota2",$notas);
							}else{
								 \DB::rollback();
								$this->message = "Hubo problemas al crear la nota . Verifique si ya se dio la nota1 y que no se haya dado la nota2";
								$this->result = false;
								$this->statusCode = 200;
							}
						break;
						case "nota3":
							if($verificarsinota1tienenull <= 0 && $verificarsinota2tienenull <= 0 && $verificarsinota3tienenull > 0 && $verificarsinota4tienenull > 0)
							{
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota3",$notas);
							}else{
								
								\DB::rollback();
								$this->message = "Hubo problemas al crear la nota . Verifique si ya se dio nota1 y nota2  , Y que no se haya dado la nota3";
								$this->result = false;
								$this->statusCode = 200;

							}
						break;
						case "nota4":
							if($verificarsinota1tienenull <= 0 && $verificarsinota2tienenull <= 0 && $verificarsinota3tienenull <= 0 && $verificarsinota4tienenull > 0)
							{
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota4",$notas);
							}else{
								\DB::rollback();
								$this->message = "Hubo problemas al crear la nota . Verifique si ya se dio nota1, nota2, nota3 , Y que no se haya dado la nota4";
								$this->result = false;
								$this->statusCode = 200;

							}
						break;
					}
				break;
				case "editar" : 
				  switch($nota){
					case "nota1":
							//if($verificarsinota1tienenull <= 0 && $verificarsinota2tienenull > 0 && $verificarsinota3tienenull > 0 && $verificarsinota4tienenull > 0){
								
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota1",$notas);
							/*}else{

								\DB::rollback();
								$this->message = "Hubo problemas al editar la nota. Quizás ya fue asignado otra nota.";
								$this->result = false;
								$this->statusCode = 200;
							}*/
					break;
					case "nota2":
							//if($verificarsinota1tienenull <= 0 && $verificarsinota2tienenull <= 0 && $verificarsinota3tienenull > 0 && $verificarsinota4tienenull > 0){
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota2",$notas);
							/*}else{
								\DB::rollback();
								$this->message = "Hubo problemas al editar la nota. Quizás ya fue asignado otra nota.";
								$this->result = false;
								$this->statusCode = 200;
							//}*/						
					break;
					case "nota3" :
							//if($verificarsinota1tienenull <= 0 && $verificarsinota2tienenull <= 0 && $verificarsinota3tienenull <= 0 && $verificarsinota4tienenull > 0){
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota3",$notas);
							/*}else{
								\DB::rollback();
								$this->message = "Hubo problemas al editar la nota. Quizás ya fue asignado otra nota.";
								$this->result = false;
								$this->statusCode = 200;
							}*/
					break;
					case "nota4" : 
							//if($verificarsinota1tienenull <= 0 && $verificarsinota2tienenull <= 0 && $verificarsinota3tienenull <= 0 && $verificarsinota4tienenull <= 0 && $verificarsinoterminoelingresodebimestres > 0 ){
								$arraynotasguardadas = $this->GuardarNotas($docente_curso_id,"nota4",$notas);
							/*}else{
								\DB::rollback();
								$this->message = "Hubo problemas al editar la nota. Quizás ya fue asignado otra nota o que ya haya terminado e ingreso de bimestres";
								$this->result = false;
								$this->statusCode = 200;
							}*/
					break;	
				  }
			}

			if(count($arraynotasguardadas) > 0){
				\DB::commit();
		    	$this->message = "notas asignadas correctamente";
	    		$this->result = true;
	    		$this->statusCode = 200;
	    		$this->records = $arraynotasguardadas;
			}else{
				\DB::rollback();
				$this->message = "No se asignaron las notas";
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


    public function GuardarNotas($docente_curso_id,$notadar,$notas){
    	$arraynotasguardadas = array();
    	foreach ($notas as $key => $value) {
    		$idnota = Hashids::decode($value['idnota'])[0];
			/*$updatenota = Notas::where('ficha_inscripcion_id','=',$idficha)
							   ->where('docente_curso_id','=',$docente_curso_id)
							   ->first();
			*/
			$updatenota = Notas::with('fichaestudiante')->find($idnota);
			if($updatenota->fichaestudiante->estado == 1){
				$valornota = !empty($value['nota']) ? $value['nota'] : 0;  
				switch($notadar){
					case "nota1" :
						$updatenota->nota1 = $valornota; 
						$updatenota->save();
					break;
					case "nota2" :
						$updatenota->nota2 = $valornota; 
						$updatenota->save();
					break;
					case "nota3" :
						$updatenota->nota3 = $valornota; 
						$updatenota->save();
					break;
					case "nota4" :
						$updatenota->nota4 = $valornota; 
						$updatenota->save();
					break;			
				}
				array_push($arraynotasguardadas,$updatenota);
    		}
    	}

    	return $arraynotasguardadas;
    }

	public function FinalizarIngresoBimestres(Request $request){
		try 
        {
        	\DB::beginTransaction();
        	$notas = json_decode($request->notas, true);
			$arrayfinalizadoingresobimestre = array();
        	if(count($notas) > 0){
				foreach ($notas as $key => $value) {
		    		$idnota = Hashids::decode($value['idnota'])[0];
					$updatenota = Notas::with('fichaestudiante')->find($idnota);
					if($updatenota->fichaestudiante->estado == 1){
						$succesupdtate = $updatenota->update([
							'finalizar_ingreso_bimestres' => 1
						]);		
						if($succesupdtate)
							array_push($arrayfinalizadoingresobimestre,$updatenota);
		    		}
		    	}

		    	if(count($arrayfinalizadoingresobimestre) > 0){
		    		\DB::commit();
		    		$this->result = true;
		    		$this->message = "Se finalizo el ingreso de notas correctamente.";
		    		$this->statusCode = 200;
		    		$this->records = $arrayfinalizadoingresobimestre;
		    	}else{
	        		\DB::rollback();
	        		$this->result = false;
	        		$this->message = "No se pudo finalizar el ingreso de notas.";
	        		$this->statusCode = 200;
		    	}
        	}else{
        		\DB::rollback();
        		$this->result = false;
        		$this->message = "No se obtuvieron las notas";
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


}
