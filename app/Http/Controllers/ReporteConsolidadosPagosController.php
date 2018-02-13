<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\CicloGrados;
use App\CicloGradoCargos;
use App\FichaInscripciones;
use App\FichaInscripcionCargos;
use App\ReciboDetalles;
use App\FichaTraslados;
use App\Ciclos;
use App\Cargos;
use Excel;
use Hashids;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;
class ReporteConsolidadosPagosController extends Controller
{
    protected $message = "";
	protected $result = false;
	protected $statusCode = 200;
	protected $records = array();


	public function reporteExcel(Request $request){
		$arrayconsolidados = $this->filtrarReporte($request);

		Excel::create("Reporte consolidado de pagos", function($excel) use ($arrayconsolidados) {
     
                $excel->sheet('Consolidado', function($sheet) use ($arrayconsolidados)  {
                    $sheet->loadView('layouts.reportes.consolidado_pago.excelreporte', array('consolidado' => $arrayconsolidados));
                });
        })->export('xls');
	}

	public function consultaConsolidado(Request $request){
		try {
			  $arrayconsolidados = array();
			  $arrayconsolidados = $this->filtrarReporte($request); //$this->PaginarColecciones($request,$this->filtrarReporte($request));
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


    public function PaginarColecciones($request,$colleccion){
		$page =  (!empty($request['page']) ? $request['page'] : 1);
		$perPage = 5; //numero de pagina
		$offset = ($page * $perPage) - $perPage; 

		return new LengthAwarePaginator(
			array_slice($colleccion, $offset, $perPage, true), 
			count($colleccion),
			$perPage, 
			$page, 
			['path' => $request->url(), 'query' => $request->query()] 
		);
	}

	public function filtrarReporte(Request $request){
		$arraydatos= array();
		$ciclo =  ($request->ciclo === 0 || empty($request->ciclo)) ? 0 : Hashids::decode($request->ciclo)[0];       
	    $grado = ($request->grado === 0 || empty($request->grado)) ? 0 : Hashids::decode($request->grado)[0];
	    $nivel = ($request->nivel === 0 || empty($request->nivel)) ?  0 : $request->nivel;

	    $cargos = (empty($request->cargo) || count($request->cargo) <= 0) ? 0 : $request->cargo; 


		$array_datos_mostrar = array(
			'fecha_inscripcion' => (!empty($request->check_fecha_inscripcion) && $request->check_fecha_inscripcion == 1) ? true : false,
			'nombres' => (!empty($request->check_nombre) && $request->check_nombre == 1) ? true : false,
			'fecha_nacimiento'  => (!empty($request->check_fecha_nacimiento) && $request->check_fecha_nacimiento == 1) ? true : false,
			'edad'		=> (!empty($request->check_edad) && $request->check_edad == 1) ? true : false,
			'sexo'				=> (!empty($request->check_sexo) && $request->check_sexo == 1) ? true : false,

			'seccion'			=> (!empty($request->check_seccion) && $request->check_seccion == 1) ? true : false,
			'telefono'			=> (!empty($request->check_telefono) && $request->check_telefono == 1) ? true : false,
			'encargado'			=> (!empty($request->check_encargado) && $request->check_encargado == 1) ? true : false,
			'direccion'			=> (!empty($request->check_direccion) && $request->check_direccion == 1) ? true : false
		);	
	    if($ciclo == 0 && $grado == 0 && $nivel == 0){
		 		//$arraydatos =  $this->FiltrarTodosLosConsolidados($notas);
	    }
	    else if($ciclo != 0 && $grado == 0 && $nivel == 0){
				//$arraydatos =  $this->FiltrarSoloXCiclo($ciclo,$notas);
	    }
	    else if($ciclo != 0 && $grado != 0){
				$arraydatos =  $this->FiltrarSoloXGrado($grado,$cargos,$array_datos_mostrar);
	    }
		else if($ciclo == 0 && $grado==0 && $nivel != 0){
				//$arraydatos =  $this->FiltrarSoloXNivel($nivel,$notas);
		}
		else if($ciclo != 0 && $grado == 0 && $nivel != 0){
				//$arraydatos =  $this->FiltrarConCicloYNivel($ciclo,$nivel,$notas);
		}
		return $arraydatos;
	}

	public function filtrarSoloXGrado($idgrado,$cargos,$datos_mostrar){
  		$moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
		$array_consolidados = array();
		$array_cargosgrados = array();
		$array_estudiantes  = array();
		$grado = CicloGrados::with('ciclo','grado','seccion','reportecargosconsolidadosfichaestudiantes')->find($idgrado);


        $inscripcion =  Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 AND nivel_aplica ',[$grado->grado->nivel])->first();

		$cargosGrado = CicloGradoCargos::with('cargo')->whereRaw('estado = 1 AND (ciclo_id = ? AND grado_id = ?)',[$grado->ciclo->id,$grado->grado->id])->get();
		
		if(count($inscripcion) > 0){
			foreach ($cargos as  $cargo) {
				if($cargo == $inscripcion->id){
					array_unshift($array_cargosgrados, array(
						'id'          => $inscripcion->id,
						'descripcion' => $inscripcion->descripcion,
						'mes_pago'    => $inscripcion->mes_pago,
						'tipo_cargo'  => $inscripcion->tipo_cargo,
						'es_cargo'  => $inscripcion->es_cargo,
					));
					break;
				}
			}
		}

		if(count($cargosGrado) > 0){
			foreach ($cargosGrado as $key => $value) {
				if($cargos != 0){
					foreach ($cargos as  $cargo) {
						if($cargo == $value->id){
							array_push($array_cargosgrados, array(
								'id'          => $value->cargo->id,
								'descripcion' => $value->cargo->descripcion,
								'mes_pago'    => $value->cargo->mes_pago,
								'tipo_cargo'  => $value->cargo->tipo_cargo,
								'es_cargo'  => $value->cargo->es_cargo,
							));
						}
					}
				}
			}
		}

		if(count($grado->reportecargosconsolidadosfichaestudiantes) > 0){
			foreach ($grado->reportecargosconsolidadosfichaestudiantes as $key => $ficha) {
				if($ficha->estado == 1){
					$array_pagos        = array();
                    $fichaparaverificartraslado = $ficha->id;
                    do{

                    	$pagosConFactura = FichaInscripcionCargos::whereRaw('ficha_inscripcion_id = ?',[$fichaparaverificartraslado])->get();

                    	if(count($pagosConFactura) > 0){
							foreach ($pagosConFactura as  $value) {
								$cargo = (!empty($value->cargo_grado) ? $value->cargo_grado->cargo : $value->cargo);
								$sepago =  ReciboDetalles::with('recibo')->where('ficha_inscripcion_cargo_id',$value->id)->where('estado',1)->first();
								if(!in_array(array('id' => $cargo->id),$array_pagos,true)){
									foreach ($array_cargosgrados as  $cargoGrado) {
										if($cargoGrado["id"] == $cargo->id || ($cargoGrado["descripcion"] == $cargo->descripcion && $cargoGrado["mes_pago"] == $cargo->mes_pago && $cargoGrado["tipo_cargo"] == $cargo->tipo_cargo && $cargoGrado["es_cargo"] == $cargo->es_cargo)){
												array_push($array_pagos,array(
														'id'		  => $cargo->id,
														'descripcion' => $cargo->descripcion,
														'mes_pago'    => $cargo->mes_pago,
														'tipo_cargo'  => $cargo->tipo_cargo,
														'pagado'	  => !empty($sepago),
														'recibo'	  => array(
															'no_recibo'	  => (!empty($sepago) ? $sepago->recibo->no_recibo : ''),
															'monto'		  => (!empty($sepago) ? $moneda->formatCurrency($sepago->monto, 'GTQ') : '')	
														)
												));

												break;
										}
									}
								}
								/*if($cargo->tipo_cargo  == 2){
									array_unshift($array_pagos,array(
										'id'		  => $cargo->id,
										'descripcion' => $cargo->descripcion,
										'mes_pago'    => $cargo->mes_pago,
										'tipo_cargo'  => $cargo->tipo_cargo,
										'pagado'	  => !empty($sepago),
										'recibo'	  => array(
											'no_recibo'	  => (!empty($sepago) ? $sepago->recibo->no_recibo : ''),
											'monto'		  => (!empty($sepago) ? $moneda->formatCurrency($sepago->monto, 'GTQ') : '')	
										)
									));
								}else{
									array_push($array_pagos,array(
										'id'		  => $cargo->id,
										'descripcion' => $cargo->descripcion,
										'mes_pago'    => $cargo->mes_pago,
										'tipo_cargo'  => $cargo->tipo_cargo,
										'pagado'	  => !empty($sepago),
										'recibo'	  => array(
											'no_recibo'	  => (!empty($sepago) ? $sepago->recibo->no_recibo : ''),
											'monto'		  => (!empty($sepago) ? $moneda->formatCurrency($sepago->monto, 'GTQ') : '')	
										)
									));
								}*/
							}
                    	}

	                    $tienefichatraslado = FichaTraslados::where('ficha_inscripcion_id_destino',$fichaparaverificartraslado)->first();
	                    if(count($tienefichatraslado)>0){
	     
	                        $fichaparaverificartraslado = $tienefichatraslado->ficha_inscripcion_id_origen;
	                        $existefichatraslado = true;
	                    }else{
	                        $existefichatraslado = false;
	                    }
	                }while($existefichatraslado);
	                array_push($array_estudiantes,array(
						'fecha_inscripcion' =>  Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->format('d-m-Y'),
						'nombres' => $ficha->estudiante->nombre_completo,
						'fecha_nacimiento' => Carbon::createFromFormat('Y-m-d', $ficha->estudiante->fecha_nacimiento)->format('d-m-Y'),
						'edad'    => $ficha->estudiante->edad,
						'sexo'	  => ($ficha->estudiante->genero === 0 ? "F" : "M"),
						'seccion' => $grado->seccion->letra,
						'telefono' => $ficha->estudiante->telefonos,
						'encargado' => $ficha->estudiante->encargado->nombre_completo,
						'direccion' => $ficha->estudiante->direccion,
						'cargos' => $array_pagos
					));


	                /*if(count($inscripcion_pagada_fichaActual) > 0 || count($inscripcion_pagada_fichaTraslado) >0 ){
	                    $inscripcion_pagada = true; 

	                }
					if(count($ficha->cargost) > 0){

						foreach ($ficha->cargost as $key => $value) {
							if($cargos != 0){
								foreach ($cargos as  $cargo) {
									if($cargo == ($value->ciclo_grado_cargo_id || $cargo == $value->cargo_id)){
										$cargo = (!empty($value->cargo_grado) ? $value->cargo_grado->cargo : $value->cargo);
										$sepago =  ReciboDetalles::with('recibo')->where('ficha_inscripcion_cargo_id',$value->id)->where('estado',1)->first();
										if($cargo->tipo_cargo  == 2 && $cargo->tipo_cargo){
											array_unshift($array_pagos,array(
												'descripcion' => $cargo->descripcion,
												'pagado'	  => !empty($sepago),
												'recibo'	  => array(
													'no_recibo'	  => (!empty($sepago) ? $sepago->recibo->no_recibo : ''),
													'monto'		  => (!empty($sepago) ? $moneda->formatCurrency($sepago->monto, 'GTQ') : '')	
												)
											));
										}else{
											array_push($array_pagos,array(
												'descripcion' => $cargo->descripcion,
												'pagado'	  => !empty($sepago),
												'recibo'	  => array(
													'no_recibo'	  => (!empty($sepago) ? $sepago->recibo->no_recibo : ''),
													'monto'		  => (!empty($sepago) ? $moneda->formatCurrency($sepago->monto, 'GTQ') : '')	
												)
											));
										}
									}
								}
							}
						}
					}

					array_push($array_estudiantes,array(
						'fecha_inscripcion' =>  Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->format('d-m-Y'),
						'nombres' => $ficha->estudiante->nombre_completo,
						'fecha_nacimiento' => Carbon::createFromFormat('Y-m-d', $ficha->estudiante->fecha_nacimiento)->format('d-m-Y'),
						'edad'    => $ficha->estudiante->edad,
						'sexo'	  => ($ficha->estudiante->genero === 0 ? "F" : "M"),
						'seccion' => $grado->seccion->letra,
						'telefono' => $ficha->estudiante->telefonos,
						'encargado' => $ficha->estudiante->encargado->nombre_completo,
						'direccion' => $ficha->estudiante->direccion,
						'cargos' => $array_pagos
					));*/
				}
			}
		}


		if(count($array_estudiantes) > 0){
		   
				$coll = collect($array_estudiantes)->sortBy('nombres');
				$collectestudiantes = $coll->values()->all();

		   $arraygrados = array('nombre'=> $grado->grado->nombre ." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel." ".$grado->ciclo->ciclo, 
							'cargos' => $array_cargosgrados,'datos_mostrar' => $datos_mostrar,'estudiantes' => $collectestudiantes);

		   $array_consolidados = $arraygrados;
			//array_push($array_consolidados,$arraygrados);

		}
		return $array_consolidados;
	}
    
}
