<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notas;
use App\DocenteCursos;
use App\Docencia\CierreDeNotas;
use App\Docencia\NotaDeUnidad;
use App\Movil\Nucleo\Notas\CursoEspecial;
use App\CicloGrados;
use Hashids;
use Auth;
use Illuminate\Support\Collection;
use App\Http\Requests\AsignarNotasRequest;
use App\Http\Requests\FinIngresoNotasRequest;
use App\Traits\CambiaNotasDeClase;
use App\Traits\ExigeNotasValidas;
use App\Traits\ExigePermisoDeClase;
use Carbon\Carbon;

class NotasController extends Controller
{
	use CambiaNotasDeClase;
	use ExigeNotasValidas;
	use ExigePermisoDeClase;

	private $message = '';
	private $result = false;
	private $records = array();
	private $statusCode = 500;

	public function ConsultarNotasXCurso($id)
	{
		$clase = $this->exigirClase($id);

		try {
			$cierre = new CierreDeNotas($clase);
			$notas = new Collection();

			$registro = new \stdClass; //  new class{};  (object)[];
			$cantNotasGrado = new \stdClass;

			$docenteCurso = DocenteCursos::with(['ciclogrado' => function($q) use ($cantNotasGrado){
				$cantNotasGrado->cantidad_notas = $q->first()->grado->cantidad_ingreso_notas;
			}, 'docente', 'curso', 'notas' => function ($query) use ($notas, $cantNotasGrado) {
				$query->each(function (Notas $nota) use ($notas, $cantNotasGrado) {
					$credits = array($nota->nota1, $nota->nota2, $nota->nota3, $nota->nota4);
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
			}])->find($clase->id);

			$isClosedInNotas = $cierre->yaEstaFinalizada();

			if ($docenteCurso) {
				$registro->grado = $docenteCurso->ciclogrado->gradocompleto;
				$registro->semestral = $docenteCurso->ciclogrado->grado->es_semestral;
				$registro->min_cursos_perder = $docenteCurso->ciclogrado->grado->min_cursos_perder;
				$registro->especial = CursoEspecial::es($docenteCurso->curso->nombre, $docenteCurso->curso->afecta_promedio);
				$registro->cantidad_ingreso_notas = CursoEspecial::unidades($registro->especial, $cantNotasGrado->cantidad_notas);
				$registro->curso = $docenteCurso->curso->nombre;
				$registro->teacher = $docenteCurso->docente->nombre_completo;
				$registro->count_notas = $notas->count();
				$registro->manage = true;
				$registro->can_added_nota_1 = !$isClosedInNotas;
				$registro->can_added_nota_2 = !$isClosedInNotas;
				$registro->can_added_nota_3 = !$isClosedInNotas;
				$registro->can_added_nota_4 = !$isClosedInNotas;
				$registro->can_close_added_notas = $cierre->sePuede();
				$registro->aprueban = $cierre->cuantosAprueban();
				$registro->reprueban = $cierre->cuantosReprueban();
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

		return $this->cambiarNotas($clase, function (DocenteCursos $clase) use ($request) {
			$this->exigirNotasAbiertas($clase, $this->idsDeNotas($request->notas));
			$this->exigirNotasValidas($request->notas);
			foreach (json_decode($request->notas, true) as $value) {
				$nota = Notas::find($this->idDe($value['idnota']));
				$this->ponerNota($nota, $request->nota, NotaDeUnidad::leer($value['nota']));
				$nota->save();
			}

			return 'Las notas se almacenaron exitosamente.';
		});
	}

	public function FinalizarIngresoBimestres(FinIngresoNotasRequest $request)
	{
		$clase = $this->exigirClase($request->docente_curso_id);
		$this->exigirNotasDeLaClase($clase, $request->notas);

		return $this->cambiarNotas($clase, function (DocenteCursos $clase) {
			// La lista de la pantalla puede ser vieja: se finaliza a los inscritos que dice la base
			$cierre = new CierreDeNotas($clase);
			$this->exigirQueSePuedaFinalizar($cierre);
			$cierre->finalizar();

			return 'El ingreso de notas se finalizó.';
		});
	}

	private function ponerNota(Notas $nota, $unidad, $valor)
	{
		switch ($unidad) {
			case 1:
				$nota->nota1 = $valor;
				break;
			case 2:
				$nota->nota2 = $valor;
				break;
			case 3:
				$nota->nota3 = $valor;
				break;
			case 4:
				$nota->nota4 = $valor;
				break;
		}
	}

	/** Sin nota viaja como null. El modelo la convierte en 0, y ese 0 volvía a la base al guardar. */
	private function notaParaLaPantalla(Notas $nota, $unidad)
	{
		return is_null($nota->getOriginal($unidad)) ? null : $nota->$unidad;
	}

	private function exigirQueSePuedaFinalizar(CierreDeNotas $cierre)
	{
		if ($cierre->yaEstaFinalizada()) {
			$this->rechazar(409, 'Esta clase ya estaba finalizada. No cambió nada.');
		}
		$incompletas = $cierre->incompletas();
		if (!$incompletas->isEmpty()) {
			$estudiante = $incompletas->first()->fichaestudiante->solo_estudiante->nombre_completo;
			$otros = $incompletas->count() - 1;
			$this->rechazar(422, "Faltan notas de $estudiante" . ($otros ? " y de $otros más" : '') . '. No se finalizó la clase.');
		}
	}

	/** Lo finalizado no se cambia, aunque la clase se haya vuelto a abrir para alguien que se inscribió después. */
	private function exigirNotasAbiertas(DocenteCursos $clase, array $ids)
	{
		if ((new CierreDeNotas($clase))->yaEstaFinalizada()) {
			$this->rechazar(409, 'El ingreso de notas de esta clase ya se finalizó. No se guardó ninguna.');
		}
		$finalizada = Notas::whereIn('id', $ids)->where('finalizar_ingreso_bimestres', 1)->first();
		if ($finalizada) {
			$estudiante = $finalizada->fichaestudiante->solo_estudiante->nombre_completo;
			$this->rechazar(409, "Las notas de $estudiante ya se finalizaron. No se guardó ninguna.");
		}
	}
}
