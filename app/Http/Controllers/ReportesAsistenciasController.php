<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FichaInscripciones;
use App\CicloGrados;
use App\Asistencias;
use App\Reportes\ReportePdf;
use Excel;
use Hashids;
use Carbon\Carbon;

class ReportesAsistenciasController extends Controller
{
    const FILAS_POR_TABLA = 500;

    private $messaje = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
	
	public function reporteexcelasistencias(Request $request){
       $registros = $this->ConsultaReportes($request);
       $tipo_consulta = $request->tipo_consulta;
           Excel::create('reporteasistencia'.date('d-m-Y') , function($excel) use ($registros,$tipo_consulta) {
     
                $excel->sheet('reporteasistencia'.date('d-m-Y') , function($sheet) use ($registros,$tipo_consulta)  {
                    $sheet->loadView('layouts.reportes.asistencias.excelreporte', array('asistencias' => $registros,'tipo_consulta' => $tipo_consulta));
                });
            })->export('xls');
    }

    public function reportepdfasistencias(Request $request){
        ini_set('memory_limit', '256M');
        ini_set('max_execution_time', 70);
        return (new ReportePdf('Letter'))->respuesta($this->partesDelPdf($request), 'Reporte'.date('d-m-Y'));
    }

    private function partesDelPdf($request){
        $registros = $this->ConsultaReportes($request);
        $tipo_consulta = $request->tipo_consulta;
        $cantidad = count($registros);
        $periodo = $this->periodo($request);
        yield view('layouts.reportes.asistencias.pdf.encabezado', compact('tipo_consulta', 'cantidad', 'periodo'))->render();
        $desde = 1;
        foreach (array_chunk($registros->all(), self::FILAS_POR_TABLA) as $asistencias) {
            yield view('layouts.reportes.asistencias.pdf.tabla', compact('tipo_consulta', 'asistencias', 'desde'))->render();
            $desde += count($asistencias);
        }
        yield view('layouts.reportes.asistencias.pdf.pie')->render();
    }

    private function periodo($request){
        $rango = $this->rangoDeFechas($request);
        if (is_null($rango)) {
            return 'Sin fechas';
        }
        $inicio = Carbon::parse($rango[0])->format('d/m/Y');
        $fin = Carbon::parse($rango[1])->format('d/m/Y');
        return $inicio === $fin ? $inicio : $inicio.' al '.$fin;
    }

	public function reportesDataTable(Request $request)
   	{
   		try
   		{
   			$registros = $this->ConsultaReportes($request);

   			if(is_null($this->rangoDeFechas($request)))
   			{
   				$this->message = "Debe elegir la fecha de inicio y la fecha de fin.";
   				$this->result = false;
   				$this->statusCode = 200;
   			}
   			elseif(count($registros)>0)
   			{
   				$this->records = $registros;
   				$this->message = "Registros consultados exitosamente.";
   				$this->result = true;
   				$this->statusCode = 200;
   			}
   			else
   			{
   				$this->message = "No existen registros.";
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


     private function ConsultaReportes($request){
	    $rango = $this->rangoDeFechas($request);
	    if (is_null($rango)) {
	        return collect();
	    }
	    $estado = (int) $request->estado;
        if($request->tipo_consulta == 1){
		 	return $this->filtrarEstudiantes($this->filtroEstudiantes($request, $rango, $estado));
		}
	 	return $this->filtrarAdmin($this->filtroAdmin($request, $rango, $estado));
	 }

	 private function filtroEstudiantes($request, $rango, $estado) {
	    $ficha = $this->decodificar($request->ficha);
	    $ciclo = $this->decodificar($request->ciclo);
	    $grado = $this->decodificar($request->grado);
		return function ($consulta) use ($rango, $estado, $ficha, $ciclo, $grado) {
			$consulta->whereBetween('asis.fechahora', $rango)->where('asis.estado', $estado);
			if ($ficha !== 0) {
				$consulta->where('fi.id', $ficha);
			} else {
				$consulta->where('cicl.id', $ciclo)->where('cg.id', $grado);
			}
		};
	 }

	 private function filtroAdmin($request, $rango, $estado) {
	    $empleado = $this->decodificar($request->empleado);
	    $tipo_usuario = (int) $request->tipo_usuario;
		return function ($consulta) use ($rango, $estado, $empleado, $tipo_usuario) {
			$consulta->whereBetween('asis.fechahora', $rango)->where('asis.estado', $estado);
			if ($empleado !== 0) {
				$consulta->where('us.id', $empleado);
			} elseif ($tipo_usuario !== 0) {
				$consulta->where('us.role', $tipo_usuario);
			}
		};
	 }

	 private function rangoDeFechas($request) {
	    if (empty($request->fecha_inicio) || empty($request->fecha_fin)) {
	        return null;
	    }
	    try {
	        return [
	            Carbon::createFromFormat('d/m/Y', $request->fecha_inicio)->format('Y-m-d')." 00:00",
	            Carbon::createFromFormat('d/m/Y', $request->fecha_fin)->format('Y-m-d')." 23:59",
	        ];
	    } catch (\InvalidArgumentException $e) {
	        return null;
	    }
	 }

	 private function decodificar($hash) {
		return empty($hash) ? 0 : Hashids::decode($hash)[0];
	 }

	 private function filtrarEstudiantes($filtro) { 
		$consulta = \DB::table('asistencias as asis')->join('ficha_inscripciones as fi',function($fi) {
			$fi->on('fi.id','asis.ficha_inscripcion_id');
		})->join('ciclo_grados as cg',function($cg) {
			$cg->on('cg.id','=','fi.ciclo_grado_id');
		})->join('grados as gr',function($gr) {
			$gr->on('gr.id','=','cg.grado_id');
		})->join('ciclos as cicl',function($cicl) {
			$cicl->on('cicl.id','=','cg.ciclo_id');
		})->join('secciones as sec',function($sec) {
			$sec->on('sec.id','=','cg.seccion_id');
		})->join('users as us',function($us) {
			$us->on('us.id','=','fi.estudiante_id');
		})->select(\DB::raw('DATE_FORMAT(asis.fechahora, "%d/%m/%Y %H:%i:%s") as fecha,
							 asis.estado as estado,
							 us.carnet as carnet,
							 CONCAT(gr.nombre," ",CASE WHEN gr.nivel = 1 THEN "Preprimaria" WHEN gr.nivel = 2 THEN "Primaria" WHEN gr.nivel = 3 THEN "Basico matutino" WHEN gr.nivel = 4 THEN "Basico vespertino" WHEN gr.nivel = 5 THEN "Diversificado Matutino" WHEN gr.nivel = 6 THEN "Diversificado Vespertino" WHEN gr.nivel = 7 THEN "Basico normal fin de semana" WHEN gr.nivel = 8 THEN "Diversificado normal fin de semana" WHEN gr.nivel = 9  THEN "basico por madurez fin de semana"  WHEN gr.nivel = 10 THEN "Diversificado por madurez fin de semana" WHEN gr.nivel = 11 THEN "Diversificado Jornada Doble" WHEN gr.nivel = 12 THEN "Magisterio Bilingüe Jornada Doble" END ," ",sec.letra," ",cicl.ciclo) as grado,
							 CONCAT(us.last_name,", ",us.first_name) as estudiante'
		))->where($filtro)
		  ->orderBy('asis.fechahora','ASC')
		  ->get();

		return $consulta;
	 }
	 private function filtrarAdmin($filtro) { 
	 	$consulta = \DB::table('asistencias as asis')
	 	->join('users as us',function($us) {
			$us->on('us.id','=','asis.user_id');
		})->select(\DB::raw('DATE_FORMAT(asis.fechahora, "%d/%m/%Y %H:%i:%s") as fecha,
			asis.estado as estado, 
			us.carnet as carnet,
			CONCAT(us.last_name,", ",us.first_name) as usuario'
		))->where($filtro)
		  ->orderBy('asis.fechahora','DESC')
		  ->get();

		return $consulta;
	 }




}
