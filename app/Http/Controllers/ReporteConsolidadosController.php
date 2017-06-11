<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notas;
use App\DocenteCursos;
use App\CicloGrados;
use App\FichaInscripciones;
use Excel;
use Hashids;

class ReporteConsolidadosController extends Controller
{
    protected $message = "";
	protected $result = false;
	protected $statusCode = 200;
	protected $records = array();
	public function reporteexcelconsolidados(Request $request){
		$arrayconsolidados = $this->consultaconsolidados($request);
		$columnamasgrande = $this->verificarGradoConMasCursos($arrayconsolidados);
		 Excel::create('ReporteConsolidado', function($excel) use ($arrayconsolidados,$columnamasgrande) {
     
                $excel->sheet('Consolidado', function($sheet) use ($arrayconsolidados,$columnamasgrande)  {
                    $sheet->loadView('layouts.reportes.notas.excelreporteconsolidado', array('consolidados' => $arrayconsolidados,'columnamayor' => $columnamasgrande));
                });
            })->export('xls');

	}

	public function reportepdfconsolidados(Request $request){
		  $arrayconsolidados  = $this->consultaconsolidados($request);
		  $columnamasgrande = $this->verificarGradoConMasCursos($arrayconsolidados);
	      $view =  \View::make('layouts.reportes.notas.pdfreporteconsolidado', compact('arrayconsolidados','columnamasgrande'))->render();
	      $pdf = \App::make('dompdf.wrapper');
	      $pdf->loadHTML($view)->setPaper('a4','landscape');
	      return $pdf->stream('Consolidado');
	}
	

	public function ConsolidadosNotas(Request $request){
		try {
			  $arrayconsolidados = array();
			  $arrayconsolidados =  $this->consultaconsolidados($request);

			if(count($arrayconsolidados) > 0){
				  $this->message = "registros consultados correctamente";
				  $this->result = true;
				  $this->statusCode = 200;
				  $this->records = $arrayconsolidados;
			}else{
				  $this->message = "No se encontro ningun registro";
				  $this->result = false;
				  $this->statusCode = 200;
			}
		} catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : ' Ocurrio un error! ';
            $this->result = false;
            $this->statusCode = 200;
		}
		finally{
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);

		}
    }




	public function consultaconsolidados(Request $request){
		 $ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
         $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
         $nivel = ($request->nivel === 0 || empty($request->nivel)) ?  0 : $request->nivel;
         $notas = (count($request->notas) == 0 || empty($request->notas)) ? ["nota1"] : $request->notas;
         if($ciclo == 0 && $grado == 0 && $nivel == 0){
		 		return $this->FiltrarTodosLosConsolidados($notas);
          }
          else if($ciclo != 0 && $grado == 0 && $nivel == 0){
				return $this->FiltrarSoloXCiclo($ciclo,$notas);
          }
          else if($ciclo != 0 && $grado != 0){
				return $this->FiltrarSoloXGrado($grado,$notas);
          }
		  else if($ciclo == 0 && $grado==0 && $nivel != 0){
				return $this->FiltrarSoloXNivel($nivel,$notas);
		  }
		  else if($ciclo != 0 && $grado == 0 && $nivel != 0){
				return $this->FiltrarConCicloYNivel($ciclo,$nivel,$notas);
		  }
	}

	public function FiltrarTodosLosConsolidados($notafront){
		$arrayconsolidados = array();
		$consulta = 	CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
						 if($grado->estado == 1){
						 	$noessemestral =  ($grado->grado->es_semestral != 1 && $grado->grado->nivel !=9 && $grado->grado->nivel !=10 );
					 		$arraycursos = array();
						 	$arrayestudiantes = array();

							if(!empty($grado->reportenotasdocentecursos)  && count($grado->reportenotasdocentecursos) > 0 ){
								foreach ($grado->reportenotasdocentecursos as  $curso){
									if($curso->estado == 1){
						  				$arrcurso = array('id' => $curso->id,
						  									 'curso' => $curso->curso->nombre,
						  									 'docente' => (!empty($curso->docente) ? $curso->docente->first_name." ".$curso->docente->last_name : 'S/A') );
						  				array_push($arraycursos,$arrcurso);
									}
								}	
							}
							if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
								foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
										if($ficha->estado == 1){
											$notas = array();
											if(!empty($ficha->notas) && count($ficha->notas) > 0){
												
												foreach ($ficha->notas as  $nota){
													$sumatorianotas = 0;
													$totalnotas  = 0;
													foreach ($notafront as $key => $value) {
														if($noessemestral){
															$sumatorianotas += $this->ValidarPasoDeNota($nota, $value);
															$totalnotas++;
														}else{
															if($value != "nota3" || $value!="nota4"){
																$sumatorianotas += $this->ValidarPasoDeNota($nota, $value);
																$totalnotas++;
															}
														}
													}

													$promedionotas = $sumatorianotas/$totalnotas;

													if($nota->docentecurso->estado == 1){
														array_push($notas,array(
															'curso' => $nota->docentecurso->curso->nombre,
															'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
															'nota' =>      $promedionotas
														));
													}
												}
											}
											if(count($notas) > 0){
												array_push($arrayestudiantes, array(
													'nombre' => $ficha->solo_estudiante->nombrecompleto,
													'notas' => $notas
												));
											}
										}
								}
							}
							if(count($arrayestudiantes) > 0){
							   
									$coll = collect($arrayestudiantes)->sortBy('nombre');
									$collectestudiantes = $coll->values()->all();

							   $arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo, 
												'cursos' => $arraycursos,'estudiantes' => $collectestudiantes);

								array_push($arrayconsolidados,$arraygrados);


							}
						}
					}
			  }

		return $arrayconsolidados;
	}

	public function FiltrarSoloXCiclo($ciclo,$notafront){
		$arrayconsolidados = array();
		$consulta = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')
							   ->where('ciclo_id',$ciclo)
							   ->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
						 if($grado->estado == 1){

						 	$noessemestral =  ($grado->grado->es_semestral != 1 && $grado->grado->nivel !=9 && $grado->grado->nivel !=10 );
					 		$arraycursos = array();
						 	$arrayestudiantes = array();

							if(!empty($grado->reportenotasdocentecursos)  && count($grado->reportenotasdocentecursos) > 0 ){
								foreach ($grado->reportenotasdocentecursos as  $curso){
									if($curso->estado == 1){
						  				$arrcurso = array('id' => $curso->id,
						  									 'curso' => $curso->curso->nombre,
						  									 'docente' => (!empty($curso->docente) ? $curso->docente->first_name." ".$curso->docente->last_name : 'S/A'));
						  				array_push($arraycursos,$arrcurso);
									}
								}	
							}
							if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
								foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
										if($ficha->estado == 1){
											$notas = array();
											if(!empty($ficha->notas) && count($ficha->notas) > 0){
												
												foreach ($ficha->notas as  $nota){
													if($noessemestral){
														$promedionotas = ($this->validarNulos($nota->nota1) + $this->validarNulos($nota->nota2)+$this->validarNulos($nota->nota3)+$this->validarNulos($nota->nota4))/4;
													}
													else{
														$promedionotas = ($this->validarNulos($nota->nota1)+$this->validarNulos($nota->nota2))/2;
													}
													

													if($nota->docentecurso->estado == 1){
														array_push($notas,array(
															'curso' => $nota->docentecurso->curso->nombre,
															'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
															'nota' =>      $promedionotas
														));
													}
												}
											}
											if(count($notas) > 0){
												array_push($arrayestudiantes, array(
													'nombre' => $ficha->solo_estudiante->nombrecompleto,
													'notas' => $notas
												));
											}
										}
								}
							}
							if(count($arrayestudiantes) > 0){
								$coll = collect($arrayestudiantes)->sortBy('nombre');
								$collectestudiantes = $coll->values()->all();

							   $arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo, 
												'cursos' => $arraycursos,'estudiantes' => $collectestudiantes);

								array_push($arrayconsolidados,$arraygrados);
							}
						}
					}
			  }

		return $arrayconsolidados;	
	}

	public function FiltrarSoloXGrado($idgrado,$notafront){
		$arrayconsolidados = array();
		$grado = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')
							   ->find($idgrado);
			  if($grado){
						 if($grado->estado == 1){

						 	$noessemestral =  ($grado->grado->es_semestral != 1 && $grado->grado->nivel !=9 && $grado->grado->nivel !=10 );
					 		$arraycursos = array();
						 	$arrayestudiantes = array();

							if(!empty($grado->reportenotasdocentecursos)  && count($grado->reportenotasdocentecursos) > 0 ){
								foreach ($grado->reportenotasdocentecursos as  $curso){
									if($curso->estado == 1){
						  				$arrcurso = array('id' => $curso->id,
						  									 'curso' => $curso->curso->nombre,
						  									 'docente' => (!empty($curso->docente) ? $curso->docente->first_name." ".$curso->docente->last_name : 'S/A'));
						  				array_push($arraycursos,$arrcurso);
									}
								}	
							}
							if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
								foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
										if($ficha->estado == 1){
											$notas = array();
											if(!empty($ficha->notas) && count($ficha->notas) > 0){
												
												foreach ($ficha->notas as  $nota){
													if($noessemestral){
														$promedionotas = ($this->validarNulos($nota->nota1) + $this->validarNulos($nota->nota2)+$this->validarNulos($nota->nota3)+$this->validarNulos($nota->nota4))/4;
													}
													else{
														$promedionotas = ($this->validarNulos($nota->nota1)+$this->validarNulos($nota->nota2))/2;
													}

													if($nota->docentecurso->estado == 1){
														array_push($notas,array(
															'curso' => $nota->docentecurso->curso->nombre,
															'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
															'nota' => $promedionotas
														));
													}
												}
											}
											if(count($notas) > 0){
												array_push($arrayestudiantes, array(
													'nombre' => $ficha->solo_estudiante->nombrecompleto,
													'notas' => $notas
												));
											}
										}
								}
							}
							if(count($arrayestudiantes) > 0){
								$coll = collect($arrayestudiantes)->sortBy('nombre');
								$collectestudiantes = $coll->values()->all();
							    $arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo, 'cursos' => $arraycursos,'estudiantes' => $collectestudiantes);

								array_push($arrayconsolidados,$arraygrados);
							}
						}
			  }

		return $arrayconsolidados;	
	}

	public function FiltrarSoloXNivel($nivel,$notafront){
		$arrayconsolidados = array();
		$consulta = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')
							   ->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
					   if($grado->grado->nivel == $nivel){
							if($grado->estado == 1){	
								$noessemestral =  ($grado->grado->es_semestral != 1 && $grado->grado->nivel !=9 && $grado->grado->nivel !=10 );
						 		$arraycursos = array();
							 	$arrayestudiantes = array();
								

								if(!empty($grado->reportenotasdocentecursos)  && count($grado->reportenotasdocentecursos) > 0 ){
									foreach ($grado->reportenotasdocentecursos as  $curso){
										if($curso->estado == 1){
							  				$arrcurso = array('id' => $curso->id,
							  									 'curso' => $curso->curso->nombre,
							  									 'docente' => (!empty($curso->docente) ? $curso->docente->first_name." ".$curso->docente->last_name : 'S/A')); //$curso->docente->first_name." ".$curso->docente->last_name);
							  				array_push($arraycursos,$arrcurso);
										}
									}	
								}
								if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
									foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
											if($ficha->estado == 1){
												$notas = array();
												if(!empty($ficha->notas) && count($ficha->notas) > 0){
													foreach ($ficha->notas as  $nota){
														
														if($noessemestral){
															$promedionotas = ($this->validarNulos($nota->nota1) + $this->validarNulos($nota->nota2)+$this->validarNulos($nota->nota3)+$this->validarNulos($nota->nota4))/4;
														}
														else{
															$promedionotas = ($this->validarNulos($nota->nota1)+$this->validarNulos($nota->nota2))/2;
														}

														if($nota->docentecurso->estado == 1){
															array_push($notas,array(
																'curso' => $nota->docentecurso->curso->nombre,
																'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
																'nota' => $promedionotas
															));
														}
													}
												}
												if(count($notas) > 0){
													array_push($arrayestudiantes, array(
														'nombre' => $ficha->solo_estudiante->nombrecompleto,
														'notas' => $notas
													));
												}
											}
									}
								}
								if(count($arrayestudiantes) > 0){
									$coll = collect($arrayestudiantes)->sortBy('nombre');
									$collectestudiantes = $coll->values()->all();
								    $arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo, 'cursos' => $arraycursos,'estudiantes' => $collectestudiantes);

									array_push($arrayconsolidados,$arraygrados);
								}
							}
					    }
					}
			  }

		return $arrayconsolidados;	
	}


	public function FiltrarConCicloYNivel($ciclo,$nivel,$notafront){

		$arrayconsolidados = array();
		$consulta = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')
							   ->where('ciclo_id',$ciclo)
							   ->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
					   if($grado->grado->nivel == $nivel){
							 if($grado->estado == 1){
							 	$noessemestral =  ($grado->grado->es_semestral != 1 && $grado->grado->nivel !=9 && $grado->grado->nivel !=10 );
						 		$arraycursos = array();
							 	$arrayestudiantes = array();

								if(!empty($grado->reportenotasdocentecursos)  && count($grado->reportenotasdocentecursos) > 0 ){
									foreach ($grado->reportenotasdocentecursos as  $curso){
										if($curso->estado == 1){
							  				$arrcurso = array('id' => $curso->id,
							  									 'curso' => $curso->curso->nombre,
							  									 'docente' => (!empty($curso->docente) ?  $curso->docente->first_name." ".$curso->docente->last_name : 'S/A' ));
							  				
							  				array_push($arraycursos,$arrcurso);
										}
									}	
								}
								if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
									foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
											if($ficha->estado == 1){
												$notas = array();
												if(!empty($ficha->notas) && count($ficha->notas) > 0){
													
													foreach ($ficha->notas as  $nota){
														if($noessemestral){
															$promedionotas = ($this->validarNulos($nota->nota1) + $this->validarNulos($nota->nota2)+$this->validarNulos($nota->nota3)+$this->validarNulos($nota->nota4))/4;
														}
														else{
															$promedionotas = ($this->validarNulos($nota->nota1)+$this->validarNulos($nota->nota2))/2;
														}
														if($nota->docentecurso->estado == 1){
															array_push($notas,array(
																'curso' => $nota->docentecurso->curso->nombre,
																'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
																'nota' =>      $promedionotas
															));
														}
													}
												}
												if(count($notas) > 0){
													array_push($arrayestudiantes,[
														'nombre' => $ficha->solo_estudiante->nombrecompleto,
														'notas' => $notas
													]);
												}
											}
									}
								}
								if(count($arrayestudiantes) > 0){
									$coll = collect($arrayestudiantes)->sortBy('nombre');
									$collectestudiantes = $coll->values()->all();

								    $arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,'cursos' => $arraycursos,'estudiantes' => $collectestudiantes);

									array_push($arrayconsolidados,$arraygrados);
								}
							}
						}
					}
			  }

		return $arrayconsolidados;	
	}


	public function NombreArchivoConsolidado($request){
			$nombre = '';

			 $ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
	         $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
	         $nivel = ($request->nivel === 0 || empty($request->nivel)) ?  0 : $request->nivel;
	         $nota = ($request->nota === 0 || empty($request->nota)) ? "nota1" : $request->nota;
	}


	public function validarNulos($nota){
		return  (is_null($nota) ? 0 : $nota );
	}


	public function ValidarPasoDeNota($notadb, $notafront){
		switch($notafront){
			case 'nota1' :
				return  $notadb->nota1;	
			break;
			case 'nota2' :
				return $notadb->nota2;
			break;
			case 'nota3' : 
				return $notadb->nota3;
			break;
			case 'nota4' :
				return $notadb->nota4;
			break;
		}

	}

	public function verificarGradoConMasCursos($grados){
		$cantidadalta = 0;
		foreach ($grados as $key => $value) {
			if(count($value['cursos']) > $cantidadalta)
					$cantidadalta = count($value['cursos']);
		}
		return $cantidadalta;
	}
}
