<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\repositories\RecuperacionesRepository;
use App\Cursos;
use App\CicloGrados;
use App\DocenteCursos;
use App\FichaInscripciones;
use App\Notas;
use Hashids;
use Validator;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Collection;

use App\Http\Requests\AsignarRecuperacionesRequest;
class RecuperacionesController extends Controller
{
	protected $statusCode = 200;
    protected $message = "";
    protected $result = false;
    protected $records = array();
	protected $repositoryRecuperacion;

	protected $mensaje_error = '';


    public function __construct(RecuperacionesRepository $repositoryRecuperacion){
			$this->repositoryRecuperacion = $repositoryRecuperacion;
	}

	public function studentsReproachCourse($id){
		try {
			$idDocenteCurso = Hashids::decode($id)[0];

			$registro = new \stdClass;
			$minCursosPerder = 0;
			$recuperacion = new Collection();
			$perdieron = new Collection();
			$closedNotas = new Collection();
			$btnEnableInNotasRecuperacion = $btnSaveNotasRecuperacion = $btnCoursesReproach = "";

			$docenteCurso = DocenteCursos::with(['ciclogrado' => function($cicloGrado) use (&$minCursosPerder){
				$minCursosPerder = $cicloGrado->first()->grado->min_cursos_perder;
			}, 'docente', 'curso', 'studentsReproach' => function ($notas) use ($recuperacion, $perdieron, &$minCursosPerder, $closedNotas, &$btnCoursesReproach) {
				$notas->each(function (Notas $nota) use ($recuperacion, $perdieron, &$minCursosPerder, $closedNotas, &$btnCoursesReproach) {
					
					$coursesLostByFicha = Notas::coursesLostByFicha($nota->ficha_inscripcion_id); 
					
					$btnCoursesReproach = "<button class='btn btn-warning btn-sm btn-courses-reproach' value='".$nota->fichaestudiante->id_hash."' data-student='".$nota->fichaestudiante->solo_estudiante->nombre_completo."' title='Cursos perdidos: $coursesLostByFicha'><i class='fa fa-eye'></i> Cursos perdidos</button>";
					
					if($minCursosPerder >= $coursesLostByFicha){
						$closedNotas->push($nota->getOriginal('finalizar_ingreso_recuperaciones'));
						$recuperacion->push([
							'id_nota' => $nota->id_hash,
							'ficha_inscripcion_id' => $nota->fichaestudiante->id_hash,
							'carnet' => $nota->fichaestudiante->solo_estudiante->carnet,
							'estudiante' => $nota->fichaestudiante->solo_estudiante->nombre_completo,
							'cursos_perdidos' => $coursesLostByFicha,
							'nota_recuperacion' => $nota->nota_recuperacion,
							'resultado_recuperacion' => $nota->resultado_recuperacion,
							'fecha_nota_recuperacion' => $nota->fecha_nota_recuperacion,
							'fin_ingreso_recuperaciones' => $nota->finalizar_ingreso_recuperaciones,
							'color' => Notas::color($nota->nota_recuperacion),
							'btn_courses_reproach' => $btnCoursesReproach
						]);
					} else {
						$perdieron->push([
							'id_nota' => $nota->id_hash,
							'ficha_inscripcion_id' => $nota->fichaestudiante->id_hash,
							'carnet' => $nota->fichaestudiante->solo_estudiante->carnet,
							'estudiante' => $nota->fichaestudiante->solo_estudiante->nombre_completo,
							'cursos_perdidos' => $coursesLostByFicha,
							'nota_recuperacion' => $nota->nota_recuperacion,
							'resultado_recuperacion' => $nota->resultado_recuperacion,
							'fecha_nota_recuperacion' => $nota->fecha_nota_recuperacion,
							'fin_ingreso_recuperaciones' => $nota->finalizar_ingreso_recuperaciones,
							'color' => Notas::color($nota->nota_recuperacion),
							'btn_courses_reproach' => $btnCoursesReproach
						]);
					}
					
				});
			}])->find($idDocenteCurso);

			$isClosedInNotas = Notas::closeInNotas($closedNotas->values()->all());
			$isManage = ( DocenteCursos::isTeacherCourse(Auth::user()->id, $docenteCurso->curso_id) || Auth::user()->isAdmin() && !$isClosedInNotas);
			

			$btnEnableInNotasRecuperacion = "<button class='btn btn-info btn-sm' id='btn-enable-notas-recuperacion' title='Agregar notas de recuperación'><i class='fa fa-check'></i> Habilitar</button>";
			
			$btnSaveNotasRecuperacion = "<button class='btn  btn-success btn-sm' id='btn-save-notas-recuperacion' title='Guardar los cambios' style='display: none;'><i class='fa fa-save'></i> Guardar</button>";
			
			if ($docenteCurso) {
				$registro->grado = $docenteCurso->ciclogrado->gradocompleto;
				$registro->min_cursos_perder = $minCursosPerder;
				$registro->curso = $docenteCurso->curso->nombre;
				$registro->teacher = $docenteCurso->docente->nombre_completo;
				$registro->manage = $isManage;
				$registro->is_close_added_notas = $isClosedInNotas;
				$registro->btn_enable_inputs = $isManage ? $btnEnableInNotasRecuperacion : "";
				$registro->btn_save_notas = $isManage ? $btnSaveNotasRecuperacion : "";
				$registro->recuperacion = $recuperacion->sortBy('estudiante')->values()->all();
				$registro->perdieron = $perdieron->sortBy('estudiante')->values()->all();
			}

			$this->result = get_object_vars($registro) ? true : false;
			$this->message = $this->result ? "Consulta exitosa." : "No hay registros.";
			$this->statusCode = 200;
			$this->records = $registro;
			
		} catch (\Exception $e) {
			$this->result = false;
			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.';
			$this->statusCode = 500;
		}
		finally{
			$response = [
				'result' => $this->result,
				'message' => $this->message,
				'records' => $this->records
			];

			return response()->json($response,$this->statusCode);
		}
	}

	public function coursesReproachByStudent($enrollment){
		try {

			$idEnrollment = Hashids::decode($enrollment)[0];

			$cursos = Notas::coursesReproachByStudent($idEnrollment);
			
			$this->result = $cursos->count() > 0 ? true : false;
			$this->message = $this->result ? "¡Cursos perdidos!" : "No se encontro ningún curso perdido";
			$this->records = $cursos;
			$this->statusCode = 200;
			
		} catch (\Exception $e) {
			$this->result = false;
			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.';
			$this->statusCode = 500;
		}
		finally{
			$response = [
				'result' => $this->result,
				'message' => $this->message,
				'records' => $this->records
			];

			return response()->json($response,$this->statusCode);
		}
	}

	public function asignarNotasRecuperaciones(AsignarRecuperacionesRequest $request){
		try 
        {
        	\DB::beginTransaction();
			$notas = json_decode($request->notas, true);

			foreach($notas as $nota){
				$validator = Validator::make(collect($nota)->all(), [
					'idnota' => 'required',
					'nota' => 'required|numeric|between:0,100',
				]);

				if ($validator->fails()) {
					$this->mensaje_error = implode(', ',$validator->errors()->all()); 
				}else{
					$idNota = Hashids::decode($nota['idnota'])[0];

					$updateNota = Notas::find($idNota);
					
					$updateNota->nota_recuperacion = $nota['nota'];
					$updateNota->resultado_recuperacion = $nota['nota'] < 60 ? false : true;
					$updateNota->fecha_nota_recuperacion = Carbon::now();
					$updateNota->finalizar_ingreso_recuperaciones = true;
					$updateNota->save();

					if(!$updateNota){
						throw new \Exception("Ocurrio un error almacenando las notas.");
					}
				}
			}

			\DB::commit();
			$this->message = "Notas asignadas correctamente";
			$this->result = true;
			$this->statusCode = 200;
			
         } 
        catch (\Exception $e) 
        {
        	\DB::rollback();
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

    public function FinalizarRecuperacionXId($id){
		try {
			\DB::beginTransaction();

			$updateNotas = Notas::find($id)->update([
				'finalizar_ingreso_recuperaciones' => 1,
			]);

			if($updateNotas){
				\DB::commit();
				$this->result = true;
				$this->message = "Se finalizo el ingreso de recuperacion exitosamente!";
				$this->statusCode = 200;
			}else{
				\DB::rollback();
				$this->result = false;
				$this->message = "No se pudo finalizar la recuperación";
				$this->statusCode = 200;
			}


			
		} catch (\Exception $e) {
			\DB::rollback();
			$this->result = false;
			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.';
			$this->statusCode = 500;
		}
		finally{
			$response = [
				'result' => $this->result,
				'message' => $this->message,
				'records' => $this->records
			];

			return response()->json($response,$this->statusCode);
		}



    }




 




}
