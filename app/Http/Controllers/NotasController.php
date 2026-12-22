<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notas;
use App\DocenteCursos;
use App\Docencia\NotaDeUnidad;
use App\CicloGrados;
use Hashids;
use Auth;
use Illuminate\Support\Collection;
use App\Http\Requests\AsignarNotasRequest;
use App\Http\Requests\FinIngresoNotasRequest;
use App\Traits\ExigePermisoDeClase;
use Carbon\Carbon;

class NotasController extends Controller
{
	use ExigePermisoDeClase;

	private $message = '';
	private $result = false;
	private $records = array();
	private $statusCode = 500;

	public function ConsultarNotasXCurso($id)
	{
		$idDocenteCurso = $this->exigirClase($id)->id;

		try {
			$notas = new Collection();
			$cargadas = new Collection();
			$closedNotas = new Collection();

			$registro = new \stdClass; //  new class{};  (object)[];
			$cantNotasGrado = new \stdClass;

			$docenteCurso = DocenteCursos::with(['ciclogrado' => function($q) use ($cantNotasGrado){
				$cantNotasGrado->cantidad_notas = $q->first()->grado->cantidad_ingreso_notas;
			}, 'docente', 'curso', 'notas' => function ($query) use ($notas, $cantNotasGrado, $cargadas, $closedNotas) {
				$query->each(function (Notas $nota) use ($notas, $cantNotasGrado, $cargadas, $closedNotas) {
					$credits = array($nota->nota1, $nota->nota2, $nota->nota3, $nota->nota4);
					foreach (['nota1', 'nota2', 'nota3', 'nota4'] as $unidad) {
						$cargadas->push($nota->getOriginal($unidad));
					}
					$closedNotas->push($nota->getOriginal('finalizar_ingreso_bimestres'));
					$promedio = Notas::calcularPromedio($credits, $cantNotasGrado->cantidad_notas);
					$notas->push([
						'id_nota' => $nota->id_hash,
						'ficha_inscripcion_id' => $nota->fichaestudiante->id_hash,
						'carnet' => $nota->fichaestudiante->solo_estudiante->carnet,
						'estudiante' => $nota->fichaestudiante->solo_estudiante->nombre_completo,
						'nota1' => $this->notaParaLaPantalla($nota, 'nota1'),
						'nota1_color' => Notas::color($nota->nota1),
						'nota2' => $this->notaParaLaPantalla($nota, 'nota2'),
						'nota2_color' => Notas::color($nota->nota2),
						'nota3' => $this->notaParaLaPantalla($nota, 'nota3'),
						'nota3_color' => Notas::color($nota->nota3),
						'nota4' => $this->notaParaLaPantalla($nota, 'nota4'),
						'nota4_color' => Notas::color($nota->nota4),
						'promedio' => $promedio,
						'promedio_color' => Notas::color($promedio),
						'resultado' => $nota->resultado,
						'fin_ingreso_notas' => $nota->finalizar_ingreso_bimestres
					]);
				});
			}])->find($idDocenteCurso);

			
			$closeNotas = Notas::canBeAdded($cargadas->all());
			$isClosedInNotas = Notas::closeInNotas($closedNotas->values()->all());

			if ($docenteCurso) {
				$registro->grado = $docenteCurso->ciclogrado->gradocompleto;
				$registro->semestral = $docenteCurso->ciclogrado->grado->es_semestral;
				$registro->min_cursos_perder = $docenteCurso->ciclogrado->grado->min_cursos_perder;
				$registro->cantidad_ingreso_notas = $cantNotasGrado->cantidad_notas;
				$registro->curso = $docenteCurso->curso->nombre;
				$registro->teacher = $docenteCurso->docente->nombre_completo;
				$registro->count_notas = $notas->count();
				$registro->manage = true;
				$registro->can_added_nota_1 = !$isClosedInNotas;
				$registro->can_added_nota_2 = !$isClosedInNotas;
				$registro->can_added_nota_3 = !$isClosedInNotas;
				$registro->can_added_nota_4 = !$isClosedInNotas;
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
		$clase = $this->exigirClase($request->docente_curso_id);
		$this->exigirNotasDeLaClase($clase, $request->notas);
		$this->exigirClaseAbierta($clase);
		$this->exigirNotasValidas($request->notas);

		try {
			\DB::beginTransaction();

			$notas = json_decode($request->notas, true);

			$bimestre = $request->nota;

			foreach ($notas as $value){
				$idNota = Hashids::decode($value['idnota'])[0];
				$updateNota = Notas::find($idNota);
				switch ($bimestre) {
					case 1:
						$updateNota->nota1 = NotaDeUnidad::leer($value['nota']);
						break;
					case 2:
						$updateNota->nota2 = NotaDeUnidad::leer($value['nota']);
						break;
					case 3:
						$updateNota->nota3 = NotaDeUnidad::leer($value['nota']);
						break;
					case 4:
						$updateNota->nota4 = NotaDeUnidad::leer($value['nota']);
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
		$docenteCurso = $this->exigirClase($request->docente_curso_id);
		$this->exigirNotasDeLaClase($docenteCurso, $request->notas);

		try {
			\DB::beginTransaction();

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

	/** Sin nota viaja como null. El modelo la convierte en 0, y ese 0 volvía a la base al guardar. */
	private function notaParaLaPantalla(Notas $nota, $unidad)
	{
		return is_null($nota->getOriginal($unidad)) ? null : $nota->$unidad;
	}

	private function exigirClaseAbierta(DocenteCursos $clase)
	{
		if (Notas::closeInNotas($clase->notas->pluck('finalizar_ingreso_bimestres')->all())) {
			$this->rechazar(409, 'El ingreso de notas de esta clase ya se finalizó. No se guardó ninguna.');
		}
	}

	private function exigirNotasValidas($notasJson)
	{
		foreach (json_decode($notasJson, true) as $value) {
			if (!array_key_exists('nota', $value) || !NotaDeUnidad::esValida($value['nota'])) {
				$estudiante = Notas::find($this->idDe($value['idnota']))->fichaestudiante->solo_estudiante->nombre_completo;
				$this->rechazar(422, "Revise la nota de $estudiante: tiene que ser un número entero de 0 a 100. No se guardó ninguna.");
			}
		}
	}
}
