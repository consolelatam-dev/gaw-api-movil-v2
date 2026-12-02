<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hashids;
use Datatables;
use App\Ciclos;
use App\Cargos;
use App\CicloGrados;
use App\CicloGradoCargos;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;

use Carbon\Carbon;
use App\Http\Requests\CicloGradoCargosStoreRequest;

class CicloGradoCargosController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 404;

    public function getCargosxGradoxCiclo(Request $request)
    {


        $grado_id = Hashids::decode($request->grado_id)[0];
        $ciclo_id = Hashids::decode($request->ciclo_id)[0];

        \DB::statement(\DB::raw('set @rownum=0'));
        $query = CicloGradoCargos::with('grado', 'ciclo', 'cargo')->where('grado_id', $grado_id)->where('ciclo_id', $ciclo_id)
            ->select(
                \DB::raw('@rownum := @rownum + 1 AS rownum'),
                'ciclo_grado_cargos.*'
            )->get();

        $datatables  = Datatables::of($query)
            ->addColumn('nivel', function ($nivel) {
                return $this->ConvertirNiveles($nivel->cargo->nivel_aplica);
            })
            ->addColumn('acciones', function ($cicl) {
                $id = Hashids::encode($cicl->id);
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="' . $id . '"><i class="fa fa-pencil"></i></a>';
                $send   = '<a class="btn btn-danger push-5-r push-10 btn-eliminar"  data-idregistro="' . $id . '"><i class="fa fa-times"></i></a>';
                return $editar . $send;
            });

        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum + 1 like ?', ["%{$keyword}%"]);
        }

        return $datatables->make(true);
    }

    public function ObtenerCicloActivoEnCargosXGradoXCiclo()
    {
        try {
            if (Session()->has('ciclosxgradocargoensesion')) {
                $cicloensesion = Session()->get('ciclosxgradocargoensesion');

                $this->message = "Se consulto exitosamente la sesion";
                $this->records = $cicloensesion;
                $this->result = true;
                $this->statusCode = 200;
            } else {

                $this->message = "No existe la sesion";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function store(CicloGradoCargosStoreRequest $request)
    {
        try {
            $ciclo_id = Hashids::decode($request->ciclo_id)[0];
            $grado_id = Hashids::decode($request->grado_id)[0];
            $cargo_id = $request->cargo_id;

            \DB::beginTransaction();
            $existegradosxciclo = CicloGradoCargos::with('grado')->where('ciclo_id', '=', $ciclo_id)
                ->where('ciclo_id', '=', $ciclo_id)
                ->where('grado_id', '=', $grado_id)
                ->where('cargo_id', '=', $cargo_id)
                ->first();
            if ($existegradosxciclo) {
                \DB::rollback();
                $this->message = "Ya existe el pago en el grado.";
                $this->result = false;
                $this->statusCode = 200;
            } else {
                $montocargo = Cargos::find($cargo_id);

                $nuevociclogrados = CicloGradoCargos::create([
                    'ciclo_id' => $ciclo_id,
                    'grado_id' => $grado_id,
                    'cargo_id' => $cargo_id,
                    'monto' => empty($request->monto) ? $montocargo->monto : $request->monto
                ]);
                $ciclogrado = CicloGrados::with('fichasreportexciclo')
                    ->where('ciclo_id', $ciclo_id)
                    ->where('grado_id', $grado_id)
                    ->get();

                $aplicaMoratoria = $nuevociclogrados->cargo->aplicar_moratoria;
                $frecuenciaAplicada = $aplicaMoratoria ? $nuevociclogrados->cargo->frecuencia_moratoria : 1;
                $montoMoraAplicada =  $aplicaMoratoria ? $nuevociclogrados->cargo->monto_frecuencia : 0;

                if (count($ciclogrado) > 0) {
                    foreach ($ciclogrado as $grado) {
                        if (count($grado->fichasreportexciclo) > 0) {
                            $arr = 0;
                            foreach ($grado->fichasreportexciclo as $value) {
                                if ($value->estado == 1) {
                                    $fichapagos = FichaInscripcionCargos::create([
                                        'ficha_inscripcion_id' => $value->id,
                                        'ciclo_grado_cargo_id' => $nuevociclogrados->id,
                                        'cargo_id' => NULL,
                                        'monto' => $nuevociclogrados->monto,
                                        'fecha_limite_pago' => ($nuevociclogrados->ciclo->ciclo . "-" . $nuevociclogrados->cargo->concatMonthAndDayLatePayment()),
                                        'frecuencia_aplicada' => $frecuenciaAplicada,
                                        'monto_mora_aplicada' => $montoMoraAplicada
                                    ]);
                                    if ($fichapagos) {
                                        $arr++;
                                    }
                                }
                            }
                            if ($arr > 0) {
                                \DB::commit();
                                $this->message = "Se registro correctamente al grado y a los estudiantes del grado.";
                                $this->result = true;
                                $this->records = $nuevociclogrados;
                                $this->statusCode = 200;
                            } else {
                                \DB::rollback();
                                $this->message = "No se pudieron asignarle los cargos a los estudiantes.";
                                $this->result = false;
                                $this->statusCode = 200;
                            }
                        } else {
                            if ($nuevociclogrados) {
                                \DB::commit();
                                $this->message = "Se asigno correctamente al grado.";
                                $this->result = true;
                                $this->records = $nuevociclogrados;
                                $this->statusCode = 200;
                            } else {
                                \DB::rollback();
                                $this->message = "No se pudieron asignarle los cargos a los estudiantes.";
                                $this->result = false;
                                $this->statusCode = 200;
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = $e->getMessage();
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            return response()->json(array(
                'message' => $this->message,
                'result'  => $this->result,
                'records' => $this->records
            ), $this->statusCode);
        }
    }


    public function show($id)
    {
        try {
            $registro = CicloGradoCargos::find(Hashids::decode($id))[0];
            if (empty($registro)) {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            } else {
                $this->records = $registro;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            \DB::beginTransaction();

            $iddecodificado = Hashids::decode($id)[0];
            $registro = CicloGradoCargos::find($iddecodificado);

            if ($registro) {
                $registro->update([
                    'monto' => $request->monto
                ]);

                $aplicaMoratoria = $registro->cargo->aplicar_moratoria;
                $frecuenciaAplicada = $aplicaMoratoria ? $registro->cargo->frecuencia_moratoria : 1;
                $montoMoraAplicada =  $aplicaMoratoria ? $registro->cargo->monto_frecuencia : 0;

                $ciclogrado = CicloGrados::with('fichasreportexciclo')
                    ->where('ciclo_id', $registro->ciclo_id)
                    ->where('grado_id', $registro->grado_id)
                    ->get();

                $arrayestudiantes = array();

                if (count($ciclogrado) > 0) {

                    foreach ($ciclogrado as $grado) {
                        if (count($grado->fichasreportexciclo) > 0) {
                            foreach ($grado->fichasreportexciclo as $value) {
                                if ($value->estado == 1) {
                                    $existecargoenestudiatne = FichaInscripcionCargos::where('ficha_inscripcion_id', $value->id)->where('ciclo_grado_cargo_id', $registro->id)->count();

                                    if ($existecargoenestudiatne <= 0) {
                                        $fichapagos = FichaInscripcionCargos::create([
                                            'ficha_inscripcion_id' => $value->id,
                                            'ciclo_grado_cargo_id' => $registro->id,
                                            'cargo_id' => NULL,
                                            'monto' => $registro->monto,
                                            'fecha_limite_pago' => ($registro->ciclo->ciclo . "-" . $registro->cargo->concatMonthAndDayLatePayment()),
                                            'frecuencia_aplicada' => $frecuenciaAplicada,
                                            'monto_mora_aplicada' => $montoMoraAplicada
                                        ]);

                                        array_push($arrayestudiantes, $fichapagos);
                                    }
                                }
                            }
                        }
                    }
                }

                \DB::commit();
                $this->message = "El monto se edito correctamente";
                $this->result = true;
                $this->records = $arrayestudiantes;
                $this->statusCode = 200;
            } else {
                $this->message = "No se pudo editar el cargo.";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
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

    public function destroy($id)
    {
        try {
            \DB::beginTransaction();

            $iddecodificado = Hashids::decode($id)[0];
            $registro = CicloGradoCargos::with('fichainscripcioncargos')->find($iddecodificado);
            if ($registro) {
                if (count($registro->fichainscripcioncargos) > 0) {
                    $this->message = "No se puede eliminar , tiene inscripciones";
                    $this->result = false;
                    $this->statusCode = 200;
                } else {
                    $registro->delete();

                    \DB::commit();
                    $this->message = "Elimninado exitosamente";
                    $this->result = true;
                    $this->statusCode = 200;
                }
            } else {
                throw new \Exception("No existe el registro");
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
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



    public function ConvertirNiveles($nivel)
    {
        switch ($nivel) {
            case 1:
                return "Pre primaria";
                break;
            case 2:
                return "Primaria";
                break;
            case 3:
                return "Basico Matutino";
                break;
            case 4:
                return "Basico Vespertino";
                break;
            case 5:
                return "Diversificado Matutino";
                break;
            case 6:
                return "Diversificado Vespertino";
                break;
            case 7:
                return  "Basico Normal Fin De Semana";
                break;
            case 8:
                return "Diversificado Normal Fin De Semana";
                break;
            case 9:
                return "Basico Por Madurez Fin De Semana";
                break;
            case 10:
                return "Diversificado Por Madurez Fin De Semana";
                break;
            case 11:
                return "Diversificado Jornada Doble";
                break;
            case 12:
                return "Magisterio Bilingüe Jornada Doble";
                break;
        }
    }

    public function obtenerSesionCargosxgrado(Request $request, $id)
    {
        try {
            if ($request->session()->has('cargosxgradoensesion')) {
                $request->session()->forget('cargosxgradoensesion');
            }
            $ciclosgrado = Grados::find(Hashids::decode($id))[0];
            if ($ciclosgrado) {
                $datossecion =  array(
                    'id' => $id,
                    'nombre' => $ciclosgrado->nombre,
                    'nivel' => Hashids::encode($ciclosgrado->nivel)
                );


                $request->session()->put('cargosxgradoensesion', $datossecion);

                if ($request->session()->has('cargosxgradoensesion')) {
                    $this->message = "sesion iniciada correctamente";
                    $this->records = $ciclosgrado;
                    $this->result = true;
                    $this->statusCode = 200;
                } else {
                    throw new \Exception("No se inicio la sesion");
                }
            } else {
                throw new \Exception("No existe el ciclo");
            }
        } catch (Exception $e) {
            $this->message = $e->getMessage();
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response, $this->statusCode);
        }
    }

    public function ConsultarCargosXCicloYGrado(Request $request)
    {
        try {
            $grado_id = $request->grado_id; //Hashids::decode($request->grado_id)[0];
            $ciclo_id = Hashids::decode($request->ciclo_id)[0];
            $ciclogrados = CicloGradoCargos::with('grado', 'ciclo', 'cargo')->where('grado_id', $grado_id)->where('ciclo_id', $ciclo_id)->get();

            if (count($ciclogrados) > 0) {
                $this->records = $ciclogrados;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200;
            } else {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function ConsultarCargosXGrado($idgrado)
    {
        try {
            $grado_id = Hashids::decode($idgrado)[0];

            $grado = CicloGrados::with('grado')->find($grado_id);
            //$ciclogrados = CicloGradoCargos::with('grado','ciclo','cargo')->where('grado_id',$grado_id)->where('ciclo_id',$ciclo_id)->get();

            if (count($grado) > 0) {
                $array_cargos = array();
                $inscripcion =  Cargos::whereRaw('tipo_cargo = 2  AND activo = 1 AND nivel_aplica = ? ', [$grado->grado->nivel])->get();
                
                

                $cargosGrado = CicloGradoCargos::with('cargo')->whereRaw('grado_id = ? AND ciclo_id = ?', [$grado->grado_id, $grado->ciclo_id])->get();
                
                $otros =  Cargos::whereRaw('tipo_cargo = 0  AND activo = 1 AND nivel_aplica = ? ', [$grado->grado->nivel])->get();

                if (count($inscripcion) > 0) {
                    foreach ($inscripcion as $value) {
                        array_push($array_cargos, array(
                            'id'            => $value->id,
                            'descripcion'   => $value->descripcion,
                            'mes_pago'      => $value->mes_pago,
                            'tipo_cargo'    => $value->tipo_cargo,
                        ));
                    }
                }

                if (count($cargosGrado) > 0) {
                    foreach ($cargosGrado as $key => $value) {
                        array_push($array_cargos, array(
                            'id'          => $value->id,
                            'descripcion' => $value->cargo->descripcion,
                            'mes_pago'    => $value->cargo->mes_pago,
                            'tipo_cargo'  => $value->cargo->tipo_cargo
                        ));
                    }
                }

                if (count($otros) > 0) {
                    foreach ($otros as $value) {
                        array_push($array_cargos, array(
                            'id'            => $value->id,
                            'descripcion'   => $value->descripcion,
                            'mes_pago'      => $value->mes_pago,
                            'tipo_cargo'    => $value->tipo_cargo,
                        ));
                    }
                }

                if (count($array_cargos) > 0) {
                    $this->result     = true;
                    $this->message    = "Los registros se obtuvieron exitosamente!";
                    $this->records    = $array_cargos;
                    $this->statusCode = 200;
                } else {
                    $this->result     = false;
                    $this->message    = "No se econtraron registros";
                    $this->statusCode = 200;
                }
            } else {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }


    public function CambiarMontosXCicloGrado(Request $request)
    {

        try {
            \DB::beginTransaction();
            $idciclogrado = $request->idciclogrados;
            $datos = json_decode($request->modificaciones, true);


            $fichas = FichaInscripciones::with('cargos')->where('ciclo_grado_id', $idciclogrado)->get();
            if (count($fichas) > 0) {
                $arraycomparativo = [];
                foreach ($fichas as $key => $value) {
                    if ($value->es_becado == 0) {
                        foreach ($datos as $ediciondato) {
                            foreach ($value->cargos as $cargoestudiante) {
                                if ($cargoestudiante->ciclo_grado_cargo_id === $ediciondato['ciclo_grado_cargo_id']) {
                                    $editarcargo = FichaInscripcionCargos::find($cargoestudiante->id)->update([
                                        'monto' => $ediciondato['monto']
                                    ]);
                                    if ($editarcargo) {
                                        array_push($arraycomparativo, $editarcargo);
                                    }
                                    break;
                                }
                            }
                        }
                    }
                }

                if (count($arraycomparativo) > 0) {
                    \DB::commit();
                    $this->message = "se editaron exitosamente los montos en los alumnos!";
                    $this->result = true;
                    $this->records = $fichas;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->message = "No se pudieron hacer los cambios!";
                    $this->result = false;
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->message = "El grado no tiene alumnos aun, puede que le interese cambiar directamente cargos del grado.";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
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
}
