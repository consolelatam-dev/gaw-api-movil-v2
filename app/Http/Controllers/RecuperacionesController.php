<?php

namespace App\Http\Controllers;

use App\Docencia\NotaDeUnidad;
use App\Docencia\RecuperacionDeClase;
use App\DocenteCursos;
use App\Http\Requests\AsignarRecuperacionesRequest;
use App\Notas;
use App\Traits\CambiaNotasDeClase;
use App\Traits\ExigeNotasValidas;
use App\Traits\ExigePermisoDeClase;
use Hashids;
use Illuminate\Http\Request;

class RecuperacionesController extends Controller
{
	use CambiaNotasDeClase;
	use ExigeNotasValidas;
	use ExigePermisoDeClase;

	public function studentsReproachCourse($id)
	{
		$clase = $this->exigirClase($id);

		return $this->responder(function () use ($clase) {
			$recuperacion = new RecuperacionDeClase($clase);

			return ['Consulta exitosa.', $recuperacion->resumen() + [
				'grado' => $clase->ciclogrado->gradocompleto,
				'min_cursos_perder' => $recuperacion->limite(),
				'curso' => $clase->curso->nombre,
				'teacher' => $clase->docente->nombre_completo,
				'manage' => !$recuperacion->abiertas()->isEmpty(),
				'recuperacion' => $this->filas($recuperacion, $recuperacion->conDerecho()),
				'perdieron' => $this->filas($recuperacion, $recuperacion->sinDerecho()),
			]];
		});
	}

	public function coursesReproachByStudent($enrollment)
	{
		$this->exigirVerAlAlumno($enrollment);

		return $this->responder(function () use ($enrollment) {
			$cursos = Notas::coursesReproachByStudent(Hashids::decode($enrollment)[0]);

			return [$cursos->isEmpty() ? 'No se encontro ningún curso perdido' : '¡Cursos perdidos!', $cursos, !$cursos->isEmpty()];
		});
	}

	/** Guarda solo las notas que manda la pantalla. No cierra. */
	public function asignarNotasRecuperaciones(AsignarRecuperacionesRequest $request)
	{
		$clase = $this->exigirClase($request->docente_curso_id);
		$this->exigirNotasDeLaClase($clase, $request->notas);

		return $this->cambiarNotas($clase, function (DocenteCursos $clase) use ($request) {
			$recuperacion = new RecuperacionDeClase($clase);
			$this->exigirQueEstenAbiertas($recuperacion, $this->idsDeNotas($request->notas));
			$this->exigirNotasValidas($request->notas);
			$abiertas = $recuperacion->abiertas()->keyBy('id');
			foreach (json_decode($request->notas, true) as $value) {
				$recuperacion->guardar($abiertas[$this->idDe($value['idnota'])], NotaDeUnidad::leer($value['nota']));
			}

			return 'Las notas de recuperación se guardaron. Todavía puede cambiarlas.';
		});
	}

	public function cerrarRecuperaciones(Request $request)
	{
		$clase = $this->exigirClase($request->docente_curso_id);

		return $this->cambiarNotas($clase, function (DocenteCursos $clase) use ($request) {
			$recuperacion = new RecuperacionDeClase($clase);
			$this->exigirQueSePuedaCerrar($recuperacion);
			$this->exigirQueSeanLasQueSeVen($recuperacion, $this->idsDeNotas($request->notas));
			$recuperacion->cerrar();

			return 'La recuperación se cerró.';
		});
	}

	private function exigirQueSePuedaCerrar(RecuperacionDeClase $recuperacion)
	{
		if ($recuperacion->conDerecho()->isEmpty()) {
			$this->rechazar(422, 'Ningún alumno tiene derecho a recuperación en esta clase. No cambió nada.');
		}
		if ($recuperacion->abiertas()->isEmpty()) {
			$this->rechazar(409, 'La recuperación de esta clase ya estaba cerrada. No cambió nada.');
		}
	}

	/** Cerrar no se deshace: si la tabla es de otra clase o es vieja, lo que se confirmó no es lo que se cerraría. */
	private function exigirQueSeanLasQueSeVen(RecuperacionDeClase $recuperacion, array $vistas)
	{
		$abiertas = $recuperacion->abiertas()->pluck('id')->all();
		if (array_diff($abiertas, $vistas) || array_diff($vistas, $abiertas)) {
			$this->rechazar(409, 'La lista de alumnos cambió o es de otra clase. No se cerró nada: vuelva a abrir la clase y revise.');
		}
	}

	private function exigirQueEstenAbiertas(RecuperacionDeClase $recuperacion, array $ids)
	{
		$conDerecho = $recuperacion->conDerecho()->pluck('id')->all();
		if (array_diff($ids, $conDerecho)) {
			$this->rechazar(422, 'Hay alumnos sin derecho a recuperación en esta clase. No se guardó ninguna nota.');
		}
		if (array_diff($ids, $recuperacion->abiertas()->pluck('id')->all())) {
			$this->rechazar(409, 'La recuperación ya se cerró. No se guardó ninguna nota.');
		}
	}

	private function filas(RecuperacionDeClase $recuperacion, $notas)
	{
		return $notas->map(function (Notas $nota) use ($recuperacion) {
			$ficha = $nota->fichaestudiante;
			$estudiante = $ficha->solo_estudiante->nombre_completo;
			$perdidos = $recuperacion->cursosPerdidos($nota);

			return [
				'id_nota' => $nota->id_hash,
				'ficha_inscripcion_id' => $ficha->id_hash,
				'carnet' => $ficha->solo_estudiante->carnet,
				'estudiante' => $estudiante,
				'cursos_perdidos' => $perdidos,
				'nota_recuperacion' => RecuperacionDeClase::notaDe($nota),
				'resultado_recuperacion' => $nota->resultado_recuperacion,
				'fecha_nota_recuperacion' => $nota->fecha_nota_recuperacion,
				'fin_ingreso_recuperaciones' => $nota->finalizar_ingreso_recuperaciones,
				'color' => Notas::color($nota->nota_recuperacion),
				'btn_courses_reproach' => "<button class='btn btn-warning btn-sm btn-courses-reproach' value='" . $ficha->id_hash . "' data-student='" . e($estudiante) . "' title='Cursos perdidos: $perdidos'><i class='fa fa-eye'></i> Cursos perdidos</button>",
			];
		})->values()->all();
	}

	/** Solo para leer: lo que cambia notas va por cambiarNotas. La acción devuelve [mensaje, registros, resultado]. */
	private function responder(callable $accion)
	{
		try {
			$respuesta = $accion();
		} catch (\Exception $e) {
			return response()->json([
				'result' => false, 'message' => env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.', 'records' => [],
			], 500);
		}

		return response()->json([
			'result' => isset($respuesta[2]) ? $respuesta[2] : true, 'message' => $respuesta[0], 'records' => $respuesta[1],
		]);
	}
}
