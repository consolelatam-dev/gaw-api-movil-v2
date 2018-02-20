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
           Excel::create('reporteasistencia'.date('d-m-Y') , function($excel) use ($registros) {
     
                $excel->sheet('reporteasistencia'.date('d-m-Y') , function($sheet) use ($registros)  {
                    $sheet->loadView('layouts.reportes.asistencias.excelreporte', array('asistencias' => $registros));
                });
            })->export('xls');
    }

     public function reportepdfasistencias(Request $request){
	      $asistencias  = $this->ConsultaReportes($request);
	      $view =  \View::make('layouts.reportes.asistencias.pdfreporte', compact('asistencias'))->render();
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
          $fecha_inicio = empty($request->fecha_inicio) ? 0 : Carbon::createFromFormat('d-m-Y', $request->fecha_inicio)->format('Y-m-d')." 00:00:00";
          $fecha_fin = empty($request->fecha_fin) ? 0 : Carbon::createFromFormat('d-m-Y', $request->fecha_fin)->format('Y-m-d')." 23:59:59";
      
          $ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
          $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
          $ficha = ($request->ficha === 0  || empty($request->ficha)) ? 0 : Hashids::decode($request->ficha)[0];
          

          /*$ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 :$request->ciclo;       
          $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : $request->grado;
          $ficha = ($request->ficha === 0  || empty($request->ficha)) ? 0 : $request->ficha;*/
          
          $registros = array();
          
          if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $ficha == 0){ //todos
            $registros =  $this->FiltrarTodosLasAsistencias();
          }

         if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo == 0 && $grado == 0 && $ficha == 0){ //fechas
           	 $registros =  $this->FiltrarSoloXfechainicioYfechafinAsistencias($fecha_inicio,$fecha_fin);
         }

         if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $ficha == 0){ //ciclos
           	 $registros =  $this->FiltrarSoloXCicloAsistencias($ciclo);
         }


         if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $ficha == 0){ //grados
           	 $registros =  $this->FiltrarSoloXCicloGradoAsistencias($grado);
         }


         if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $ficha != 0){ //ficha estudiante
           	 $registros =  $this->FiltrarSoloXFichaEstudianteAsistencias($ficha);
         }

 		//consultas nivel 2 combinaciones entre consultas...

		
         if(($fecha_inicio != 0 && $fecha_fin != 0) &&  $ciclo != 0 && $grado != 0 && $ficha == 0){ //fecha y grados
           	 $registros =  $this->FiltrarConCicloGradoYFechas($grado,$fecha_inicio,$fecha_fin);
         }		

		 if(($fecha_inicio != 0 && $fecha_fin != 0) &&  $ciclo != 0 && $grado != 0 && $ficha != 0){ //fecha y ficha
           	 $registros =  $this->FiltrarConFichaEstudianteYFechas($ficha,$fecha_inicio,$fecha_fin);
         }		



        return $registros;
     }

	 private function FiltrarTodosLasAsistencias(){
			$asistencias = array();
			$consulta = Asistencias::with('fichareporte')->orderBy('fechahora','desc') ->get();
			if($consulta->count() > 0){
				foreach ($consulta as $asis => $asistencia){
					$estudiante = $asistencia->fichareporte->solo_estudiante;
					$grado  = $asistencia->fichareporte->ciclogrado_reporte;
					array_push($asistencias,array(
							'id' => $asistencia->id,
							'estado' => $asistencia->estado,
							'observaciones' => $asistencia->observaciones,
							'carnet' => $estudiante['carnet'],
							'estudiante' =>$estudiante['first_name'] ." ".$estudiante['last_name'],
							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $asistencia->fechahora)->toDateTimeString()
					));		
				}
			}
	     	return collect($asistencias);
	 }

	 private function FiltrarSoloXfechainicioYfechafinAsistencias($fechainicio,$fechafin){
			$asistencias = array();
			$consulta = Asistencias::with('fichareporte','usuario')
						->whereBetween('fechahora',[$fechainicio,$fechafin])
						->orderBy('fechahora','desc') ->get();
			if($consulta->count() > 0){
				foreach ($consulta as $asis => $asistencia){
					$datoUsuario = (!empty($asistencia->fichareporte) ?  $asistencia->fichareporte->solo_estudiante : $asistencia->usuario);
					//$estudiante = $asistencia->fichareporte->solo_estudiante;
					$grado  = (!empty($asistencia->fichareporte) ? $asistencia->fichareporte->ciclogrado_reporte : 'N/T' );
					array_push($asistencias,array(
							'id' => $asistencia->id,
							'estado' => $asistencia->estado,
							'observaciones' => $asistencia->observaciones,
							'carnet' => $datoUsuario['carnet'],
							'estudiante' => $datoUsuario->nombre_completo,
							'grado' =>(!empty($asistencia->fichareporte) ?  $grado->gradocompleto : 'N/T' ),
							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $asistencia->fechahora)->toDateTimeString()
					));		
				}
			}
	     	return collect($asistencias);
	 }

	 private function FiltrarSoloXCicloAsistencias($ciclo){
	 	  $asistencias = array();
         
	      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
	      							->where('ciclo_id',$ciclo)
	      							->get();

	      if($consulta->count() > 0)
	      {
	          foreach ($consulta as $key => $value) {
	              $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
	              if(!empty($value->fichas) && count($value->fichas) > 0)
	              {
		              foreach (collect($value->fichas) as $indice => $ficha){

		                    $estudiante = $ficha['estudiante'];
		                    if(!empty($ficha['asistencias']) && count($ficha['asistencias']) > 0){
								foreach (collect($ficha['asistencias']) as $as => $asistencia) {
									array_push($asistencias,array(
											'id' => $asistencia['id'],
											'estado' => $asistencia['estado'],
											'observaciones' => $asistencia['observaciones'],
											'carnet' => $ficha['carnet'],
											'estudiante' =>$estudiante['first_name'] ." ".$estudiante['last_name'],
											'grado' => $grado,
											'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $asistencia['fechahora'])->toDateTimeString()
									));
								}							
		                    }
		              }
		         }
	          }
	      }
	      return collect($asistencias);
	 }

	 private function FiltrarSoloXCicloGradoAsistencias($idgrado){
	 	 $asistencias = array();
         
	      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
	      							->find($idgrado);

	      if($consulta)
	      {
	              $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
	              if(!empty($consulta->fichas) && count($consulta->fichas) > 0)
	              {
		              foreach (collect($consulta->fichas) as $indice => $ficha){

		                    $estudiante = $ficha['estudiante'];
		                    if(!empty($ficha['asistencias']) && count($ficha['asistencias']) > 0){
								foreach (collect($ficha['asistencias']) as $as => $asistencia) {
									array_push($asistencias,array(
											'id' => $asistencia['id'],
											'estado' => $asistencia['estado'],
											'observaciones' => $asistencia['observaciones'],
											'carnet' => $ficha['carnet'],
											'estudiante' =>$estudiante['first_name'] ." ".$estudiante['last_name'],
											'grado' => $grado,
											'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $asistencia['fechahora'])->toDateTimeString()
									));
								}							
		                    }
		              }
		         }
	      }
	      return collect($asistencias);	
	 }

	 private function FiltrarSoloXFichaEstudianteAsistencias($ficha){
	 		$asistencias = array();
			$consulta = Asistencias::with('fichareporte')
									->where('ficha_inscripcion_id',$ficha)
									->orderBy('fechahora','desc') ->get();
			if($consulta->count() > 0){
				foreach ($consulta as $asis => $asistencia){
					$estudiante = $asistencia->fichareporte->solo_estudiante;
					$grado  = $asistencia->fichareporte->ciclogrado_reporte;
					array_push($asistencias,array(
							'id' => $asistencia->id,
							'estado' => $asistencia->estado,
							'observaciones' => $asistencia->observaciones,
							'carnet' => $estudiante['carnet'],
							'estudiante' =>$estudiante['first_name'] ." ".$estudiante['last_name'],
							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $asistencia->fechahora)->toDateTimeString()
					));		
				}
			}
	     	return collect($asistencias);
	 }

	 //consultas nivel 2 combinaciones entre consultas...

	private function FiltrarConCicloGradoYFechas($idgrado,$fechainicio,$fechafin){
		  $asistencias = array();
         
	      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
	      							->find($idgrado);

	      if($consulta)
	      {
	              $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
	              if(!empty($consulta->fichas) && count($consulta->fichas) > 0)
	              {
		              foreach (collect($consulta->fichas) as $indice => $ficha){
	                    $estudiante = $ficha['estudiante'];

	                    $consultaasistencia = Asistencias::with('fichareporte')
									->whereBetween('fechahora',[$fechainicio,$fechafin])
									->orderBy('fechahora','desc')
									->where('ficha_inscripcion_id',$ficha['id'])
									->get();
						if($consultaasistencia->count() > 0){
							foreach ($consultaasistencia as $asis => $asistencia){
								$estudiante = $asistencia->fichareporte->solo_estudiante;
								array_push($asistencias,array(
										'id' => $asistencia->id,
										'estado' => $asistencia->estado,
										'observaciones' => $asistencia->observaciones,
										'carnet' => $estudiante['carnet'],
										'estudiante' =>$estudiante['first_name'] ." ".$estudiante['last_name'],
										'grado' => $grado,
										'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $asistencia->fechahora)->toDateTimeString()
								));		
							}
						}
		                   
		              }
		         }
	      }
	      return collect($asistencias);	
	}

	private function FiltrarConFichaEstudianteYFechas($ficha,$fechainicio,$fechafin){
			$asistencias = array();
			$consulta = Asistencias::with('fichareporte')
						->whereBetween('fechahora',[$fechainicio,$fechafin])
						->where('ficha_inscripcion_id',$ficha)
						->orderBy('fechahora','desc') ->get();
			if($consulta->count() > 0){
				foreach ($consulta as $asis => $asistencia){
					$estudiante = $asistencia->fichareporte->solo_estudiante;
					$grado  = $asistencia->fichareporte->ciclogrado_reporte;
					array_push($asistencias,array(
							'id' => $asistencia->id,
							'estado' => $asistencia->estado,
							'observaciones' => $asistencia->observaciones,
							'carnet' => $estudiante['carnet'],
							'estudiante' =>$estudiante['first_name'] ." ".$estudiante['last_name'],
							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $asistencia->fechahora)->toDateTimeString()
					));		
				}
			}
	     	return collect($asistencias);
	}



}
