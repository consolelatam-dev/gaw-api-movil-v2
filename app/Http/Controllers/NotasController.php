<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notas;
use App\DocenteCursos;
use App\CicloGrados;
use Hashids;
use Excel;
use Auth;
use Illuminate\Support\Collection;
use App\Http\Requests\AsignarNotasRequest;
use App\Http\Requests\FinIngresoNotasRequest;
use Carbon\Carbon;

class NotasController extends Controller
{
	private $message = '';
	private $result = false;
	private $records = array();
	private $statusCode = 500;

	public function FormatoExcelNotas($iddocentecurso)
	{
		$notas = array();
		$id = Hashids::decode($iddocentecurso)[0];
		$consulta = Notas::with('fichaestudiante')->where('docente_curso_id', $id)->get();

		if ($consulta->count() > 0) {
			foreach ($consulta as $key => $value) {
				if ($value->fichaestudiante->estado == 1) {
					$estudiante = $value->fichaestudiante->solo_estudiante;

					if ($value->fichaestudiante->ciclogrado_reporte->grado->nivel != 9 && $value->fichaestudiante->ciclogrado_reporte->grado->nivel != 10 && $value->fichaestudiante->ciclogrado_reporte->grado->es_semestral == 0) {
						array_push($notas, array(
							//'ficha_inscripcion_id' => Hashids::encode($value->fichaestudiante->id),
							'nombresestudiante' => $estudiante->first_name . " " . $estudiante->last_name,
							//'carnetestudiante' => $value->fichaestudiante->carnet,
							'nota1' => ($value->nota1 == NULL || $value->nota1 == " ") ? "0" : $value->nota1,
							'nota2' => ($value->nota2 == NULL || $value->nota2 == " ") ? "0" : $value->nota2,
							'nota3' => ($value->nota3 == NULL || $value->nota3 == " ") ? "0" : $value->nota3,
							'nota4' => ($value->nota4 == NULL || $value->nota4 == " ") ? "0" : $value->nota4
						));
					} else if ($value->fichaestudiante->ciclogrado_reporte->grado->nivel == 9 || $value->fichaestudiante->ciclogrado_reporte->grado->nivel == 10 && $value->fichaestudiante->ciclogrado_reporte->grado->es_semestral == 1) {
						array_push($notas, array(
							//'ficha_inscripcion_id' => Hashids::encode($value->fichaestudiante->id),
							'nombresestudiante' => $estudiante->first_name . " " . $estudiante->last_name,
							//'carnetestudiante' => $value->fichaestudiante->carnet,
							'nota1' => ($value->nota1 == NULL || $value->nota1 == " ") ? "0" : $value->nota1,
							'nota2' => ($value->nota2 == NULL || $value->nota2 == " ") ? "0" : $value->nota2,
						));
					}
				}
			}


			Excel::create('formatonotas', function ($excel) use ($notas) {

				$excel->sheet('formatonotas', function ($sheet) use ($notas) {
					//$sheet->loadView('layouts.catalogos.gestiongrados.formatonotasexcel', array('notas' => $notas));
					$sheet->fromArray($notas);
				});
			})->export('xlsx');
		}
	}



	public function ConsultarNotasXCurso($id)
	{
		try {
			$idDocenteCurso = Hashids::decode($id)[0];
			$notas = new Collection();
			$nota1 = new Collection();
			$nota2 = new Collection();
			$nota3 = new Collection();
			$nota4 = new Collection();
			$closedNotas = new Collection();

			$registro = new \stdClass; //  new class{};  (object)[];
			$cantNotasGrado = new \stdClass;

			$docenteCurso = DocenteCursos::with(['ciclogrado' => function($q) use ($cantNotasGrado){
				$cantNotasGrado->cantidad_notas = $q->first()->grado->cantidad_ingreso_notas;
			}, 'docente', 'curso', 'notas' => function ($query) use ($notas, $cantNotasGrado, $nota1, $nota2, $nota3, $nota4, $closedNotas) {
				$query->each(function (Notas $nota) use ($notas, $cantNotasGrado, $nota1, $nota2, $nota3, $nota4, $closedNotas) {
					$credits = array($nota->nota1, $nota->nota2, $nota->nota3, $nota->nota4);
					$nota1->push($nota->getOriginal('nota1'));
					$nota2->push($nota->getOriginal('nota2'));
					$nota3->push($nota->getOriginal('nota3'));
					$nota4->push($nota->getOriginal('nota4'));
					$closedNotas->push($nota->getOriginal('finalizar_ingreso_bimestres'));
					$promedio = Notas::calcularPromedio($credits, $cantNotasGrado->cantidad_notas);
					$notas->push([
						'id_nota' => $nota->id_hash,
						'ficha_inscripcion_id' => $nota->fichaestudiante->id_hash,
						'carnet' => $nota->fichaestudiante->solo_estudiante->carnet,
						'estudiante' => $nota->fichaestudiante->solo_estudiante->nombre_completo,
						'nota1' => $nota->nota1,
						'nota1_color' => Notas::color($nota->nota1),
						'nota2' => $nota->nota2,
						'nota2_color' => Notas::color($nota->nota2),
						'nota3' => $nota->nota3,
						'nota3_color' => Notas::color($nota->nota3),
						'nota4' => $nota->nota4,
						'nota4_color' => Notas::color($nota->nota4),
						'promedio' => $promedio,
						'promedio_color' => Notas::color($promedio),
						'resultado' => $nota->resultado,
						'fin_ingreso_notas' => $nota->finalizar_ingreso_bimestres
					]);
				});
			}])->find($idDocenteCurso);

			
			$isManage = ( DocenteCursos::isTeacherCourse(Auth::user()->id, $docenteCurso->curso_id) || Auth::user()->isAdmin() );
			$addedNota2 = Notas::canBeAdded($nota1->values()->all());
			$addedNota3 = Notas::canBeAdded($nota2->values()->all());
			$addedNota4 = Notas::canBeAdded($nota3->values()->all()); 
			$closeNotas = Notas::canBeAdded($nota4->values()->all());
			$isClosedInNotas = Notas::closeInNotas($closedNotas->values()->all());

			if ($docenteCurso && $isManage ) {
				$registro->grado = $docenteCurso->ciclogrado->gradocompleto;
				$registro->semestral = $docenteCurso->ciclogrado->grado->es_semestral;
				$registro->min_cursos_perder = $docenteCurso->ciclogrado->grado->min_cursos_perder;
				$registro->cantidad_ingreso_notas = $cantNotasGrado->cantidad_notas;
				$registro->curso = $docenteCurso->curso->nombre;
				$registro->teacher = $docenteCurso->docente->nombre_completo;
				$registro->count_notas = $notas->count();
				$registro->manage = $isManage;
				$registro->can_added_nota_1 = !$isClosedInNotas ? true : false;
				$registro->can_added_nota_2 = ( $addedNota2 && !$isClosedInNotas ) ? true: false;
				$registro->can_added_nota_3 = ( $addedNota3 && !$isClosedInNotas ) ? true: false;
				$registro->can_added_nota_4 = ( $addedNota4 && !$isClosedInNotas ) ? true: false;
				$registro->can_close_added_notas = ( $closeNotas && !$isClosedInNotas ) ? true: false;
				$registro->notas = $notas->sortBy('estudiante')->values()->all();
			}
			
			$this->result = get_object_vars($registro) ? true : false;
			$this->message = $this->result ? "Consulta exitosa." : "No hay registros.";
			$this->statusCode = 200;
			$this->records = $registro;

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

	public function AsignarNotas(AsignarNotasRequest $request)
	{
		try {
			\DB::beginTransaction();
			$idDocenteCurso = Hashids::decode($request->docente_curso_id)[0];
			

			$idCourse = DocenteCursos::find($idDocenteCurso)->curso_id;

			if(!$idCourse){
				throw new \Exception("No existe el curso que desea ingresar / editar notas.");
			}

			$isTeacher = DocenteCursos::isTeacherCourse(Auth::user()->id, $idCourse );
			
			$authorizedAddEditNota = ( Auth::user()->isAdmin() || $isTeacher );

			if(!$authorizedAddEditNota){
				throw new \Exception("No tiene permisos para registro / edición de notas.");
			}

			$notas = json_decode($request->notas, true);

			$bimestre = $request->nota;

			foreach ($notas as $value){
				$idNota = Hashids::decode($value['idnota'])[0];
				$updateNota = Notas::find($idNota);
				switch ($bimestre) {
					case 1:
						$updateNota->nota1 = $value['nota'];
						break;
					case 2:
						$updateNota->nota2 = $value['nota'];
						break;
					case 3:
						$updateNota->nota3 = $value['nota'];
						break;
					case 4:
						$updateNota->nota4 = $value['nota'];
						break;
				}
				$updateNota->save();
				if(!$updateNota){
					throw new \Exception("Ocurrio un error almacenando las notas.");
				}
			}
			\DB::commit();
			$this->message = "Las notas se almacenaron exitosamente.";
			$this->result = true;
			$this->statusCode = 200;

		} catch (\Exception $e) {
			\DB::rollback();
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
	
	public function FinalizarIngresoBimestres(FinIngresoNotasRequest $request)
	{
		try {
			\DB::beginTransaction();

			$idDocenteCurso = Hashids::decode($request->docente_curso_id)[0];
			
			$docenteCurso = DocenteCursos::with('ciclogrado')->find($idDocenteCurso);
			
			if(!$docenteCurso){
				throw new \Exception("No existe el curso que desea finalizar.");
			}
		
			$isTeacher = DocenteCursos::isTeacherCourse(Auth::user()->id, $docenteCurso->curso_id );
			
			$authorizedAddEditNota = ( Auth::user()->isAdmin() || $isTeacher );

			if(!$authorizedAddEditNota){
				throw new \Exception("No tiene permisos para finalizar el ingreso de notas.");
			}

			$cantNotasGrado = $docenteCurso->ciclogrado->grado->cantidad_ingreso_notas;
			
			$notas = json_decode($request->notas, true);

			foreach ($notas as $value){
				$idNota = Hashids::decode($value['idnota'])[0];
				$updateNota = Notas::find($idNota);
				$notas = array($updateNota->nota1, $updateNota->nota2, $updateNota->nota3, $updateNota->nota4);
				$promedio = Notas::calcularPromedio($notas, $cantNotasGrado);
				$updateNota->resultado = $promedio < 60 ? false : true;
				$updateNota->finalizar_ingreso_bimestres = true;
				$updateNota->save();

				if(!$updateNota){
					throw new \Exception("Ocurrio un error almacenando las notas.");
				}
			}
			\DB::commit();
			$this->message = "Las notas se almacenaron exitosamente.";
			$this->result = true;
			$this->statusCode = 200;

		} catch (\Exception $e) {
			\DB::rollback();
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
}
