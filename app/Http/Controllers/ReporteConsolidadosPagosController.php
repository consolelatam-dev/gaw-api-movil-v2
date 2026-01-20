<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\CicloGrados;
use App\CicloGradoCargos;
use App\FichaInscripcionCargos;
use App\ReciboDetalles;
use App\FichaTraslados;
use App\Cargos;
use Excel;
use Hashids;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class ReporteConsolidadosPagosController extends Controller
{
	protected $message = "";
	protected $result = false;
	protected $statusCode = 200;
	protected $records = array();


	public function reporteExcel(Request $request)
	{
		$arrayconsolidados = $this->filtrarReporte($request);

		Excel::create("Reporte consolidado de pagos", function ($excel) use ($arrayconsolidados) {

			$excel->sheet('Consolidado', function ($sheet) use ($arrayconsolidados) {
				$sheet->loadView('layouts.reportes.consolidado_pago.excelreporte', array('consolidado' => $arrayconsolidados));
			});
		})->export('xls');
	}

	public function consultaConsolidado(Request $request)
	{
		try {
			$arrayconsolidados = array();
			$arrayconsolidados = $this->filtrarReporte($request);
			if (count($arrayconsolidados) > 0) {
				$this->message = "registros consultados correctamente";
				$this->result = true;
				$this->statusCode = 200;
				$this->records = $arrayconsolidados;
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




	public function filtrarReporte(Request $request)
	{


		$idGrado = Hashids::decode($request->grado)[0];
		$cargos = (empty($request->cargo) || count($request->cargo) <= 0) ? 0 : $request->cargo;
		$data = array();

		$datosEstudiante = array(
			'fecha_inscripcion' => $request->has('fecha_inscripcion') ? true : false,
			'nombres' 			=> $request->has('nombre') ? true : false,
			'fecha_nacimiento'  => $request->has('fecha_nacimiento') ? true : false,
			'edad'				=> $request->has('edad') ? true : false,
			'sexo'				=> $request->has('sexo') ? true : false,
			'seccion'			=> $request->has('seccion') ? true : false,
			'telefono'			=> $request->has('telefono') ? true : false,
			'encargado'			=> $request->has('encargado') ? true : false,
			'telefono_encargado' => $request->has('telefono_encargado') ? true : false,
			'direccion'			=> $request->has('direccion') ? true : false
		);

		$data =  $this->filtrar($idGrado, $cargos, $datosEstudiante);
		return $data;
	}

	public function filtrar($idgrado, $cargos, $datos_mostrar)
	{
		$moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
		$arrayConsolidados = array();
		$arrayCargosGrado = array();
		$arrayEstudiantes  = array();

		$grado = CicloGrados::with('ciclo', 'grado', 'seccion', 'cargosestudiante')->find($idgrado);

		$inscripcion =  Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 AND nivel_aplica = ?', [$grado->grado->nivel])->get();

		$otros =  Cargos::whereRaw('tipo_cargo = 0  AND activo = 1 AND nivel_aplica = ?', [$grado->grado->nivel])->get();

		$cargosGrado = CicloGradoCargos::with('cargo')->whereRaw('estado = 1 AND (ciclo_id = ? AND grado_id = ?)', [$grado->ciclo->id, $grado->grado->id])->get();

		if (count($cargosGrado) > 0) {
			foreach ($cargosGrado as $value) {
				if ($cargos != 0) {
					foreach ($cargos as  $cargo) {
						if ($cargo == $value->id) {
							$collectCargos = collect($arrayCargosGrado);
							if (!($collectCargos->contains('id', $value->cargo->id))) {
								array_push($arrayCargosGrado, array(
									'id'          => $value->cargo->id,
									'descripcion' => $value->cargo->descripcion,
									'mes_pago'    => $value->cargo->mes_pago,
									'tipo_cargo'  => $value->cargo->tipo_cargo,
									'es_cargo'  => $value->cargo->es_cargo,
									'pagado'	  => false,
									'encabezado'  => true
								));
							}
						}
					}
				}
			}
		}

		if ($inscripcion) {
			foreach ($cargos as  $cargo) {
				foreach ($inscripcion as $ins) {
					if ($cargo == $ins->id) {
						$collectCargos = collect($arrayCargosGrado);
						if (!($collectCargos->contains('id', $ins->id))) {
							array_push($arrayCargosGrado, array(
								'id'          	=> $ins->id,
								'descripcion' 	=> $ins->descripcion,
								'mes_pago'    	=> $ins->mes_pago,
								'tipo_cargo'  	=> $ins->tipo_cargo,
								'es_cargo'		=> $ins->es_cargo,
								'pagado'	  => false,
								'encabezado'  => true
							));
						}
						break;
					}
				}
			}
		}

		if ($otros) {
			foreach ($cargos as  $cargo) {
				foreach ($otros as $otro) {
					if ($cargo == $otro->id) {
						$collectCargos = collect($arrayCargosGrado);
						if (!($collectCargos->contains('id', $otro->id))) {
							array_push($arrayCargosGrado, array(
								'id'          	=> $otro->id,
								'descripcion' 	=> $otro->descripcion,
								'mes_pago'    	=> $otro->mes_pago,
								'tipo_cargo'  	=> $otro->tipo_cargo,
								'es_cargo'		=> $otro->es_cargo,
								'pagado'	  => false,
								'encabezado'  => true
							));
						}
						break;
					}
				}
			}
		}


		if (count($grado->cargosestudiante) > 0) {
			foreach ($grado->cargosestudiante as  $ficha) {

				if ($ficha->estado == 1) {
					$arrayPagos        = array();
					$fichaparaverificartraslado = $ficha->id;
					do {
						$pagosConFactura = FichaInscripcionCargos::whereRaw('ficha_inscripcion_id = ?', [$fichaparaverificartraslado])->get();
						if (count($pagosConFactura) > 0) {
							foreach ($pagosConFactura as  $value) {
								$cargo = (!empty($value->cargo_grado) ? $value->cargo_grado->cargo : $value->cargo);
								$reciboDetalles = ReciboDetalles::with('recibo')->where('ficha_inscripcion_cargo_id', $value->id)->where('estado', 1)->get();
								foreach($reciboDetalles as $reciboDetalle){
									$sepago = $reciboDetalle;
										array_push($arrayPagos, array(
										'id'		  => $cargo->id,
										'id_recibo'   => $sepago->recibo->id,
										'id_recibo_detalle' => $reciboDetalle->id,
										'descripcion' => $cargo->descripcion,
										'mes_pago'    => $cargo->mes_pago,
										'tipo_cargo'  => $cargo->tipo_cargo,
										'es_promocion' => $cargo->es_promocion,
										'pagado'	  => !empty($sepago),
										'encabezado' => false,
										'recibo'	  => array(
											'no_recibo'	  => (!empty($sepago) ? $sepago->recibo->no_recibo : ''),
											'monto'		  => (!empty($sepago) ? $moneda->formatCurrency($sepago->monto, 'GTQ') : ''),
											'mora_aplicada' => (!empty($sepago) ? $sepago->mora_aplicada : false),
											'monto_mora' => (!empty($sepago) ? $moneda->formatCurrency($sepago->monto_mora, 'GTQ') : ''),
											'fecha'	 	  => (!empty($sepago) ? Carbon::createFromFormat('Y-m-d H:i:s', $sepago->recibo->created_at)->format('d/m/Y') : '')
										)
									));

								}
							}
						}

						$tienefichatraslado = FichaTraslados::where('ficha_inscripcion_id_destino', $fichaparaverificartraslado)->first();
						if (count($tienefichatraslado) > 0) {

							$fichaparaverificartraslado = $tienefichatraslado->ficha_inscripcion_id_origen;
							$existefichatraslado = true;
						} else {
							$existefichatraslado = false;
						}
					} while ($existefichatraslado);

					$arreglo_enviar = array();

					foreach ($arrayCargosGrado as $cgrad) {
						foreach ($arrayPagos as $arpg) {
							$collectCargos = collect($arreglo_enviar);
							if (($cgrad["id"] == $arpg["id"]) && ($arpg["pagado"])) {
								if (!($collectCargos->contains('id_recibo_detalle', $arpg["id_recibo_detalle"]))) {
									array_push($arreglo_enviar, $arpg);
								}
							} 
						}
					}



					array_push($arrayEstudiantes, array(
						'fecha_inscripcion' =>  Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->format('d-m-Y'),
						'nombres' => $ficha->estudiante->nombre_completo,
						'fecha_nacimiento' => Carbon::createFromFormat('Y-m-d', $ficha->estudiante->fecha_nacimiento)->format('d-m-Y'),
						'edad'    => $ficha->estudiante->edad,
						'sexo'	  => ($ficha->estudiante->genero === 0 ? "F" : "M"),
						'seccion' => $grado->seccion->letra,
						'telefono' => $ficha->estudiante->telefonos,
						'encargado' => $ficha->estudiante->manager() ? $ficha->estudiante->manager()->nombre_completo : "Sin encargado",
						'telefono_encargado' => $ficha->estudiante->manager() ? $ficha->estudiante->manager()->telefonos : "",
						'direccion' => $ficha->estudiante->direccion,
						'cargos' => $arreglo_enviar
					));
				}
			}
		}
		if (count($arrayEstudiantes) > 0) {

			$coll = collect($arrayEstudiantes)->sortBy('nombres');
			$collectestudiantes = $coll->values()->all();

			$arraygrados = array(
				'nombre' => $grado->gradocompleto,
				'cargos' => $arrayCargosGrado,
				'datos_mostrar' => $datos_mostrar,
				'estudiantes' => $collectestudiantes
			);

			$arrayConsolidados = $arraygrados;
		}
		
		return $arrayConsolidados;
	}
}
