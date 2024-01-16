<?php

namespace App\Http\Controllers;

use App\CicloGrados;
use App\Ciclos;
use App\FichaInscripciones;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Notas;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class DashboardMobileController extends Controller
{
    private $message;
    private $result;
    private $records;
    private $statusCode;

    public function notas() {
        try {
            $cycle = Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail();
            $semester = 1;
            $user = Auth::user();
            $records = [];

            if($cycle) {
                $grados = CicloGrados::with('grado')
                    ->where('ciclo_id', $cycle->id)
                    ->get();
                $datosgrado = array();
                $ficha = array();

                foreach ($grados as $grado) {
                    $estudiantesActivos = FichaInscripciones::with('cargost')
                        ->whereRaw(
                            'ciclo_grado_id = ? AND estado = ? AND estudiante_id = ?',
                            [$grado->id, 1, $user->id]
                        )->first();
    
                    if ($estudiantesActivos) {
                        $datosgrado = $grado;
                        $ficha = $estudiantesActivos;
                        break;
                    }
                }

                if ($ficha) {
                    $consultanotas = Notas::with('docentecurso','fichaestudiante')
                        ->where('ficha_inscripcion_id', $ficha['id'])->get();
    
                    $notas = array();
                    
                    if(!empty($consultanotas) && count($consultanotas) > 0){        
                        foreach ($consultanotas as  $nota){
                            if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $semester){
                                $nota1 = (is_null($nota->nota1) ? 0  : $nota->nota1);
                                $nota2 = (is_null($nota->nota2) ? 0  : $nota->nota2);
                                $nota3 = (is_null($nota->nota3) ? 0  : $nota->nota3);
                                $nota4 = (is_null($nota->nota4) ? 0  : $nota->nota4);

                                array_push($notas, array(
                                        'curso' => $nota->docentecurso->curso->nombre,
                                        'docente' => ( !empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),                                 
                                        'nota1' => $nota1, 
                                        'nota2' => $nota2, 
                                        'nota3' => $nota3, 
                                        'nota4' => $nota4,
                                        'promedio' => (($nota1 + $nota2 + $nota3 + $nota4) / $datosgrado['grado']['cantidad_ingreso_notas']), 
                                    )
                                );
                            }
                        }
                    }

                    $records =  array(
                        'grado' => $datosgrado['gradocompleto'],
                        'grado_nivel' => $datosgrado['grado']['nivel'],
                        'gradoes_semestral' => $datosgrado['grado']['es_semestral'],
                        'cantidad_ingreso_notas' => $datosgrado['grado']['cantidad_ingreso_notas'],
                        'carnet' => (is_null(Auth::user()->carnet) ? "N/T" : Auth::user()->carnet),
                        'notas' => $notas,
                        'redondear_notas' => Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? 1 : 0,
                        'solvente' => $this->estaSolvente($cycle, $user),
                    );

                    $this->statusCode = 200;
                    $this->result = true;
                    $this->message = 'notas';
                    $this->records = $records;
                } else {
                    $this->statusCode = 400;
                    $this->result = false;
                    $this->message = 'Ha ocurrido un error al obtener la ficha del estudiante';
                    $this->records = $records;
                }
            } else {
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Ha ocurrido un error al obtener el ciclo';
                $this->records = $records;
            }
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records    = [];
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function solvencia() {
        try {
            $ciclo = Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail();
            $user = Auth::user();
            $solvencia = [];    

            if($ciclo) {
                $grados = CicloGrados::with('grado')->where('ciclo_id', $ciclo->id)->get();
                $datosgrado = array();
                $ficha = array();

                foreach ($grados as $grado) {
                    $estudiantesActivos = FichaInscripciones::with('cargost')
                        ->whereRaw(
                            'ciclo_grado_id = ? AND estado = ? AND estudiante_id = ?',
                            [$grado->id, 1, $user->id]
                        )->first();
    
                    if($estudiantesActivos) {
                        $datosgrado = $grado;
                        $ficha = $estudiantesActivos;
                        break;
                    }
                }

                if($ficha) {
                    $cargosestudiante = new Collection();
   
                    if(count($ficha["cargost"]) > 0){
                        foreach ($ficha["cargost"] as $pago) {
                            $cargo = !is_null($pago->cargo) ? $pago->cargo : $pago->cargo_grado->cargo;
                            $array = [
                                'estado' => $pago->estado,
                                'descripcion' => $cargo->descripcion,
                                'mes_pago' => $cargo->mes_pago,
                                'tipo_cargo' => $cargo->tipo_cargo,
                            ];
                            $cargosestudiante->push($array);
                        }
                    }

                    $solvencia = array(
                        'grado' => $datosgrado['gradocompleto'],
                        'carnet' => (is_null(Auth::user()->carnet) ? "N/T" : Auth::user()->carnet),
                        'cargos' => $cargosestudiante->sortBy('mes_pago')->values()->all(),
                    );

                    $this->statusCode = 200;
                    $this->result = true;
                    $this->message = 'solvencia';
                    $this->records = $solvencia;
                } else {
                    $this->statusCode = 400;
                    $this->result = false;
                    $this->message = 'Ha ocurrido un error al obtener la ficha del estudiante';
                    $this->records = [];
                }
            } else {
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Ha ocurrido un error al obtener el ciclo del estudiante';
                $this->records = [];
            }
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records    = [];
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    private function estaSolvente($ciclo, $user) {
        try {
            if(!$ciclo) return false;

            $grados = CicloGrados::with('grado')->where('ciclo_id', $ciclo->id)->get();
            $ficha = array();

            foreach ($grados as $grado) {
                $estudiantesActivos = FichaInscripciones::with('cargost')
                    ->whereRaw(
                        'ciclo_grado_id = ? AND estado = ? AND estudiante_id = ?',
                        [$grado->id, 1, $user->id]
                    )->first();

                if($estudiantesActivos) {
                    $ficha = $estudiantesActivos;
                    break;
                }
            }

            if(!$ficha) return false;

            $cargosestudiante = new Collection();

            if(count($ficha["cargost"]) <= 0) return false;

            foreach ($ficha["cargost"] as $pago) {
                $cargo = !is_null($pago->cargo) ? $pago->cargo : $pago->cargo_grado->cargo;
                $array = [
                    'estado' => $pago->estado,
                    'descripcion' => $cargo->descripcion,
                    'mes_pago' => $cargo->mes_pago,
                    'tipo_cargo' => $cargo->tipo_cargo,
                ];
                $cargosestudiante->push($array);
            }
            
            $cargosEstudianteOrdenados = $cargosestudiante->sortBy('mes_pago')->values()->all();

            foreach ($cargosEstudianteOrdenados as $cargoEstudiante) {
                if($cargoEstudiante['mes_pago'] == Carbon::now()->month &&
                 $cargoEstudiante['tipo_cargo'] == 1 &&
                 $cargoEstudiante['estado'] == 1
                ) {
                    return true;
                }
            }

            return false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
