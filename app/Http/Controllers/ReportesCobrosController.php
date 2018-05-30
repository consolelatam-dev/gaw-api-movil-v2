<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth;
use Hashids;
use App\Recibos;
use App\Ciclos;
use App\CicloGrados;
use App\CajaSesiones;
use Excel;
use PDF;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;
class ReportesCobrosController extends Controller
{
    private $messaje = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;

    public function reporteexcelrecibos(Request $request){
       $registros = $this->ConsultaReportes($request);
           Excel::create('ReporteRecibos ' .date('d - m - Y') , function($excel) use ($registros) {
     
                $excel->sheet('ReporteRecibos ' .date('d - m - Y') , function($sheet) use ($registros)  {
                    $sheet->loadView('layouts.reportes.recibos.excelreporte', array('recibos' => $registros));
                });
            })->export('xls');
    }

    public function reportepdfrecibos(Request $request){
      ini_set('memory_limit', '256M');
      ini_set("max_execution_time", 70);
      $recibos = $this->ConsultaReportes($request);
      $view =  \View::make('layouts.reportes.recibos.pdfreporte', compact('recibos'))->render();
      $pdf = \App::make('dompdf.wrapper');
      $pdf->loadHTML($view);
      return $pdf->stream('Reporte recibos '.date('d - m - Y'));
    }



   	public function reportesDataTable(Request $request)
   	{
   		try
   		{
            $registros = array();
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

    public function PaginarColecciones($request,$colleccion){
        $page =  (!empty($request['page']) ? $request['page'] : 1);
        $perPage = 30; //numero de pagina
        $offset = ($page * $perPage) - $perPage; 

        return new LengthAwarePaginator(
          array_slice($colleccion, $offset, $perPage, true), 
          count($colleccion),
          $perPage, 
          $page, 
          ['path' => $request->url(), 'query' => $request->query()] 
        );
      }

    private function ConsultaReportes($request){
          $fecha_inicio = empty($request->fecha_inicio) ? 0 : Carbon::createFromFormat('d-m-Y', $request->fecha_inicio)->format('Y-m-d')." 00:00:00";
          $fecha_fin = empty($request->fecha_fin) ? 0 : Carbon::createFromFormat('d-m-Y', $request->fecha_fin)->format('Y-m-d')." 23:59:59";
      
          $ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
         
          $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
          $ficha = ($request->ficha === 0  || empty($request->ficha)) ? 0 : Hashids::decode($request->ficha)[0];
          $cajero = ($request->cajero === 0 || empty($request->cajero)) ? 0 : Hashids::decode($request->cajero)[0];

         
            if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $ficha == 0 && $cajero == 0){ //todos
                return  $this->FiltrarTodosLosRecibos();
            }
            else if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo == 0 && $grado == 0 && $ficha == 0 && $cajero == 0){ //solo fecha
                return $this->FiltrarSoloXFechaInicioYFechaFinRecibos($fecha_inicio,$fecha_fin);    
            }
            else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $ficha == 0 && $cajero == 0){ //solo ciclo
                return $this->FiltrarSoloXCicloRecibos($ciclo);  
            } 
            else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo == 0 && $grado == 0 && $ficha == 0 && $cajero != 0){ //solo cajero
            return $this->FiltrarSoloXCajeroRecibos($cajero);
            }
            else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $ficha == 0 && $cajero == 0){ //solo grado
            return $this->FiltrarSoloXCicloGrado($grado);
            }

            else if (($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado != 0 && $ficha != 0 && $cajero == 0){ //solo por ficha
            return $this->FiltrarSoloXFicha($ficha);
            }


            //consultas nivel 2 combinaciones entre los tres principales
            else if(($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo != 0 && $grado == 0 && $ficha == 0 && $cajero == 0){//fecha venga con ciclo
            return $this->FiltrarConFechaYCicloRecibos($fecha_inicio,$fecha_fin,$ciclo); //pendiente
            }
            else if (($fecha_inicio != 0 && $fecha_fin !=0) &&  $ciclo == 0 && $grado == 0 && $ficha == 0 && $cajero != 0){ //fecha venga con cajero
            return $this->FiltrarConFechaYCajeroRecibos($fecha_inicio,$fecha_fin,$cajero);
            }
            else if(($fecha_inicio == 0 && $fecha_fin ==0) &&  $ciclo != 0 && $grado == 0 && $ficha == 0 && $cajero != 0){ //ciclo y cajero
            return $this->FiltrarConCicloYCajero($ciclo,$cajero);
            }
            else if(($fecha_inicio != 0 && $fecha_fin != 0) &&  $ciclo != 0 && $grado != 0 && $ficha == 0 && $cajero == 0){ //grado con fecha
            return $this->FiltrarConCicloGradoYFecha($fecha_inicio,$fecha_fin,$grado);
            }
            else if (($fecha_inicio == 0 && $fecha_fin == 0) &&  $ciclo != 0 && $grado != 0 && $ficha == 0 && $cajero != 0) { //grado y cajero
            return $this->FiltrarConCicloGradoYCajero($grado,$cajero);
            }

            else if (($fecha_inicio == 0 && $fecha_fin == 0) &&  $ciclo != 0 && $grado != 0 && $ficha != 0 && $cajero != 0){ //ficha y cajero
            return $this->FiltrarConFichaYCajero($ficha,$cajero);
            }
            else if (($fecha_inicio != 0 && $fecha_fin != 0) &&  $ciclo != 0 && $grado != 0 && $ficha != 0 && $cajero == 0){ //ficha y fecha
            return $this->FiltrarConFichaYFecha($fecha_inicio,$fecha_fin,$ficha);
            }

          /*$users = \DB::table('recibos')
          ->join('recibo_detalles as rd',function($rd){
            $rd->on('rd.recibo_id','=','recibos.id');
          })
          ->whereBetween('recibos.created_at',[$fecha_inicio,$fecha_fin])
          ->with('recibodetalles')
          ->get();
          return $users;
          */
    }
    private function FiltrarTodosLosRecibos(){
        $recibos =array();
        $consulta = Recibos::with('estudiante','cajasesion','detalle')->whereRaw('estado = 1 OR estado = 0')->get();
         
        if($consulta->count() > 0){
           foreach ($consulta as $key => $value) {
             $estudiante = $value->estudiante->solo_estudiante;
             $grado = $value->estudiante->ciclogrado_reporte;
             $cajero = $value->cajasesion->caja->cajero;
             
             if(Auth::user()->role == 1){
               $arrayrep = array(
                   'id' => $value->id,
                   'idsesion' => $value->caja_sesion_id,
                   'norecibo' => $value->no_recibo,
                   'estudiante' => $estudiante->solo_estudiante->nombrecompleto,
                   'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                   'cajero' => $cajero->first_name." ".$cajero->last_name,
                   'estado' => $value->estado,
                   'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                   'cargos' => []
               );
               if(count($value->detalle) > 0)
               {
                 foreach ($value->detalle as $det => $detalle) {
                      array_push($arrayrep['cargos'], array(
                         'id' => $detalle['id'],
                         'cantidad' => $detalle['cantidad'],
                         'monto' => $detalle['monto'],
                         //'subtotal' => "Q. ". ($detalle['cantidad'] * $detalle['monto']),
                         'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'], 
                       ));
                   }  
               }
               array_push($recibos, $arrayrep);  
             }
             else{
                   if(Auth::user()->id == $value->cajasesion->caja_user_id){
                     $arrayrep = array(
                         'id' => $value->id,
                         'idsesion' => $value->caja_sesion_id,
                         'norecibo' => $value->no_recibo,
                         'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                         'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                         'cajero' => $cajero->first_name." ".$cajero->last_name,
                         //'fecha'  => $value->created_at,
                         'estado' => $value->estado,
                         'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                         'cargos' => []
                     );
                     if(count($value->detalle) > 0)
                     {
                       foreach ($value->detalle as $det => $detalle) {
                            array_push($arrayrep['cargos'], array(
                               'id' => $detalle['id'],
                               'cantidad' => $detalle['cantidad'],
                               'monto' => $detalle['monto'],
                               'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'], 
                             ));
                         }  
                     }
                     array_push($recibos, $arrayrep);
                   }
                 }
           }
        }
 
        return $recibos;
    }
 
    private function FiltrarSoloXFechaInicioYFechaFinRecibos($fechainicio,$fechafin){
        $recibos =array();
        $consulta = Recibos::with('estudiante','cajasesion','detalle')
                        ->whereBetween('created_at',[$fechainicio,$fechafin])
                        ->whereRaw('estado = 1 OR estado = 0')
                        ->get();
        if($consulta->count() > 0){
            foreach ($consulta as $key => $value) {
            $estudiante = $value->estudiante->solo_estudiante;
            $grado = $value->estudiante->ciclogrado_reporte;
            $cajero = $value->cajasesion->caja->cajero;
            if(Auth::user()->role == 1){
                $arrayrep = array(
                    'id' => $value->id,
                    'idsesion' => $value->caja_sesion_id,
                    'norecibo' => $value->no_recibo,
                    'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                    'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                    'cajero' => $cajero->first_name." ".$cajero->last_name,
                    'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                    'estado' => $value->estado,

                    'cargos' => []
                );
                
                if(count($value->detalle) > 0){
                    foreach ($value->detalle as $det => $detalle){
                    array_push($arrayrep['cargos'], array(
                            'id' => $detalle->id,
                            'cantidad' => $detalle->cantidad,
                            'monto' => $detalle->monto,
                            'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                    ));
                    }
                }
                array_push($recibos,$arrayrep);
            }
            else{
                    if(Auth::user()->id == $value->cajasesion->caja_user_id){                  
                    $arrayrep = array(
                        'id' => $value->id,
                        'idsesion' => $value->caja_sesion_id,
                        'norecibo' => $value->no_recibo,
                        'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                        'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                        'cajero' => $cajero->first_name." ".$cajero->last_name,
                        'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                        'estado' => $value->estado,  
                        'cargos' => []
                    );
                    if(count($value->detalle) > 0){
                        foreach ($value->detalle as $det => $detalle){
                        array_push($arrayrep['cargos'], array(
                            'id' => $detalle->id,
                            'cantidad' => $detalle->cantidad,
                            'monto' => $detalle->monto,
                            'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                        ));
                        }
                    }
                    array_push($recibos,$arrayrep);                    
                    }
            }
            }
        }
        return $recibos;
    }
 
    private function FiltrarSoloXCicloRecibos($ciclo){
        $arreglorecibos =array();
            
        $consulta =  CicloGrados::with('ciclo','grado','seccion','fichasreportexciclo')->where('ciclo_id',$ciclo)->get();

        if($consulta->count() > 0)
        {
            foreach ($consulta as $key => $value) {
                $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
                foreach (collect($value->fichasreportexciclo) as $indice => $fichas){
                    $estudiante = $fichas['solo_estudiante']['first_name']." ". $fichas['solo_estudiante']['last_name']; 
                    foreach ($fichas['recibosrepeortesciclos'] as $recin => $recibos) {
                    if($recibos['estado'] == 1 || $recibos['estado'] == 0){
                        $cajero = $recibos['cajasesion']['caja']['cajero']['first_name']." ".$recibos['cajasesion']['caja']['cajero']['last_name'];

                            if(Auth::user()->role == 1)
                            {
                                $arrayrep = array(
                                    'id' => $recibos['id'],
                                    'idsesion' => $recibos['caja_sesion_id'],
                                    'norecibo' => $recibos['no_recibo'],
                                    'estudiante' => $estudiante,
                                    'grado' => $grado,
                                    'cajero' => $cajero,
                                    'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                                    'estado' => $recibos['estado'],
                                    'cargos' => []
                                );
                                if(count($recibos['detalle']) > 0){
                                    foreach ($recibos['detalle'] as $det => $detalle){
                                    array_push($arrayrep['cargos'], array(
                                        'id' => $detalle['id'],
                                        'cantidad' => $detalle['cantidad'],
                                        'monto' => $detalle['monto'],
                                        'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                    ));
                                    }
                                }
                                array_push($arreglorecibos, $arrayrep);
                            }
                            else{
                                if(Auth::user()->id == $recibos['cajasesion']['caja_user_id']){
                                    $arrayrep = array(
                                        'id' => $recibos['id'],                              
                                        'idsesion' => $recibos['caja_sesion_id'],
                                        'norecibo' => $recibos['no_recibo'],
                                        'estudiante' => $estudiante,
                                        'grado' => $grado,
                                        'cajero' => $cajero,
                                        'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                                        'estado' => $recibos['estado'],
                                        'cargos' => []
                                    );
                                    if(count($recibos['detalle']) > 0){
                                        foreach ($recibos['detalle'] as $det => $detalle){
                                            array_push($arrayrep['cargos'], array(
                                            'id' => $detalle['id'],
                                            'cantidad' => $detalle['cantidad'],
                                            'monto' => $detalle['monto'],
                                            'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                            ));
                                        }
                                    }
                                array_push($arreglorecibos, $arrayrep);
                                }
                            }
                        }
                    }
                }
            }
        }
        return $arreglorecibos;
    }
 
     private function FiltrarSoloXCajeroRecibos($cajero){
       $arreglorecibos = array();
       $consulta = CajaSesiones::with('caja','recibosreportes')->where('caja_user_id',$cajero)->get();
 
       foreach ($consulta as $is => $sesiones) {
           $cajero = $sesiones->caja->cajero->first_name ." ".$sesiones->caja->cajero->last_name;
           foreach ($sesiones->recibosreportes as $rec => $recibos) {
              if($recibos['estado'] == 1 || $recibos["estado"] == 0){
                 $estudiante = $recibos['estudiante']['solo_estudiante']['first_name'] ." ".$recibos['estudiante']['solo_estudiante']['last_name'];
 
                 $grado = $recibos['estudiante']['ciclogrado_reporte']['grado']['nombre'] ." ". $recibos['estudiante']['ciclogrado_reporte']['seccion']['letra']." ".$recibos['estudiante']['ciclogrado_reporte']['grado']['descripcion_nivel']." ".$recibos['estudiante']['ciclogrado_reporte']['ciclo']['ciclo'];
 
 
                 $arrayrep = array(
                       'id' => $recibos['id'],
                       'idsesion' => $recibos['caja_sesion_id'],
                       'norecibo' => $recibos['no_recibo'],
                       'estudiante' => $estudiante,
                       'grado' => $grado,
                       'cajero' => $cajero,
                       'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                       'estado'  => $recibos['estado'],
                       'cargos' => []
                   );
                   if(count($recibos['detalle'])>0){
                     foreach ($recibos['detalle'] as $det => $detalle){
                         array_push($arrayrep['cargos'], array(
                               'id' => $detalle['id'],
                               'cantidad' => $detalle['cantidad'],
                               'monto' => $detalle['monto'],
                               'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                           ));
                     }
                   }
 
                   array_push($arreglorecibos,$arrayrep);
               }
           }
       }
       return $arreglorecibos;
     }
 
     private function FiltrarSoloXCicloGrado($grado){
       $arreglorecibos =array();
          
       $consulta =  CicloGrados::with('ciclo','grado','seccion','fichasreportexciclo')->find($grado);
   
       if($consulta){
          $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
               foreach (collect($consulta->fichasreportexciclo) as $indice => $fichas){
                   $estudiante = $fichas['solo_estudiante']['first_name']." ". $fichas['solo_estudiante']['last_name']; 
                   foreach ($fichas['recibosrepeortesciclos'] as $recin => $recibos) {
                     if($recibos['estado'] == 1 || $recibos['estado'] == 0)
                     {
                        $cajero = $recibos['cajasesion']['caja']['cajero']['first_name']." ".$recibos['cajasesion']['caja']['cajero']['last_name'];
 
                         if(Auth::user()->role == 1)
                         {
                             $arrayrep = array(
                                 'id' => $recibos['id'],
                                 'idsesion' => $recibos['caja_sesion_id'],
                                 'norecibo' => $recibos['no_recibo'],
                                 'estudiante' => $estudiante,
                                 'grado' => $grado,
                                 'cajero' => $cajero,
                                 'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                                 'estado' => $recibos['estado'],
                                 'cargos' => []
                             );
                             if(count($recibos['detalle']) > 0){
                                 foreach ($recibos['detalle'] as $det => $detalle){
                                   array_push($arrayrep['cargos'], array(
                                     'id' => $detalle['id'],
                                     'cantidad' => $detalle['cantidad'],
                                     'monto' => $detalle['monto'],
                                     'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                   ));
                                 }
                             }
                             array_push($arreglorecibos, $arrayrep);
                         }
                         else{
                             if(Auth::user()->id == $recibos['cajasesion']['caja_user_id']){
                                  $arrayrep = array(
                                     'id' => $recibos['id'],
                                     'idsesion' => $recibos['caja_sesion_id'],
                                     'norecibo' => $recibos['no_recibo'],
                                     'estudiante' => $estudiante,
                                     'grado' => $grado,
                                     'cajero' => $cajero,
                                     'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                                     'estado' => $recibos['estado'],
                                     'cargos' => []
                                   );
                                   if(count($recibos['detalle']) > 0){
                                       foreach ($recibos['detalle'] as $det => $detalle){
                                         array_push($arrayrep['cargos'], array(
                                           'id' => $detalle['id'],
                                           'cantidad' => $detalle['cantidad'],
                                           'monto' => $detalle['monto'],
                                           'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                         ));
                                       }
                                   }
                              array_push($arreglorecibos, $arrayrep);
                             }
                         }
                     }
                   }
               }
       }                   
       return $arreglorecibos;
     }
 
     private function FiltrarSoloXFicha($ficha)
     {
        $recibos =array();
         $consulta = Recibos::with('estudiante','cajasesion','detalle')
                           //->whereBetween('created_at',[$fechainicio,$fechafin])
                           ->where('ficha_inscripcion_id',$ficha)
                           ->orderBy('created_at','asc')
                           ->whereRaw('estado = ? OR estado = ?',[1,0])
                           ->get();
 
         if($consulta->count() > 0){
             foreach ($consulta as $key => $value) {
               $estudiante = $value->estudiante->solo_estudiante;
               $grado = $value->estudiante->ciclogrado_reporte;
               $cajero = $value->cajasesion->caja->cajero;
 
 
                if(Auth::user()->role == 1){
                   $arrayrep = array(
                     'id' => $value->id,
                     'idsesion' => $value->caja_sesion_id,
                     'norecibo' => $value->no_recibo,
                     'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                     'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                     'cajero' => $cajero->first_name." ".$cajero->last_name,
                     'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                     'estado' => $value->estado,
                     'cargos' => []
                   );
                 
                   if(count($value->detalle) > 0){
                     foreach ($value->detalle as $det => $detalle){
                       array_push($arrayrep['cargos'], array(
                             'id' => $detalle->id,
                             'cantidad' => $detalle->cantidad,
                             'monto' => $detalle->monto,
                             'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                       ));
                     }
                   }
                   array_push($recibos,$arrayrep);
               }
               else{
                     if(Auth::user()->id == $value->cajasesion->caja_user_id){                  
                       $arrayrep = array(
                         'id' => $value->id,
                         'idsesion' => $value->caja_sesion_id,
                         'norecibo' => $value->no_recibo,
                         'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                         'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                         'cajero' => $cajero->first_name." ".$cajero->last_name,
                         'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                         'estado' => $value->estado,
                         'cargos' => []
                       );
                       if(count($value->detalle) > 0){
                         foreach ($value->detalle as $det => $detalle){
                           array_push($arrayrep['cargos'], array(
                               'id' => $detalle->id,
                               'cantidad' => $detalle->cantidad,
                               'monto' => $detalle->monto,
                               'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                           ));
                         }
                       }                     
                      array_push($recibos,$arrayrep);
                     }
               }
             }
         }
         return $recibos;
     }
 
     private function FiltrarConFechaYCicloRecibos($fechainicio,$fechafin,$ciclo){ 
       
     }
 
     private function FiltrarConFechaYCajeroRecibos($fechainicio,$fechafin,$idcajero){
         $recibos =array();
         $consulta = Recibos::with('estudiante','cajasesion','detalle')
                           ->whereBetween('created_at',[$fechainicio,$fechafin])
                           ->orderBy('created_at','asc')
                           ->whereRaw('estado = ? OR estado = ?',[1,0])
                           ->get();
         if($consulta->count() > 0){
             foreach ($consulta as $key => $value) {
               $estudiante = $value->estudiante->solo_estudiante;
               $grado = $value->estudiante->ciclogrado_reporte;
               $cajero = $value->cajasesion->caja->cajero;
               
                 if($idcajero == $value->cajasesion->caja->user_id)
                 {
                   $arrayrep = array(
                     'id' => $value->id,
                     'idsesion' => $value->caja_sesion_id,
                     'norecibo' => $value->no_recibo,
                     'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                     'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                     'cajero' => $cajero->first_name." ".$cajero->last_name,
                     //'fecha'  => $value->created_at,
                     'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                     'estado' => $value->estado,
                     'cargos' => []
                   );
                 
                   if(count($value->detalle) > 0){
                     foreach ($value->detalle as $det => $detalle){
                       array_push($arrayrep['cargos'], array(
                             'id' => $detalle->id,
                             'cantidad' => $detalle->cantidad,
                             'monto' => $detalle->monto,
                             'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                       ));
                     }
                   }
                   array_push($recibos,$arrayrep);
                  
                  
                 }
             }
         }
         return $recibos;
     }
 
     private function FiltrarConCicloYCajero($ciclo,$idcajero){
       $arreglorecibos =array();
          
       $consulta =  CicloGrados::with('ciclo','grado','seccion','fichasreportexciclo')
                               ->where('ciclo_id',$ciclo)
                               ->get();
       if($consulta->count() > 0)
       {
           foreach ($consulta as $key => $value) {
               $grado = $value->grado->nombre." ".$value->seccion->letra ." ".$value->grado->descripcion_nivel ." ".$value->ciclo->ciclo;
               foreach (collect($value->fichasreportexciclo) as $indice => $fichas){
                   $estudiante = $fichas['solo_estudiante']['first_name']." ". $fichas['solo_estudiante']['last_name']; 
                   foreach ($fichas['recibosrepeortesciclos'] as $recin => $recibos) {
                     if($recibos['estado'] == 1 || $recibos['estado'] == 0){
                      $cajero = $recibos['cajasesion']['caja']['cajero']['first_name']." ".$recibos['cajasesion']['caja']['cajero']['last_name'];
 
                         if($idcajero == $recibos['cajasesion']['caja']['user_id'])
                         {
                            $arrayrep = array(
                                'id' => $recibos['id'],                     
                                'idsesion' => $recibos['caja_sesion_id'],
                                'norecibo' => $recibos['no_recibo'],
                                'estudiante' => $estudiante,
                                'grado' => $grado,
                                'cajero' => $cajero,
                                //'fecha' => $recibos['created_at'],
                                'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                                'estado' => $recibos['estado'],
                                'cargos' => []
                            );
                            if(count($recibos['detalle']) > 0){
                                foreach ($recibos['detalle'] as $det => $detalle){
                                  array_push($arrayrep['cargos'], array(
                                    'id' => $detalle['id'],
                                    'cantidad' => $detalle['cantidad'],
                                    'monto' => $detalle['monto'],
                                    'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                  ));
                                }
                            }
                            array_push($arreglorecibos, $arrayrep);
                          }
                     }
                   }
               }
           }
       }
       return $arreglorecibos;
 
     }
 
     private function FiltrarConCicloGradoYFecha($fechainicio,$fechafin,$grado){
       
       $arreglorecibos =array();
          
       $consulta =  CicloGrados::with('ciclo','grado','seccion','fichasreportexciclo')->find($grado);
   
       if($consulta){
          $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
               foreach (collect($consulta->fichasreportexciclo) as $indice => $fichas){
                   $estudiante = $fichas['solo_estudiante']['first_name']." ". $fichas['solo_estudiante']['last_name']; 
                   $fichaestudiante = Recibos::with('estudiante','cajasesion','detalle')
                                      ->whereBetween('created_at',[$fechainicio,$fechafin])
                                      ->where('ficha_inscripcion_id',$fichas['id'])
                                      ->orderBy('created_at','asc')
                                      ->whereRaw('estado = ? OR estado = ?',[1,0])
                                      ->get();
                   foreach ($fichaestudiante as $rec => $recibos) {
                      $estudiante = $recibos['estudiante']['solo_estudiante'];
                      $grado = $recibos['estudiante']['ciclogrado_reporte'];
                      $cajero = $recibos['cajasesion']['caja']['cajero'];
                      if(Auth::user()->role == 1){
                          $arrayrep = array(
                            'id' => $recibos['id'],
                            'idsesion' => $recibos['caja_sesion_id'],
                            'norecibo' => $recibos['no_recibo'],
                            'estudiante' => $estudiante['first_name'] ."  ".$estudiante['last_name'],
                            'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
                            'cajero' => $cajero['first_name']." ".$cajero['last_name'],
                            //'fecha'  => $recibos['created_at'],
                             'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                             'estado' => $recibos['estado'],
                            'cargos' => []
                          );
                        
                          if(count($recibos['detalle']) > 0){
                               foreach ($recibos['detalle'] as $det => $detalle){
                                 array_push($arrayrep['cargos'], array(
                                   'id' => $detalle['id'],
                                   'cantidad' => $detalle['cantidad'],
                                   'monto' => $detalle['monto'],
                                   'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                 ));
                               }
                           }
                          array_push($arreglorecibos,$arrayrep);
                      }
                      else if(Auth::user()->role == $cajero['id']){
                          $arrayrep = array(
                            'id' => $recibos['id'],
                            'idsesion' => $recibos['caja_sesion_id'],
                            'norecibo' => $recibos['no_recibo'],
                            'estudiante' => $estudiante['first_name'] ."  ".$estudiante['last_name'],
                            'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
                            'cajero' => $cajero['first_name']." ".$cajero['last_name'],
                            //'fecha'  => $recibos['created_at'],
                            'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                            'estado' => $recibos['estado'],
                            'cargos' => []
                          );
                        
                          if(count($recibos['detalle']) > 0){
                               foreach ($recibos['detalle'] as $det => $detalle){
                                 array_push($arrayrep['cargos'], array(
                                   'id' => $detalle['id'],
                                   'cantidad' => $detalle['cantidad'],
                                   'monto' => $detalle['monto'],
                                   'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                 ));
                               }
                           }
                          array_push($arreglorecibos,$arrayrep);
                      }
                   }                  
               }
       }                   
       return $arreglorecibos;
     }
 
     private function FiltrarConCicloGradoYCajero($grado,$idcajero){
       $arreglorecibos =array();
          
       $consulta =  CicloGrados::with('ciclo','grado','seccion','fichasreportexciclo')->find($grado);
   
       if($consulta){
          $grado = $consulta->grado->nombre." ".$consulta->seccion->letra ." ".$consulta->grado->descripcion_nivel ." ".$consulta->ciclo->ciclo;
               foreach (collect($consulta->fichasreportexciclo) as $indice => $fichas){
                   $estudiante = $fichas['solo_estudiante']['first_name']." ". $fichas['solo_estudiante']['last_name']; 
                   $fichaestudiante = Recibos::with('estudiante','cajasesion','detalle')
                                      ->where('ficha_inscripcion_id',$fichas['id'])
                                      ->orderBy('created_at','asc')
                                      ->whereRaw('estado = ? OR estado = ?',[1,0])
                                      ->get();
                   foreach ($fichaestudiante as $rec => $recibos) {
                      $estudiante = $recibos['estudiante']['solo_estudiante'];
                      $grado = $recibos['estudiante']['ciclogrado_reporte'];
                      $cajero = $recibos['cajasesion']['caja']['cajero'];
                      if($idcajero == $cajero['id']){
                          $arrayrep = array(
                            'id' => $recibos['id'],
                            'idsesion' => $recibos['caja_sesion_id'],
                            'norecibo' => $recibos['no_recibo'],
                            'estudiante' => $estudiante['first_name'] ."  ".$estudiante['last_name'],
                            'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
                            'cajero' => $cajero['first_name']." ".$cajero['last_name'],
                            //'fecha'  => $recibos['created_at'],
                             'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $recibos['created_at'])->toDateTimeString(),
                             'estado' => $recibos['estado'],
                            'cargos' => []
                          );
                        
                          if(count($recibos['detalle']) > 0){
                               foreach ($recibos['detalle'] as $det => $detalle){
                                 array_push($arrayrep['cargos'], array(
                                   'id' => $detalle['id'],
                                   'cantidad' => $detalle['cantidad'],
                                   'monto' => $detalle['monto'],
                                   'cargo' => ($detalle['ficha_cargo']['cargo_grado'] != null) ? $detalle['ficha_cargo']['cargo_grado']['cargo']['descripcion'] : $detalle['ficha_cargo']['cargo']['descripcion'],
                                 ));
                               }
                           }
                          array_push($arreglorecibos,$arrayrep);
                      }
                   }                  
               }
       }                   
       return $arreglorecibos;   
     }
 
 
     private function FiltrarConFichaYFecha($fechainicio,$fechafin,$ficha){
         $recibos =array();
         $consulta = Recibos::with('estudiante','cajasesion','detalle')
                           ->whereBetween('created_at',[$fechainicio,$fechafin])
                           ->where('ficha_inscripcion_id',$ficha)
                           ->orderBy('created_at','asc')
                           ->whereRaw('estado = ? OR estado = ?',[1,0])
                           ->get();
 
         if($consulta->count() > 0){
             foreach ($consulta as $key => $value) {
               $estudiante = $value->estudiante->solo_estudiante;
               $grado = $value->estudiante->ciclogrado_reporte;
               $cajero = $value->cajasesion->caja->cajero;
 
 
                if(Auth::user()->role == 1){
                   $arrayrep = array(
                     'id' => $value->id,
                     'idsesion' => $value->caja_sesion_id,
                     'norecibo' => $value->no_recibo,
                     'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                     'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                     'cajero' => $cajero->first_name." ".$cajero->last_name,
                     //'fecha'  => $value->created_at,
                     'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                     'estado' => $value->estado,
                     'cargos' => []
                   );
                 
                   if(count($value->detalle) > 0){
                     foreach ($value->detalle as $det => $detalle){
                       array_push($arrayrep['cargos'], array(
                             'id' => $detalle->id,
                             'cantidad' => $detalle->cantidad,
                             'monto' => $detalle->monto,
                             'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                       ));
                     }
                   }
                   array_push($recibos,$arrayrep);
               }
               else{
                     if(Auth::user()->id == $value->cajasesion->caja_user_id){                  
                       $arrayrep = array(
                         'id' => $value->id,
                         'idsesion' => $value->caja_sesion_id,
                         'norecibo' => $value->no_recibo,
                         'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                         'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                         'cajero' => $cajero->first_name." ".$cajero->last_name,
                         'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                         'estado' => $value->estado,
                         'cargos' => []
                       );
                       if(count($value->detalle) > 0){
                         foreach ($value->detalle as $det => $detalle){
                           array_push($arrayrep['cargos'], array(
                               'id' => $detalle->id,
                               'cantidad' => $detalle->cantidad,
                               'monto' => $detalle->monto,
                               'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                           ));
                         }
                       }                     
                      array_push($recibos,$arrayrep);
                     }
               }
             }
         }
         return $recibos;
     }
 
     private function FiltrarConFichaYCajero($ficha,$idcajero){
         $recibos =array();
         $consulta = Recibos::with('estudiante','cajasesion','detalle')
                           ->where('ficha_inscripcion_id',$ficha)
                           ->orderBy('created_at','asc')
                           ->whereRaw('estado = ? OR estado = ?',[1,0])
                           ->get();
 
         if($consulta->count() > 0){
             foreach ($consulta as $key => $value) {
               $estudiante = $value->estudiante->solo_estudiante;
               $grado = $value->estudiante->ciclogrado_reporte;
               $cajero = $value->cajasesion->caja->cajero;
 
 
                if($idcajero == $value->cajasesion->caja_user_id){
                   $arrayrep = array(
                     'id' => $value->id,
                     'idsesion' => $value->caja_sesion_id,
                     'norecibo' => $value->no_recibo,
                     'estudiante' => $estudiante->first_name ."  ".$estudiante->last_name,
                     'grado' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo,
                     'cajero' => $cajero->first_name." ".$cajero->last_name,
                     'fecha'  => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->toDateTimeString(),
                     'estado' => $value->estado,
                     'cargos' => []
                   );
                 
                   if(count($value->detalle) > 0){
                     foreach ($value->detalle as $det => $detalle){
                       array_push($arrayrep['cargos'], array(
                             'id' => $detalle->id,
                             'cantidad' => $detalle->cantidad,
                             'monto' => $detalle->monto,
                             'cargo' => ($detalle->ficha_cargo->cargo_grado != null) ? $detalle->ficha_cargo->cargo_grado->cargo->descripcion : $detalle->ficha_cargo->cargo->descripcion,
                       ));
                     }
                   }
                   array_push($recibos,$arrayrep);
               }
            }
         }
         return $recibos;
 
     }

}