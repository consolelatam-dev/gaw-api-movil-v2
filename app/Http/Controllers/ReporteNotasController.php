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
		return "excel";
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
						if(!empty($grado->reportenotasconsolidadosfichaestudiantes) && count($grado->reportenotasconsolidadosfichaestudiantes) > 0){
							foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
									if($ficha->estado == 1){
										$notas = array();
										$notasEspeciales = array();
										if(!empty($ficha->notas) && count($ficha->notas) > 0){

											foreach ($ficha->notas as  $nota){

												if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte){
													$semestre = $nota->docentecurso->periodo;
													$dataNota = array(
														'curso' => $nota->docentecurso->curso->nombre,
														'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
														'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
														'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
														'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
														'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4),
														'recuperacion' => (is_null($nota->nota_recuperacion) ? 0  : $nota->nota_recuperacion)
													);
													if($nota->docentecurso->curso->afecta_promedio == 1){
														array_push($notas, $dataNota);
													} else {
														$nombreCurso = mb_strtolower($nota->docentecurso->curso->nombre);
														if(str_contains($nombreCurso, 'seminario') || str_contains($nombreCurso, 'práctica supervisada') || str_contains($nombreCurso, 'practica supervisada')){
															array_push($notasEspeciales, $dataNota);
														}
													}
												}
											}
										}
										if(count($notas) > 0 || count($notasEspeciales) > 0){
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
												'notas_especiales' => $notasEspeciales,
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
										if($ficha->estado == 1){
											$notas = array();
											$notasEspeciales = array();
											if(!empty($ficha->notas) && count($ficha->notas) > 0){

												foreach ($ficha->notas as  $nota){

													if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte){
														$semestre = $nota->docentecurso->periodo;
														$dataNota = array(
															'curso' => $nota->docentecurso->curso->nombre,
															'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
															'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
															'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
															'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
															'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4),
															'recuperacion' => (is_null($nota->nota_recuperacion) ? 0  : $nota->nota_recuperacion)
														);
														if($nota->docentecurso->curso->afecta_promedio == 1){
															array_push($notas, $dataNota);
														} else {
															$nombreCurso = mb_strtolower($nota->docentecurso->curso->nombre);
															if(str_contains($nombreCurso, 'seminario') || str_contains($nombreCurso, 'práctica supervisada') || str_contains($nombreCurso, 'practica supervisada')){
																array_push($notasEspeciales, $dataNota);
															}
														}
													}
												}
											}
											if(count($notas) > 0 || count($notasEspeciales) > 0){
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
													'notas' => $notas,
													'notas_especiales' => $notasEspeciales,
													'redondear_notas' => Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? 1 : 0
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

	// MODIFICACION DE METODOS UTILIZADOS PARA GENERAR BOLETAS DE CALIFICACIONES
	public function consultaNotasAlumnosYBimestresWeb(Request $request) {
		try {
			$payload = json_decode($request->input("parametros"), true);
			$cursosOrdenadosHashId = $payload["cursosOrdenados"];
			$datosPaginacion = [
				"ciclo" => $payload["ciclo"],
				"nivel" => $payload["nivel"],
				"grado" => $payload["grado"],
				"ficha" => $payload["ficha"],
				"semestre" => $payload["semestre"],
				"page" => $payload["page"],
				"url" => $request->url(),
			];

			$resultadoFiltrosNotasAlumnoYBimestresWeb = $this->filtrosNotasAlumnoYBimestresWeb($payload);
			$notasAlumnoYBimestreOrdenadas = $this->ordenarReporteNotasAlumnosYBimestresPorCurso($cursosOrdenadosHashId, $resultadoFiltrosNotasAlumnoYBimestresWeb);
			$arrayNotas = $this->paginarColeccionesWeb($datosPaginacion, $notasAlumnoYBimestreOrdenadas);

			if(count($arrayNotas) > 0){
				$this->message = "registros consultados correctamente";
				$this->result = true;
				$this->statusCode = 200;
				$this->records = $arrayNotas;
			} else {
				$this->message = "No se encontro ningun registro";
				$this->result = false;
				$this->statusCode = 200;
			}
		} catch (\Exception $e) {
			$this->message = env('APP_DEBUG') ? $e->getMessage() : ' Ocurrio un error! ';
            $this->result = false;
            $this->statusCode = 200;
		} finally {
			$response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
		}
	}

	public function paginarColeccionesWeb($datosPaginacion, $coleccion) {
		$parametros = [
			"ciclo" => $datosPaginacion["ciclo"],
			"nivel" => $datosPaginacion["nivel"],
			"grado" => $datosPaginacion["grado"],
			"ficha" => $datosPaginacion["ficha"],
			"semestre" => $datosPaginacion["semestre"],
			"page" => $datosPaginacion["page"],
		];

		$page =  (!empty($parametros["page"]) ? $parametros["page"] : 1);
		$perPage = 20;
		$offset = ($page * $perPage) - $perPage;

		return new LengthAwarePaginator(
			array_slice($coleccion, $offset, $perPage, true), 
			count($coleccion),
			$perPage,
			$page,
			["path" => $datosPaginacion['url'], "query" => $parametros], 
		);
	}

	public function filtrosNotasAlumnoYBimestresWeb($parametros) {
		$this->semestrereporte = $parametros["semestre"];

		$grado = Hashids::decode($parametros["grado"])[0];
		$fichaEstudiante = ($parametros["ficha"] === 0 || empty($parametros["ficha"])) ? 0 : Hashids::decode($parametros["ficha"])[0];
		
		if($fichaEstudiante != 0){
		   return $this->FiltrarSoloXFicha($fichaEstudiante);
		} else {
		   return $this->FiltrarSoloXGrado($grado);
		}
	}

	private function ordenarReporteNotasAlumnosYBimestresPorCurso($cursosOrdenadosHashId, $datosEstudiantes) {
		$notasAlumnoYBimestreOrdenadas = [];

		foreach ($datosEstudiantes as $datoEstudiante) {
			$estudiante = [
				"grado" => $datoEstudiante["grado"],
				"carnet" => $datoEstudiante["carnet"],
				"foto" => $datoEstudiante["foto"],
				"nombre" => $datoEstudiante["nombre"],
				"notas" => [],
				"notas_especiales" => isset($datoEstudiante["notas_especiales"]) ? $datoEstudiante["notas_especiales"] : [],
				"redondear_notas" => $datoEstudiante["redondear_notas"],
			];

			foreach ($cursosOrdenadosHashId as $cursoOrdenadoHashId) {
				foreach ($datoEstudiante["notas"] as $nota) {
					if(strtoupper($nota["curso"]) == strtoupper($cursoOrdenadoHashId["nombre"])) {
						array_push($estudiante["notas"], $nota);
						break;
					}
				}
			}

			array_push($notasAlumnoYBimestreOrdenadas, $estudiante);
		}

		return $notasAlumnoYBimestreOrdenadas;
	}

	public function ReportePDFNotasAlumnosYBimestresWeb(Request $request) {
		/*ini_set('memory_limit', '256M');
		ini_set("max_execution_time", 70);*/
		$parametros = json_decode($request->input("parametros"), true);
		$cursosOrdenadosHashId = $parametros["cursosOrdenados"];
		$datosPaginacion = [
			"ciclo" => $parametros["ciclo"],
			"nivel" => $parametros["nivel"],
			"grado" => $parametros["grado"],
			"ficha" => $parametros["ficha"],
			"semestre" => $parametros["semestre"],
			"page" => $parametros["page"],
			"url" => $request->url(),
		];

		$resultadoFiltrosNotasAlumnoYBimestresWeb = $this->filtrosNotasAlumnoYBimestresWeb($parametros);
		$notasAlumnoYBimestreOrdenadas = $this->ordenarReporteNotasAlumnosYBimestresPorCurso($cursosOrdenadosHashId, $resultadoFiltrosNotasAlumnoYBimestresWeb);
		$arraynotasalumnos = $this->paginarColeccionesWeb($datosPaginacion, $notasAlumnoYBimestreOrdenadas)->toArray();
		$arraynew = $arraynotasalumnos['data'];
		$view =  \View::make('layouts.reportes.notas.pdfreportenotasalumnosybimestres', compact('arraynew'))->render();
		$pdf = \App::make('dompdf.wrapper');
		$pdf->loadHTML($view);
		$pdf->setPaper('legal', 'portrait');
		return $pdf->stream('reportenotas');
  }
}
