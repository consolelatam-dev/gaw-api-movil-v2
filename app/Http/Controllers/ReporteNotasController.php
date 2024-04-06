<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notas;
use App\DocenteCursos;
use App\CicloGrados;
use App\FichaInscripciones;
use Excel;
use Hashids;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;
class ReporteNotasController extends Controller
{
	protected $message = "";
	protected $result = false;
	protected $statusCode = 200;
	protected $records = array();
	private $semestrereporte = 1;

	public function ReporteExcelNotasAlumnosYBimestres(Request $request){
		return "hola";
	}
	public function ReportePDFNotasAlumnosYBimestres(Request $request){
		  /*ini_set('memory_limit', '256M');
		  ini_set("max_execution_time", 70);*/
		  $arraynotasalumnos = array();
		  $arraynotasalumnos  = $this->PaginarColecciones($request,$this->FiltrosNotasAlumnoYBimestres($request))->toArray();
		  $arraynew =  $arraynotasalumnos['data'];
		  $view =  \View::make('layouts.reportes.notas.pdfreportenotasalumnosybimestres', compact('arraynew'))->render();
	      $pdf = \App::make('dompdf.wrapper');
		  $pdf->loadHTML($view);
		  $pdf->setPaper('legal', 'portrait');
	      return $pdf->stream('reportenotas');
	}

	public function ConsultaNotasAlumnosYBimestres(Request $request){
		try {
			  $arraynotas = array();
			  $arraynotas =  $this->PaginarColecciones($request,$this->FiltrosNotasAlumnoYBimestres($request));
			if(count($arraynotas) > 0){
				  $this->message = "registros consultados correctamente";
				  $this->result = true;
				  $this->statusCode = 200;
				  $this->records = $arraynotas;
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


	public function PaginarColecciones($request,$colleccion){
		$page =  (!empty($request['page']) ? $request['page'] : 1);
		$perPage = 20; //numero de pagina
		$offset = ($page * $perPage) - $perPage; 

		return new LengthAwarePaginator(
			array_slice($colleccion, $offset, $perPage, true), 
			count($colleccion),
			$perPage, 
			$page, 
			['path' => $request->url(), 'query' => $request->query()] 
		);
	}
	public function FiltrosNotasAlumnoYBimestres($request){

		 $this->semestrereporte = $request->semestre;
         $grado = Hashids::decode($request->grado)[0];
		 $fichaestudiante = ($request->ficha === 0 || empty($request->ficha)) ? 0 : Hashids::decode($request->ficha)[0];
		 
		 if($fichaestudiante != 0){
			return $this->FiltrarSoloXFicha($fichaestudiante);
		 } else {
			return $this->FiltrarSoloXGrado($grado);
		 }
	}

	public function FiltrarTodosLosAlumnosYNotas(){
		$arraynotas = array();
		$semestre = 1;
		$consulta = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
						 if($grado->estado == 1){
							if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
								foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
										if($ficha->estado == 1){
											$notas = array();
											if(!empty($ficha->notas) && count($ficha->notas) > 0){
												
												foreach ($ficha->notas as  $nota){
													
													if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte){
														$semestre = $nota->docentecurso->periodo;
														array_push($notas,array(
															'curso' => $nota->docentecurso->curso->nombre,
															'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),									
															'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
															'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
															'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
															'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4)
														));
													}
												}
											}
											if(count($notas) > 0){
												array_push($arraynotas, array(
													'grado' => array(
														'nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
														'nivel' => $grado->grado->nivel,
														'es_semestral' => $grado->grado->es_semestral,
														'semestre' => $semestre,
														'cantidad_ingreso_notas' => $grado->grado->cantidad_ingreso_notas
													),
													'carnet' => $ficha->solo_estudiante->carnet,
													'foto' => $ficha->solo_estudiante->path_profile,
													'nombre' => $ficha->solo_estudiante->nombre_completo,
													'notas' => $notas
												));
											}
										}
								}
							}
						}
					}
			  }

		return $arraynotas;
	}

	public function FiltrarSoloXCiclo($idciclo){
		$arraynotas = array();
		$semestre = 1;
		$consulta = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->where('ciclo_id',$idciclo)->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
						 if($grado->estado == 1){

							/*$arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
								'nivel' => $grado->grado->nivel,
								'es_semestral' => $grado->grado->es_semestral,
								'estudiantes' => array());*/

							if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
								foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
										if($ficha->estado == 1){
											$notas = array();
											if(!empty($ficha->notas) && count($ficha->notas) > 0){
												
												foreach ($ficha->notas as  $nota){
													if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte){
														$semestre = $nota->docentecurso->periodo;
														array_push($notas,array(
															'curso' => $nota->docentecurso->curso->nombre,
															'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),									
															'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
															'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
															'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
															'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4)
														));
													}
												}
											}
											if(count($notas) > 0){
												array_push($arraynotas, array(
													'grado' => array(
														'nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
														'nivel' => $grado->grado->nivel,
														'es_semestral' => $grado->grado->es_semestral,
														'semestre' => $semestre,
														'cantidad_ingreso_notas' => $grado->grado->cantidad_ingreso_notas
													),
													'carnet' => $ficha->solo_estudiante->carnet,
													'foto' => $ficha->solo_estudiante->path_profile,
													'nombre' => $ficha->solo_estudiante->nombre_completo,
													'notas' => $notas
												));
											}
										}
								}
							}
						}
					}
			  }

		return $arraynotas;
	}

	public function FiltrarSoloXGrado($idgrado){
		$arraynotas = array();
		$semestre = 1;
		$grado = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->find($idgrado);
			  if($grado){
					if($grado->estado == 1){
						/*$arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
							'nivel' => $grado->grado->nivel,
							'es_semestral' => $grado->grado->es_semestral,
							'estudiantes' => array());*/
						if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
							foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
									if($ficha->estado == 1){
										$notas = array();
										if(!empty($ficha->notas) && count($ficha->notas) > 0){
											
											foreach ($ficha->notas as  $nota){
												
												if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte && $nota->docentecurso->curso->afecta_promedio == 1){
													$semestre = $nota->docentecurso->periodo;
													array_push($notas,array(
														'curso' => $nota->docentecurso->curso->nombre,
														'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),									
														'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
														'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
														'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
														'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4),
														'recuperacion' => (is_null($nota->nota_recuperacion) ? 0  : $nota->nota_recuperacion)
													));
												}
											}
										}
										if(count($notas) > 0){
											array_push($arraynotas, array(
												'grado' => array(
													'nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
													'nivel' => $grado->grado->nivel,
													'es_semestral' => $grado->grado->es_semestral,
													'semestre' => $semestre,
													'cantidad_ingreso_notas' => $grado->grado->cantidad_ingreso_notas
												),
												'carnet' => $ficha->solo_estudiante->carnet,
												'foto' => $ficha->solo_estudiante->path_profile,
												'nombre' => $ficha->solo_estudiante->nombre_completo,
												'notas' => $notas,
												'redondear_notas' => Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? 1 : 0
											));
										}
									}
							}
						}
					}
			  }
			  $this->array_sort_by($arraynotas, 'nombre');
		return $arraynotas;	
	}

	public function FiltrarSoloXNivel($nivel){
		$arraynotas = array();
		$semestre = 1;
		$consulta = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
					   	if($grado->grado->nivel == $nivel){	 
							 if($grado->estado == 1){
								/*$arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
									'nivel' => $grado->grado->nivel,
									'es_semestral' => $grado->grado->es_semestral,
									'estudiantes' => array());*/
								if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
									foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
												if($ficha->estado == 1){
													$notas = array();
													if(!empty($ficha->notas) && count($ficha->notas) > 0){
														
														foreach ($ficha->notas as  $nota){
															
															if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte){
																$semestre = $nota->docentecurso->periodo;
																array_push($notas,array(
																	'curso' => $nota->docentecurso->curso->nombre,
																	'docente' => !(empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_nam : 'S/A'),									
																	'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
																	'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
																	'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
																	'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4)
																));
															}
														}
													}
													if(count($notas) > 0){
														array_push($arraynotas,array(
															'grado' => array(
																'nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
																'nivel' => $grado->grado->nivel,
																'es_semestral' => $grado->grado->es_semestral,
																'semestre' => $semestre,
																'cantidad_ingreso_notas' => $grado->grado->cantidad_ingreso_notas
															),
															'carnet' => $ficha->solo_estudiante->carnet,
															'foto' => $ficha->solo_estudiante->path_profile,
															'nombre' => $ficha->solo_estudiante->nombre_completo,
															'notas' => $notas
														));
													}
												}
									}
								}
								/*if(count($arraygrados['estudiantes']) > 0){
									array_push($arraynotas,$arraygrados);
								}*/
							}
						}
					}
			  }

		return $arraynotas;
	}

	public function FiltrarSoloXFicha($idficha){
		$arraynotas = array();
		$semestre = 1;

		$ficha = FichaInscripciones::with('ciclogrado_reporte','solo_estudiante','notas')
									->find($idficha);

							if($ficha){
								/*$arraygrados = array('nombre'=> $ficha->ciclogrado_reporte->grado->nombre ." ".$ficha->ciclogrado_reporte->seccion->letra." ".$ficha->ciclogrado_reporte->grado->descripcion_nivel." ".$ficha->ciclogrado_reporte->ciclo->ciclo,
											'nivel' => $ficha->ciclogrado_reporte->grado->nivel,
											'es_semestral' => $ficha->ciclogrado_reporte->grado->es_semestral,
											'estudiantes' => array());*/

			
										if($ficha->estado == 1){
											$notas = array();
											if(!empty($ficha->notas) && count($ficha->notas) > 0){
												
												foreach ($ficha->notas as  $nota){
													
													if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte && $nota->docentecurso->curso->afecta_promedio == 1){
														$semestre = $nota->docentecurso->periodo;
														array_push($notas,array(
															'curso' => $nota->docentecurso->curso->nombre,
															'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),									
															'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
															'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
															'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
															'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4),
															'recuperacion' => (is_null($nota->nota_recuperacion) ? 0  : $nota->nota_recuperacion)
														));
													}
												}
											}
											if(count($notas) > 0){
												array_push($arraynotas, array(
													'grado' => array(
														'nombre'=> $ficha->ciclogrado_reporte->grado->nombre ." ".$ficha->ciclogrado_reporte->seccion->letra." ".$ficha->ciclogrado_reporte->grado->descripcion_nivel." ".$ficha->ciclogrado_reporte->ciclo->ciclo,
														'nivel' => $ficha->ciclogrado_reporte->grado->nivel,
														'es_semestral' => $ficha->ciclogrado_reporte->grado->es_semestral,
														'semestre' => $semestre,
														'cantidad_ingreso_notas' => $ficha->ciclogrado_reporte->grado->cantidad_ingreso_notas
													),
													'carnet' => $ficha->solo_estudiante->carnet,
													'foto' => $ficha->solo_estudiante->path_profile,
													'nombre' => $ficha->solo_estudiante->nombre_completo,
													'notas' => $notas
												));
											}
								}
		}

		return $arraynotas;
	}

	public function FiltrarConCicloYNivel($ciclo,$nivel){
		$arraynotas = array();
		$semestre = 1;
		$consulta = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->where('ciclo_id',$ciclo)->get();
			  if(count($consulta) > 0){
					foreach ($consulta as  $grado){
					   	if($grado->grado->nivel == $nivel){	 
							 if($grado->estado == 1){

								/*$arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
									'nivel' => $grado->grado->nivel,
									'es_semestral' => $grado->grado->es_semestral,
									'estudiantes' => array());*/
								if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
									foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
										if($ficha->estado == 1){
													$notas = array();
													if(!empty($ficha->notas) && count($ficha->notas) > 0){
														foreach ($ficha->notas as  $nota){
															if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte){
																$semestre = $nota->docentecurso->periodo;
																array_push($notas,array(
																	'curso' => $nota->docentecurso->curso->nombre,
																	'docente' => !(empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),									
																	'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
																	'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
																	'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
																	'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4)
																));
															}
														}
													}
													if(count($notas) > 0){
														array_push($arraynotas, array(
															'grado' => array(
																'nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
																'nivel' => $grado->grado->nivel,
																'es_semestral' => $grado->grado->es_semestral,
																'semestre' => $semestre,
																'cantidad_ingreso_notas' => $grado->grado->cantidad_ingreso_notas
															),
															'carnet' => $ficha->solo_estudiante->carnet,
															'foto' => $ficha->solo_estudiante->path_profile,
															'nombre' => $ficha->solo_estudiante->nombre_completo,
															'notas' => $notas
														));
													}
												}
									}
								}
								/*if(count($arraygrados['estudiantes']) > 0){
									array_push($arraynotas,$arraygrados);
								}*/
							}
						}
					}
			  }

		return $arraynotas;

	}

	private function array_sort_by(&$arrIni, $col, $order = SORT_ASC)
    {
        $arrAux = array();
        foreach ($arrIni as $key => $row) {
            $arrAux[$key] = is_object($row) ? $arrAux[$key] = $row->$col : $row[$col];
            $arrAux[$key] = strtolower($arrAux[$key]);
        }
        array_multisort($arrAux, $order, $arrIni);
    }

	
}
