<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FichaInscripciones;
use App\CicloGrados;
use Excel;
use PDF;
use Hashids;
use Carbon\Carbon;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;

class ReportesInscripcionesController extends Controller
{
    private $messaje = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;

    protected $filtroReporte = '';
    protected $ordenFiltro   = '';

	 public function reporteexcelinscripciones(Request $request){
       $registros = $this->PaginarColecciones($request,$this->ConsultaReportes($request));
           Excel::create('Reporte ' .date('d - m - Y') , function($excel) use ($registros) {
     
                $excel->sheet('Reporte ' .date('d - m - Y') , function($sheet) use ($registros)  {
                    $sheet->loadView('layouts.reportes.inscripciones.excelreporte', array('inscripciones' => $registros));
                });
            })->export('xls');
    }

     public function reportepdfinscripciones(Request $request){
      ini_set('memory_limit', '256M');
      ini_set("max_execution_time", 70);
	      $inscripciones  = $this->PaginarColecciones($request,$this->ConsultaReportes($request));
	      $view =  \View::make('layouts.reportes.inscripciones.pdfreporte', compact('inscripciones'))->render();
	      $pdf = \App::make('dompdf.wrapper');
	      $pdf->loadHTML($view);
	      return $pdf->stream('Reporte'.date('d-m-Y'));
    }


   	public function reportesDataTable(Request $request)
   	{
   		try
   		{
   			$registros = $this->PaginarColecciones($request,$this->ConsultaReportes($request));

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


    public function PaginarColecciones($request,$colleccion){
        $page =  (!empty($request['page']) ? $request['page'] : 1);
        $perPage = 120; //numero de pagina
        $offset = ($page * $perPage) - $perPage; 

        return new LengthAwarePaginator(
          array_slice($colleccion, $offset, $perPage, true), 
          count($colleccion),
          $perPage, 
          $page, 
          ['path' => $request->url(), 'query' => $request->query()] 
        );
      }

      
    private function ordenarConFiltrosConsultaReporte($arreglo){
      //
        $coll = array();
        switch ($this->filtroReporte) {
          case 1: //nombre estudiante
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('estudiante');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('estudiante');
              break;
            }
          break;
          case 2: //carnet 
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('carnet');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('carnet');
              break;
            }
          break;
          case 3: //fecha inscripcion
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('fecha');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('fecha');
              break;
            }
          break;
          case 4: //edad
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('edad_estudiante');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('edad_estudiante');
              break;
            }
          break;
        }
        return (array)$arrayDatosFiltrados = $coll->values()->all();
    }



     private function ConsultaReportes($request){
          $fecha_inicio = empty($request->fecha_inicio) ? 0 : Carbon::createFromFormat('d-m-Y', $request->fecha_inicio)->format('Y-m-d')." 00:00:00";
          $fecha_fin = empty($request->fecha_fin) ? 0 : Carbon::createFromFormat('d-m-Y', $request->fecha_fin)->format('Y-m-d')." 23:59:59";
      
          $ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
          $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
          $idestudiante = ($request->idestudiante === 0  || empty($request->idestudiante)) ? 0 : Hashids::decode($request->idestudiante)[0];
          $inscribio = ($request->inscribio === 0 || empty($request->inscribio)) ? 0 : Hashids::decode($request->inscribio)[0];
          $esbecado = ($request->es_becado ===0 || empty($request->es_becado) ? 0 : $request->es_becado);  
          $estado = ($request->estado ===0 || empty($request->estado) ? 0 : $request->estado);
          
          $this->filtroReporte = $request->filtroreporte;
          $this->ordenFiltro   = $request->ordenfiltro; 


          /*$ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 :$request->ciclo;       
          $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : $request->grado;
          $idestudiante = ($request->idestudiante === 0  || empty($request->idestudiante)) ? 0 : $request->idestudiante;
          $inscribio = ($request->inscribio === 0 || empty($request->inscribio)) ? 0 : $request->inscribio;
          $esbecado = ($request->es_becado ===0 || empty($request->es_becado) ? 0 : $request->es_becado);  
		      $estado = ($request->estado ===0 || empty($request->estado) ? 0 : $request->estado);*/  
      	      		
         $registros = array();
          
          if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado == 0){ //todos
            $registros =  $this->FiltrarTodosLasInscripciones();
          }
          else if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo == 0 && $grado == 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado == 0){ //solo fecha
            $registros = $this->FiltrarSoloXFechaInicioYFechaFinInscripciones($fecha_inicio,$fecha_fin);    
          }
 			
 		  else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado == 0){ //solo ciclo
            $registros = $this->FiltrarSoloXCicloInscripciones($ciclo);  
          }
			

          else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado == 0){ //solo grado
             $registros = $this->FiltrarSoloXCicloGradoInscripciones($grado);
          } 
		  else if (($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $idestudiante != 0 && $inscribio == 0 && $esbecado == 0 && $estado == 0){ //solo por estudiante..
             $registros = $this->FiltrarSoloXEstudianteInscripciones($idestudiante);
          }

          else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $idestudiante == 0 && $inscribio != 0 && $esbecado == 0 && $estado == 0){ //solo inscribio
            $registros = $this->FiltrarSoloXInscribioInscripciones($inscribio);  
          }

          else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado != 0 && $estado == 0){ //solo es becado
			$registros = $this->FiltrarSoloXEsbecadoInscripciones($esbecado);
          }

          else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado != 0){ //solo estado
			$registros = $this->FiltrarSoloXEstadoInscripciones($estado);
          }

		  
		  //consultas nivel 2 combinaciones entre consultas...
 
      else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $idestudiante == 0 && $inscribio != 0 && $esbecado == 0 && $estado == 0){ //inscribio y ciclo
            $registros = $this->FiltrarConInscribioYCicloInscripciones($inscribio,$ciclo);  
      }
			

      else if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo == 0 && $grado == 0 && $idestudiante == 0 && $inscribio != 0 && $esbecado == 0 && $estado == 0){ //fechas y inscribio
            $registros = $this->FiltrarConInscribioYFechaInscripciones($inscribio,$fecha_inicio,$fecha_fin);  
      }
			
		  else if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo != 0 && $grado != 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado == 0){ //fechas y ciclogrado
            $registros = $this->FiltrarConCicloGradoYFechaInscripciones($grado,$fecha_inicio,$fecha_fin);  
      }
		 
		  else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $idestudiante == 0 && $inscribio != 0 && $esbecado == 0 && $estado == 0){ //grado y inscribio
            $registros = $this->FiltrarConCicloGradoYInscribioInscripciones($grado,$inscribio);  
      }

      else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $idestudiante != 0 && $inscribio == 0 && $esbecado == 0 && $estado == 0){ //estudiante y ciclo
            $registros = $this->FiltrarConEstudianteYCicloInscripciones($idestudiante,$ciclo);  
      }

		  else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $idestudiante != 0 && $inscribio != 0 && $esbecado == 0 && $estado == 0){ //estudiante y  inscribio
            $registros = $this->FiltrarConEstudianteYInscribioInscripciones($idestudiante,$inscribio);  
      }

		  else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado != 0 && $estado == 0){ //ciclo y  esbecado
            $registros = $this->FiltrarConCicloYesbecadoInscripciones($ciclo,$esbecado);  
      }
		 

		  else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado != 0 && $estado == 0){ //grado y  esbecado
            $registros = $this->FiltrarConCicloGradoYesbecadoInscripciones($grado,$esbecado);  
      }

		  else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado != 0){ //ciclo y  estado
            $registros = $this->FiltrarConCicloYestadoInscripciones($ciclo,$estado);  
      }

		  else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $idestudiante == 0 && $inscribio == 0 && $esbecado == 0 && $estado != 0){ //grado y  estadp
            $registros = $this->FiltrarConCicloGradoYestadoInscripciones($grado,$estado);  
        }
      return $registros;
     }

    private function FiltrarTodosLasInscripciones(  ){
  		$fichas = array();
  		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
                                          ->orderBy('created_at','desc')
                                          ->get();
  		if($consulta->count() > 0){
  			foreach ($consulta as $inf => $ficha){
  				$estudiante = $ficha->estudiante;
  				$grado  = $ficha->ciclogrado_reporte;
  				$inscribio = $ficha->registro;
  					array_push($fichas,array(
  							'id' => $ficha->id,
  							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  							'esbecado' => $ficha->es_becado,
  							'estado' => $ficha->estado,
  							'estudiante' => $estudiante['nombrecompleto'],//$estudiante['first_name'] ." ".$estudiante['last_name'],
  							'edad_estudiante' => $estudiante['edad'],
                'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
  							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
  					));		
  			}
  		}

       	return $this->ordenarConFiltrosConsultaReporte($fichas);
    }



    /*private function ordenarFiltroReportes($arreglo,$filtro,$){

    }*/


    private function FiltrarSoloXFechaInicioYFechaFinInscripciones($fechainicio,$fechafin){
  		$fichas = array();
  		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
  					->whereBetween('created_at',[$fechainicio,$fechafin])
  					->orderBy('created_at','desc')
  					->get();
  		if($consulta->count() > 0){
  			foreach ($consulta as $inf => $ficha){
  				$estudiante = $ficha->estudiante;
  				$grado  = $ficha->ciclogrado_reporte;
  				$inscribio = $ficha->registro;
  					array_push($fichas,array(
  							'id' => $ficha->id,
  							'carnet' =>  (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  							'esbecado' => $ficha->es_becado,
  							'estado' => $ficha->estado,
  							'estudiante' => $estudiante['nombrecompleto'],
                'edad_estudiante' => $estudiante['edad'],
  							'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
  							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
  					));		
  			}
  		}
     	return $this->ordenarConFiltrosConsultaReporte($fichas);
    }

    private function FiltrarSoloXCicloInscripciones($ciclo){
      $fichas =array();
         
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->where('ciclo_id',$ciclo)
      							->get();

      if($consulta->count() > 0)
      {
          foreach ($consulta as $key => $value) {
              $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
              foreach (collect($value->fichas) as $indice => $ficha){
                $estudiante = $ficha['estudiante'];
      					$inscribio = $ficha['registro'];
      					array_push($fichas,array(
      							'id' => $ficha['id'],
      							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
      							'esbecado' => $ficha['es_becado'],
      							'estado' => $ficha['estado'],
      							'estudiante' =>$estudiante['nombrecompleto'],
                    'edad_estudiante' => $estudiante['edad'],
      							'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
      							'grado' => $grado,
      							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
      							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
      					));	   
              }
          }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);
    }

    private function FiltrarSoloXCicloGradoInscripciones($grado){
      $fichas =array();
         
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->find($grado);
      if($consulta->count() > 0)
      {
        $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
        foreach (collect($consulta->fichas) as $indice => $ficha){
          $estudiante = $ficha['estudiante'];
  				$inscribio = $ficha['registro'];
  				array_push($fichas,array(
  						'id' => $ficha['id'],
  						'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  						'esbecado' => $ficha['es_becado'],
  						'estado' => $ficha['estado'],
  						'estudiante' => $estudiante['nombrecompleto'],
              'edad_estudiante' => $estudiante['edad'],
              'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  						'grado' => $grado,
  						'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  						'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
  				));	   
        }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);
    }

    private function FiltrarSoloXEstudianteInscripciones($idestudiante){
    	$fichas = array();
  		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
  					->where('estudiante_id',$idestudiante)
  					->orderBy('created_at','desc')
  					->get();
  		if($consulta->count() > 0){
  			foreach ($consulta as $inf => $ficha){
  				$estudiante = $ficha->estudiante;
  				$grado  = $ficha->ciclogrado_reporte;
  				$inscribio = $ficha->registro;
  					array_push($fichas,array(
  							'id' => $ficha->id,
  							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  							'esbecado' => $ficha->es_becado,
  							'estado' => $ficha->estado,
  							'estudiante' =>$estudiante['nombrecompleto'],
                'edad_estudiante' => $estudiante['edad'],
  							'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
  							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
  					));		
  			}
  		}
     	return $this->ordenarConFiltrosConsultaReporte($fichas);
    }

    private function FiltrarSoloXInscribioInscripciones($inscribio){
    	$fichas = array();
  		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
  					->where('user_id',$inscribio)
  					->orderBy('created_at','desc')
  					->get();
  		if($consulta->count() > 0){
  			foreach ($consulta as $inf => $ficha){
  				$estudiante = $ficha->estudiante;
  				$grado  = $ficha->ciclogrado_reporte;
  				$inscribio = $ficha->registro;
  					array_push($fichas,array(
  							'id' => $ficha->id,
  							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  							'esbecado' => $ficha->es_becado,
  							'estado' => $ficha->estado,
  							'estudiante' => $estudiante['nombrecompleto'],
                'edad_estudiante' => $estudiante['edad'],
  							'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
  							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
  					));		
  			}
  		}
     	return $this->ordenarConFiltrosConsultaReporte($fichas);	
    }

	
    private function FiltrarSoloXEsbecadoInscripciones($esbecado){
  		$fichas = array();
  		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
  					->where('es_becado',$esbecado)
  					->orderBy('created_at','desc')
  					->get();
  		if($consulta->count() > 0){
  			foreach ($consulta as $inf => $ficha){
  				$estudiante = $ficha->estudiante;
  				$grado  = $ficha->ciclogrado_reporte;
  				$inscribio = $ficha->registro;
  					array_push($fichas,array(
  							'id' => $ficha->id,
  							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  							'esbecado' => $ficha->es_becado,
  							'estado' => $ficha->estado,
  							'estudiante' =>  $estudiante['nombrecompleto'],
                'edad_estudiante' => $estudiante['edad'],
                'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
  							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
  					));		
  			}
  		}
  	 	return $this->ordenarConFiltrosConsultaReporte($fichas);	
	}

	
  private function FiltrarSoloXEstadoInscripciones($estado){
  		$fichas = array();
  		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
  					->where('estado',$estado)
  					->orderBy('created_at','desc')
  					->get();
  		if($consulta->count() > 0){
  			foreach ($consulta as $inf => $ficha){
  				$estudiante = $ficha->estudiante;
  				$grado  = $ficha->ciclogrado_reporte;
  				$inscribio = $ficha->registro;
  					array_push($fichas,array(
  							'id' => $ficha->id,
  							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  							'esbecado' => $ficha->es_becado,
  							'estado' => $ficha->estado,
  							'estudiante' => $estudiante['nombrecompleto'],
                'edad_estudiante' => $estudiante['edad'],
  							'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
  							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
  					));		
  			}
  		}
  	 	return $this->ordenarConFiltrosConsultaReporte($fichas);	
	}



	//consultas nivel dos
	private function FiltrarConInscribioYCicloInscripciones($idinscribio,$ciclo){
	   $fichas =array();    
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->where('ciclo_id',$ciclo)
      							->get();

      if($consulta->count() > 0)
      {
          foreach ($consulta as $key => $value) {
              $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
              foreach (collect($value->fichas) as $indice => $ficha){
                    $estudiante = $ficha['estudiante'];
          					$inscribio = $ficha['registro'];
          					if($inscribio['id'] == $idinscribio){
          						array_push($fichas,array(
          								'id' => $ficha['id'],
          								'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
          								'esbecado' => $ficha['es_becado'],
          								'estado' => $ficha['estado'],
          								'estudiante' => $estudiante['nombrecompleto'],
                          'edad_estudiante' => $estudiante['edad'],
          								'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
          								'grado' => $grado,
          								'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
          								'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
          						));
          					}	   
              }
          }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);	
	}

	private function FiltrarConInscribioYFechaInscripciones($idinscribio,$fechainicio,$fechafin){
  		$fichas = array();
  		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
  					->where('user_id',$idinscribio)
  					->whereBetween('created_at',[$fechainicio,$fechafin])
  					->orderBy('created_at','desc')
  					->get();
  		if($consulta->count() > 0){
  			foreach ($consulta as $inf => $ficha){
  				$estudiante = $ficha->estudiante;
  				$grado  = $ficha->ciclogrado_reporte;
  				$inscribio = $ficha->registro;
  					array_push($fichas,array(
  							'id' => $ficha->id,
  							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
  							'esbecado' => $ficha->es_becado,
  							'estado' => $ficha->estado,
  							'estudiante' => $estudiante['nombrecompleto'],
                'edad_estudiante' => $estudiante['edad'],
  							'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
  							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
  							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
  							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
  					));		
  			}
  		}
     	return $this->ordenarConFiltrosConsultaReporte($fichas);
	}
	

    private function FiltrarConCicloGradoYFechaInscripciones($grado,$fechainicio,$fechafin){
      $fichas =array();
         
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->find($grado);
      if($consulta)
      {
              $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
              foreach (collect($consulta->fichas) as $indice => $ficha){
              		$consultaficha = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
              											->whereBetween('created_at',[$fechainicio,$fechafin])
              											->find($ficha['id']);
              		if($consultaficha){
        	          $estudiante = $consultaficha->estudiante;
        						$inscribio = $consultaficha->registro;
        						array_push($fichas,array(
        								'id' => $consultaficha->id,
        								'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
        								'esbecado' => $consultaficha->es_becado,
        								'estado' => $consultaficha->estado,
        								'estudiante' => $estudiante['nombrecompleto'],
                        'edad_estudiante' => $estudiante['edad'],
        								'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
        								'grado' => $grado,
        								'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
        								'fecha' => Carbon::createFromFormat('Y-m-d H:i:s',$consultaficha->created_at)->toDateTimeString()
        						));
        					}	   
              }     
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas); 	
    }

    private function FiltrarConCicloGradoYInscribioInscripciones($grado,$idinscribio){
		    $fichas =array(); 
	      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
	      							->find($grado);
	      if($consulta)
	      {
	              $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
	              foreach (collect($consulta->fichas) as $indice => $ficha){
	              		$consultaficha = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
	              											//->whereBetween('created_at',[$fechainicio,$fechafin])
	              											->find($ficha['id']);
	              		if($consultaficha){

		                    $estudiante = $consultaficha->estudiante;
							         $inscribio = $consultaficha->registro;
	              			if($idinscribio == $inscribio['id']){
        								array_push($fichas,array(
        										'id' => $consultaficha->id,
        										'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
        										'esbecado' => $consultaficha->es_becado,
        										'estado' => $consultaficha->estado,
        										'estudiante' => $estudiante['nombrecompleto'],
                            'edad_estudiante' => $estudiante['edad'],
        										'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
        										'grado' => $grado,
        										'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
        										'fecha' => Carbon::createFromFormat('Y-m-d H:i:s',$consultaficha->created_at)->toDateTimeString()
        								));
        							}
        						}	   
	              }       
	      }
	      return $this->ordenarConFiltrosConsultaReporte($fichas); 	
    }

    private function FiltrarConEstudianteYCicloInscripciones($idestudiante,$ciclo){
      $fichas =array();
         
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->where('ciclo_id',$ciclo)
      							->get();

      if($consulta->count() > 0)
      {
          foreach ($consulta as $key => $value) {
              $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
              foreach (collect($value->fichas) as $indice => $ficha){
                    $estudiante = $ficha['estudiante'];
          					$inscribio = $ficha['registro'];
          					if($idestudiante == $estudiante['id']){
          						array_push($fichas,array(
          								'id' => $ficha['id'],
          								'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
          								'esbecado' => $ficha['es_becado'],
          								'estado' => $ficha['estado'],
          								'estudiante' => $estudiante['nombrecompleto'],
                          'edad_estudiante' => $estudiante['edad'],
          								'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
          								'grado' => $grado,
          								'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
          								'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
          						));	  
          					} 
              }
          }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);		
    }

    private function FiltrarConEstudianteYInscribioInscripciones($idestudiante,$idinscribio){
    	$fichas = array();
		$consulta = FichaInscripciones::with('estudiante','ciclogrado_reporte','registro')
					->where('user_id',$idinscribio)
					->where('estudiante_id',$idestudiante)
					->orderBy('created_at','desc')
					->get();
    		if($consulta->count() > 0){
    			foreach ($consulta as $inf => $ficha){
    				$estudiante = $ficha->estudiante;
    				$grado  = $ficha->ciclogrado_reporte;
    				$inscribio = $ficha->registro;
    					array_push($fichas,array(
    							'id' => $ficha->id,
    							'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
    							'esbecado' => $ficha->es_becado,
    							'estado' => $ficha->estado,
    							'estudiante' => $estudiante['nombrecompleto'],
                  'edad_estudiante' => $estudiante['edad'],
    							'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
    							'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
    							'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
    							'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
    					));		
    			}
    		}
     	return $this->ordenarConFiltrosConsultaReporte($fichas);	
    }


    private function FiltrarConCicloYesbecadoInscripciones($ciclo,$esbecado){
	    $fichas =array();
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->where('ciclo_id',$ciclo)
      							->get();
      if($consulta->count() > 0)
      {
          foreach ($consulta as $key => $value) {
              $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
              foreach (collect($value->fichas) as $indice => $ficha){
                    $estudiante = $ficha['estudiante'];
          					$inscribio = $ficha['registro'];
          					if($ficha['es_becado'] == $esbecado){
          						array_push($fichas,array(
          								'id' => $ficha['id'],
          								'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
          								'esbecado' => $ficha['es_becado'],
          								'estado' => $ficha['estado'],
          								'estudiante' => $estudiante['nombrecompleto'],
                          'edad_estudiante' => $estudiante['edad'],
                          'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
          								'grado' => $grado,
          								'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
          								'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
          						));
          					}	   
              }
          }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);	
    }


    private function FiltrarConCicloGradoYesbecadoInscripciones($idgrado,$esbecado){
	    $fichas =array();
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->find($idgrado);

      if($consulta->count() > 0)
      {
              $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
              foreach (collect($consulta->fichas) as $indice => $ficha){
                    $estudiante = $ficha['estudiante'];
          					$inscribio = $ficha['registro'];
          					if($ficha['es_becado'] == $esbecado){
          						array_push($fichas,array(
          								'id' => $ficha['id'],
          								'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
          								'esbecado' => $ficha['es_becado'],
          								'estado' => $ficha['estado'],
          								'estudiante' => $estudiante['nombrecompleto'],
                          'edad_estudiante' => $estudiante['edad'],
                          'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
          								'grado' => $grado,
          								'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
          								'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
          						));
          					}	   
              }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);	
    }

    private function FiltrarConCicloYestadoInscripciones($ciclo,$estado){
	    $fichas =array();
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							->where('ciclo_id',$ciclo)
      							->get();

      if($consulta->count() > 0)
      {
          foreach ($consulta as $key => $value) {
              $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
              foreach (collect($value->fichas) as $indice => $ficha){
                    $estudiante = $ficha['estudiante'];
          					$inscribio = $ficha['registro'];
          					if($ficha['estado'] == $estado){
          						array_push($fichas,array(
          								'id' => $ficha['id'],
          								'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
          								'esbecado' => $ficha['es_becado'],
          								'estado' => $ficha['estado'],
          								'estudiante' => $estudiante['nombrecompleto'],
                          'edad_estudiante' => $estudiante['edad'],
                          'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
          								'grado' => $grado,
          								'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
          								'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
          						));
          					}	   
              }
          }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);	
    }


    private function FiltrarConCicloGradoYestadoInscripciones($idgrado,$estado){
	    $fichas =array();
      $consulta =  CicloGrados::with('ciclo','grado','seccion','fichas')
      							           ->find($idgrado);
      if($consulta->count() > 0)
      {
              $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
              foreach (collect($consulta->fichas) as $indice => $ficha){
                    $estudiante = $ficha['estudiante'];
          					$inscribio = $ficha['registro'];
          					if($ficha['estado'] == $estado){
          						array_push($fichas,array(
          								'id' => $ficha['id'],
          								'carnet' => (!empty($estudiante['carnet']) ? $estudiante['carnet'] :'N/T'),
          								'esbecado' => $ficha['es_becado'],
          								'estado' => $ficha['estado'],
          								'estudiante' => $estudiante['nombrecompleto'],
                          'edad_estudiante' => $estudiante['edad'],
                          'encargado'  => (!empty($estudiante['encargado']) ? $estudiante['encargado']['first_name'] ." ".$estudiante['encargado']['last_name'] : ""),		
          								'grado' => $grado,
          								'inscribio' =>  $inscribio['first_name'] ." ".$inscribio['last_name'],
          								'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha['created_at'])->toDateTimeString()
          						));
          					}	   
              }
      }
      return $this->ordenarConFiltrosConsultaReporte($fichas);	
    }


}
