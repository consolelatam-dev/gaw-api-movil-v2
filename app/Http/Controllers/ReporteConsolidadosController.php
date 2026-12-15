<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notas;
use App\DocenteCursos;
use App\CicloGrados;
use App\FichaInscripciones;
use App\Ciclos;
use Excel;
use Hashids;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;

class ReporteConsolidadosController extends Controller
{
    protected $message = "";
	protected $result = false;
	protected $statusCode = 200;
	protected $records = array();
	private $semestrereporte = 1;
	public function reporteexcelconsolidados(Request $request){
		$nombrereporte = $this->NombreArchivoConsolidado($request); 
		$arrayconsolidados = $this->consultaconsolidados($request);
		$columnamasgrande = $this->verificarGradoConMasCursos($arrayconsolidados);
		 Excel::create("Reporte Consolidado".$nombrereporte, function($excel) use ($arrayconsolidados,$columnamasgrande,$nombrereporte) {
     
                $excel->sheet('Consolidado', function($sheet) use ($arrayconsolidados,$columnamasgrande,$nombrereporte)  {
                    $sheet->loadView('layouts.reportes.notas.excelreporteconsolidado', array('consolidados' => $arrayconsolidados,'columnamayor' => $columnamasgrande,'nombrereporte' => $nombrereporte));
                });
            })->export('xls');

	}

	public function reportepdfconsolidados(Request $request){
		  ini_set('memory_limit', '256M');
		  ini_set("max_execution_time", 70);
		  $nombrereporte = $this->NombreArchivoConsolidado($request); 
		  $arrayconsolidados  = $this->consultaconsolidados($request);
		  $columnamasgrande = $this->verificarGradoConMasCursos($arrayconsolidados);
	      $view =  \View::make('layouts.reportes.notas.pdfreporteconsolidado', compact('arrayconsolidados','columnamasgrande','nombrereporte'))->render();
	      $pdf = \App::make('dompdf.wrapper');
	      $pdf->loadHTML($view)->setPaper('a4','landscape');
	      return $pdf->stream($nombrereporte);
	}
	

	public function ConsolidadosNotas(Request $request){
		try {
			$arrayconsolidados = $this->paginaDeSecciones($request, $this->filtrosConsolidado($request->all()));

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

	private function paginaDeSecciones($request, $filtros){
		$porPagina = 5;
		$pagina = (!empty($request['page']) ? $request['page'] : 1);
		$consulta = $this->seccionesConNotas($filtros);
		$total = $consulta->count();
		$secciones = $this->armarSecciones($consulta->forPage($pagina, $porPagina)->pluck('id'), $filtros['notas']);
		$desde = ($pagina - 1) * $porPagina;
		$secciones = count($secciones) > 0 ? array_combine(range($desde, $desde + count($secciones) - 1), $secciones) : [];

		return new LengthAwarePaginator($secciones, $total, $porPagina, $pagina,
			['path' => $request->url(), 'query' => $request->query()]);
	}

	public function consultaconsolidados(Request $request){
		$filtros = $this->filtrosConsolidado($request->all());
		return $this->armarSecciones($this->seccionesConNotas($filtros)->pluck('id'), $filtros['notas']);
	}

	private function filtrosConsolidado($parametros){
		$valor = function ($clave) use ($parametros) {
			return isset($parametros[$clave]) ? $parametros[$clave] : null;
		};
		$this->semestrereporte = $valor('semestre');
		$notas = $valor('notas');

		return [
			'ciclo' => ($valor('ciclo') === 0 || empty($valor('ciclo'))) ? 0 : Hashids::decode($valor('ciclo'))[0],
			'grado' => ($valor('grado') === 0 || empty($valor('grado'))) ? 0 : Hashids::decode($valor('grado'))[0],
			'nivel' => ($valor('nivel') === 0 || empty($valor('nivel'))) ? 0 : $valor('nivel'),
			'notas' => (count($notas) == 0 || empty($notas)) ? ["nota1"] : $notas,
		];
	}

	private function seccionesConNotas($filtros){
		$consulta = CicloGrados::where('estado', 1)
			->whereHas('reportenotasconsolidadosfichaestudiantes', function ($ficha) {
				$ficha->where('estado', 1)->whereHas('notas', function ($nota) {
					$nota->whereHas('docentecurso', function ($curso) {
						$curso->where('estado', 1)->where('periodo', $this->semestrereporte);
					});
				});
			})
			->orderBy('id');

		if($filtros['grado'] != 0){
			return $filtros['ciclo'] != 0 ? $consulta->where('id', $filtros['grado']) : $consulta->whereRaw('1 = 0');
		}
		if($filtros['ciclo'] != 0){
			$consulta->where('ciclo_id', $filtros['ciclo']);
		}
		if($filtros['nivel'] != 0){
			$consulta->whereHas('grado', function ($grado) use ($filtros) {
				$grado->where('nivel', $filtros['nivel']);
			});
		}
		return $consulta;
	}

	private function armarSecciones($ids, $notafront){
		$arrayconsolidados = array();
		foreach ($ids as $id) {
			$grado = CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->find($id);
			$arrayestudiantes = $this->estudiantesDeSeccion($grado, $notafront);
			if(count($arrayestudiantes) > 0){
				array_push($arrayconsolidados, array(
					'nombre' => $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
					'cursos' => $this->cursosDeSeccion($grado),
					'estudiantes' => collect($arrayestudiantes)->sortBy('nombre')->values()->all()
				));
			}
		}
		return $arrayconsolidados;
	}

	private function cursosDeSeccion($grado){
		$arraycursos = array();
		foreach ($grado->reportenotasdocentecursos as $curso){
			if($curso->estado == 1 && $curso->periodo == $this->semestrereporte){
				array_push($arraycursos, array('id' => $curso->id,
					'curso' => $curso->curso->nombre,
					'docente' => (!empty($curso->docente) ? $curso->docente->first_name." ".$curso->docente->last_name : 'S/A')));
			}
		}
		return $arraycursos;
	}

	private function estudiantesDeSeccion($grado, $notafront){
		$arrayestudiantes = array();
		foreach ($grado->reportenotasconsolidadosfichaestudiantes as $ficha){
			if($ficha->estado == 1){
				$notas = $this->notasDeFicha($ficha, $notafront);
				if(count($notas) > 0){
					array_push($arrayestudiantes, array('nombre' => $ficha->solo_estudiante->nombre_completo, 'notas' => $notas));
				}
			}
		}
		return $arrayestudiantes;
	}

	private function notasDeFicha($ficha, $notafront){
		$notas = array();
		foreach ($ficha->notas as $nota){
			$sumatorianotas = 0;
			foreach ($notafront as $value) {
				$sumatorianotas += $this->ValidarPasoDeNota($nota, $value);
			}
			if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $this->semestrereporte){
				array_push($notas, array(
					'curso' => $nota->docentecurso->curso->nombre,
					'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),
					'nota' => $sumatorianotas / count($notafront)
				));
			}
		}
		return $notas;
	}

	public function NombreArchivoConsolidado($request){
		$nombre = '';
		$nombregradoociclo = '';
		$ciclo =  ($request['ciclo'] === 0 || empty($request['ciclo'])) ? null : Ciclos::find(Hashids::decode($request['ciclo'])[0]);       
     	$notas = (count($request['notas']) == 0 || empty($request['notas'])) ? ["nota1"] : $request['notas'];

     	$grado = ($request->grado === 0 || empty($request->grado)) ? null :  CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->find(Hashids::decode($request->grado)[0]);
     	if(!empty($grado)){
     		$nombregradoociclo = $grado->gradocompleto;
     	}else if(!empty($ciclo)){
     		$nombregradoociclo = $ciclo->ciclo;
     	}

     	if(count($notas) >= 4){
     		$nombre = "Promedio final";
     	}else{
     		$nombre.= "Promedio de ";
     		$total = 0;
     		foreach ($notas as $key => $value) {
     				$total++;
					switch ($value) {
						case 'nota1':
							$nombre.= " I Bimestre "; 
						break;
						case 'nota2':

							$nombre.= " II Bimestre ";
						break;
						case 'nota3':

							$nombre.= " III Bimestre ";
						break;
						case 'nota4':

							$nombre.= " IV Bimestre ";
						break;
					}
				if(count($notas) > $total){
					$nombre.= ",";
				}
			}
     	}

     	return $nombre." ".$nombregradoociclo;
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


	public function consolidadosNotasWeb(Request $request) {
		try {
			$parametros = json_decode($request->input("parametros"), true);
			$datosPaginacion = [
				"ciclo" => $parametros["ciclo"],
				"grado" => $parametros["grado"],
				"nivel" => $parametros["nivel"],
				"semestre" => $parametros["semestre"],
				"page" => $parametros["page"],
				"notas" => $parametros["notas"],
				"url" => $request->url(),
			];

			$informacionConsolidados = $this->consultaConsolidadosWeb($parametros);
			$cursosAsignadosGradoOrdenados = [];
			$resultadoReporteConsolidadoNotasOrdenadoPorCurso = $this->ordenarReporteConsolidadoNotasPorCurso($parametros["cursosOrdenados"], $informacionConsolidados);
			array_push($cursosAsignadosGradoOrdenados, $resultadoReporteConsolidadoNotasOrdenadoPorCurso);
			$arrayConsolidados = [];
			$arrayConsolidados = $this->paginarColeccionesWeb($$datosPaginacion, $cursosAsignadosGradoOrdenados);

			if(count($arrayConsolidados) > 0) {
				$this->message = "registros consultados correctamente";
				$this->result = true;
				$this->statusCode = 200;
				$this->records = $arrayConsolidados;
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
			"grado" => $datosPaginacion["grado"],
			"nivel" => $datosPaginacion["nivel"],
			"semestre" => $datosPaginacion["semestre"],
			"page" => $datosPaginacion["page"],
			"notas" => $datosPaginacion["notas"],
		];

		$page = (!empty($parametros["page"]) ? $parametros["page"] : 1);
		$perPage = 5;
		$offset = ($page * $perPage) - $perPage;

		return new LengthAwarePaginator(
			array_slice($coleccion, $offset, $perPage, true),
			count($coleccion),
			$perPage,
			$page,
			['path' => $datosPaginacion["url"], 'query' => $parametros],
		);
	}

	public function consultaConsolidadosWeb($parametros) {
		$filtros = $this->filtrosConsolidado($parametros);
		return $this->armarSecciones($this->seccionesConNotas($filtros)->pluck('id'), $filtros['notas']);
	}

	private function ordenarReporteConsolidadoNotasPorCurso($cursosOrdenadosHashId, $datosDesordenados) {
		$cursosOrdenados = [];
		foreach ($cursosOrdenadosHashId as $cursoOrdenadoHashId) {
			$cursoOrdenado = [
				"id" => Hashids::decode($cursoOrdenadoHashId["id"])[0],
				"nombre" => $cursoOrdenadoHashId["nombre"],
				"estado" => $cursoOrdenadoHashId["estado"],
				"periodo" => $cursoOrdenadoHashId["periodo"],
			];
			array_push($cursosOrdenados, $cursoOrdenado);
		}

		$grado = $datosDesordenados[0]["nombre"];
		$cursosDesordenados = $datosDesordenados[0]["cursos"];
		$estudiantesDesordenados = $datosDesordenados[0]["estudiantes"];

		$cursosAsignadosGradoOrdenados = [
			"nombre" => $grado,
			"cursos" => [],
			"estudiantes" => [],
		];

		foreach ($cursosOrdenados as $cursoOrdenado) {
			foreach ($cursosDesordenados as $cursoDesordenado) {
				if($cursoOrdenado["id"] == $cursoDesordenado["id"]) {
					array_push($cursosAsignadosGradoOrdenados["cursos"], $cursoDesordenado);
					break;
				}
			}
		}

		foreach ($estudiantesDesordenados as $estudianteDesordenado) {
			$estudiante = [
				"nombre" => $estudianteDesordenado["nombre"],
				"notas" => [],
			];

			foreach ($cursosOrdenados as $cursoOrdenado) {
				foreach ($estudianteDesordenado["notas"] as $nota) {
					if(strtoupper($nota["curso"]) == strtoupper($cursoOrdenado["nombre"])) {
						array_push($estudiante["notas"], $nota);
						break;
					}
				}
			}
		
			array_push($cursosAsignadosGradoOrdenados["estudiantes"], $estudiante);
		}

		return $cursosAsignadosGradoOrdenados;
	}

	public function reporteExcelConsolidadosWeb(Request $request) {
		$parametros = json_decode($request->input("parametros"), true);
		$nombreReporte = $this->nombreArchivoConsolidadoWeb($parametros);
		$informacionConsolidados = $this->consultaConsolidadosWeb($parametros);
		$cursosAsignadosGradoOrdenados = [];
		$resultadoReporteConsolidadoNotasOrdenadoPorCurso = $this->ordenarReporteConsolidadoNotasPorCurso($parametros["cursosOrdenados"], $informacionConsolidados);
		array_push($cursosAsignadosGradoOrdenados, $resultadoReporteConsolidadoNotasOrdenadoPorCurso);
		$arrayConsolidados = $cursosAsignadosGradoOrdenados;
		$columnaMasGrande = $this->verificarGradoConMasCursos($arrayConsolidados);

		Excel::create("Reporte Consolidado" . $nombreReporte, function($excel) use ($arrayConsolidados, $columnaMasGrande, $nombreReporte) {
			$excel->sheet("Consolidado", function($sheet) use ($arrayConsolidados, $columnaMasGrande, $nombreReporte) {
				$sheet->loadView("layouts.reportes.notas.excelreporteconsolidado", [
					'consolidados' => $arrayConsolidados,
					'columnamayor' => $columnaMasGrande,
					'nombrereporte' => $nombreReporte,
				]);
			});
		})->export("xls");
	}

	public function reportePDFConsolidadosWeb(Request $request) {
		$parametros = json_decode($request->input("parametros"), true);

		ini_set('memory_limit', '256M');
		ini_set("max_execution_time", 70);
		$nombrereporte = $this->nombreArchivoConsolidadoWeb($parametros);
		$informacionConsolidados = $this->consultaConsolidadosWeb($parametros);
		$cursosAsignadosGradoOrdenados = [];
		$resultadoReporteConsolidadoNotasOrdenadoPorCurso = $this->ordenarReporteConsolidadoNotasPorCurso($parametros["cursosOrdenados"], $informacionConsolidados);
		array_push($cursosAsignadosGradoOrdenados, $resultadoReporteConsolidadoNotasOrdenadoPorCurso);
		$arrayconsolidados = $cursosAsignadosGradoOrdenados;
		$columnamasgrande = $this->verificarGradoConMasCursos($arrayconsolidados);
		$view =  \View::make('layouts.reportes.notas.pdfreporteconsolidado', compact('arrayconsolidados','columnamasgrande','nombrereporte'))->render();
		$pdf = \App::make('dompdf.wrapper');
		$pdf->loadHTML($view)->setPaper('a4','landscape');
		return $pdf->stream($nombrereporte);
	}

	public function nombreArchivoConsolidadoWeb($parametros){
		$nombre = '';
		$nombregradoociclo = '';
		$ciclo =  ($parametros['ciclo'] === 0 || empty($parametros['ciclo'])) ? null : Ciclos::find(Hashids::decode($parametros['ciclo'])[0]);       
     	$notas = (count($parametros['notas']) == 0 || empty($parametros['notas'])) ? ["nota1"] : $parametros['notas'];

     	$grado = ($parametros["grado"] === 0 || empty($parametros["grado"])) ? null :  CicloGrados::with('ciclo','grado','seccion','reportenotasdocentecursos','reportenotasconsolidadosfichaestudiantes')->find(Hashids::decode($parametros["grado"])[0]);
     	if(!empty($grado)){
     		$nombregradoociclo = $grado->gradocompleto;
     	}else if(!empty($ciclo)){
     		$nombregradoociclo = $ciclo->ciclo;
     	}

     	if(count($notas) >= 4){
     		$nombre = "Promedio final";
     	}else{
     		$nombre.= "Promedio de ";
     		$total = 0;
     		foreach ($notas as $nota) {
     				$total++;
					switch ($nota) {
						case 'nota1':
							$nombre.= " I Bimestre "; 
						break;
						case 'nota2':

							$nombre.= " II Bimestre ";
						break;
						case 'nota3':

							$nombre.= " III Bimestre ";
						break;
						case 'nota4':

							$nombre.= " IV Bimestre ";
						break;
					}
				if(count($notas) > $total){
					$nombre.= ",";
				}
			}
     	}

     	return $nombre." ".$nombregradoociclo;
	}
}
