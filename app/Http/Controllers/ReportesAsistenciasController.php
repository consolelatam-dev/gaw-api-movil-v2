<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FichaInscripciones;
use App\CicloGrados;
use App\Asistencias;
use Excel;
use PDF;
use Hashids;
use Carbon\Carbon;

class ReportesAsistenciasController extends Controller
{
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
	      $asistencias  = $this->ConsultaReportes($request);
	      $tipo_consulta = $request->tipo_consulta;
	      $view =  \View::make('layouts.reportes.asistencias.pdfreporte', compact('asistencias','tipo_consulta'))->render();
	      $pdf = \App::make('dompdf.wrapper');
	      $pdf->loadHTML($view);
	      return $pdf->stream('Reporte'.date('d-m-Y'));
    }




	public function reportesDataTable(Request $request)
   	{
   		try
   		{
   			$registros = $this->ConsultaReportes($request);

   			if(count($registros)>0)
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
	    $fecha_inicio = empty($request->fecha_inicio) ? 0 : Carbon::createFromFormat('d-m-Y H:i', $request->fecha_inicio)->format('Y-m-d H:i').":00";
	    $fecha_fin = empty($request->fecha_fin) ? 0 : Carbon::createFromFormat('d-m-Y H:i', $request->fecha_fin)->format('Y-m-d H:i').":59";
	    $ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
	    $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
	    $ficha = ($request->ficha === 0  || empty($request->ficha)) ? 0 : Hashids::decode($request->ficha)[0]; 
		$empleado = ($request->empleado === 0  || empty($request->empleado)) ? 0 : Hashids::decode($request->empleado)[0];
		$tipo_usuario = ($request->tipo_usuario === 0  || empty($request->tipo_usuario)) ? 0 : $request->tipo_usuario; 
		$estado = $request->estado ;
		$query = "";
        if($request->tipo_consulta == 1){
			if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo == 0 && $grado == 0 && $ficha == 0){ //fechas
			   $query = 'asis.fechahora BETWEEN "'.$fecha_inicio.'" AND "'.$fecha_fin.'" AND asis.estado = '.$estado;
			}
			else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $ficha == 0){ //ciclos
			   $query = 'cicl.id = '.$ciclo.' AND asis.estado = '.$estado;
			}
			else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $ficha == 0){ //grados
			   $query = 'cg.id = '.$grado.' AND asis.estado = '.$estado;   
			}
			else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $ficha != 0){ //ficha estudiante
				 $query = 'fi.id = '.$ficha.' AND asis.estado = '.$estado;
			}
			else if(($fecha_inicio != 0 && $fecha_fin != 0) &&  $ciclo != 0 && $grado != 0 && $ficha == 0){ //fecha y grados
			   $query = 'asis.fechahora BETWEEN "'.$fecha_inicio.'" AND "'.$fecha_fin.'" AND cg.id = '.$grado.' AND asis.estado = '.$estado;
			}
			else if(($fecha_inicio != 0 && $fecha_fin != 0) &&  $ciclo != 0 && $grado != 0 && $ficha != 0){ //fecha y ficha
			   $query = 'asis.fechahora BETWEEN "'.$fecha_inicio.'" AND "'.$fecha_fin.'" AND fi.id = '.$ficha.' AND asis.estado = '.$estado;
			}
		 	return $this->filtrarEstudiantes($query);
		} else {
		 	if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $tipo_usuario == 0 && $empleado == 0){
			   $query = 'asis.fechahora BETWEEN "'.$fecha_inicio.'" AND "'.$fecha_fin.'" AND asis.estado = '.$estado;
		 	} else if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $tipo_usuario != 0 && $empleado == 0){
			   $query = 'asis.fechahora BETWEEN "'.$fecha_inicio.'" AND "'.$fecha_fin.'" AND us.role = '.$tipo_usuario.' AND asis.estado = '.$estado;
		 	} else if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $tipo_usuario != 0 && $empleado != 0) {
		 		$query = 'asis.fechahora BETWEEN "'.$fecha_inicio.'" AND "'.$fecha_fin.'" AND us.id = '.$empleado.' AND asis.estado ='.$estado;
		 	}
		 	return $this->filtrarAdmin($query);
		}
		//return $query;
	 }
	 
	 private function filtrarEstudiantes($query) { 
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
		})->select(\DB::raw('DATE_FORMAT(asis.fechahora, "%d/%m/%Y %H:%m:%s") as fecha,
							 asis.estado as estado,
							 us.carnet as carnet,
							 CONCAT(gr.nombre," ",CASE WHEN gr.nivel = 1 THEN "Preprimaria" WHEN gr.nivel = 2 THEN "Primaria" WHEN gr.nivel = 3 THEN "Basico matutino" WHEN gr.nivel = 4 THEN "Basico vespertino" WHEN gr.nivel = 5 THEN "Diversificado Matutino" WHEN gr.nivel = 6 THEN "Diversificado Vespertino" WHEN gr.nivel = 7 THEN "Basico normal fin de semana" WHEN gr.nivel = 8 THEN "Diversificado normal fin de semana" WHEN gr.nivel = 9  THEN "basico por madurez fin de semana"  WHEN gr.nivel= 10 THEN "Diversificado por madurez fin de semana" END ," ",sec.letra," ",cicl.ciclo) as grado,
							 CONCAT(us.last_name,", ",us.first_name) as estudiante'
		))->whereRaw($query)
		  ->orderBy('asis.fechahora','ASC')
		  ->get();

		return $consulta;
	 }
	 private function filtrarAdmin($query) { 
	 	$consulta = \DB::table('asistencias as asis')
	 	->join('users as us',function($us) {
			$us->on('us.id','=','asis.user_id');
		})->select(\DB::raw('DATE_FORMAT(asis.fechahora, "%d/%m/%Y %H:%m:%s") as fecha,
			asis.estado as estado, 
			us.carnet as carnet,
			CONCAT(us.last_name,", ",us.first_name) as usuario'
		))->whereRaw($query)
		  ->orderBy('asis.fechahora','DESC')
		  ->get();

		return $consulta;
	 }




}
