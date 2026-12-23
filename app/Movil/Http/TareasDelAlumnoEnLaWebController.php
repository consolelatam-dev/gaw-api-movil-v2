<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Comentarios\Comentar;
use App\Movil\Nucleo\Comentarios\PuertaDeComentarios;
use App\Movil\Nucleo\Comentarios\VerComentarios;
use App\Movil\Nucleo\Cursos\Curso;
use App\Movil\Nucleo\Cursos\Tema;
use App\Movil\Nucleo\Cursos\TareaDelAlumno;
use App\Movil\Nucleo\Cursos\Unidad;
use App\Movil\Nucleo\Cursos\VerMisTareas;
use App\Movil\Nucleo\Cursos\VerMiTarea;
use App\Movil\Nucleo\Cursos\VerTemas;
use App\Movil\Nucleo\Entregas\ArchivoDeEntrega;
use App\Movil\Nucleo\Entregas\CambiarEntrega;
use App\Movil\Nucleo\Entregas\EntregarTarea;
use DateTimeImmutable;
use Illuminate\Http\Request;

/**
 * La pantalla Tareas del alumno (W-14). Las reglas son las mismas de la app, y ahí se revisa que quien pide sea alumno.
 * El archivo entregado se abre con la ruta "entregas", de ArchivosController.
 */
class TareasDelAlumnoEnLaWebController
{
    use MuestraTareasEnLaWeb;
    use RecibeEntregas;

    public function listar(Request $request, VerMisTareas $verTareas)
    {
        $ahora = new DateTimeImmutable();
        $resultado = $verTareas->ejecutar($this->usuario($request), $ahora);
        $inscripcion = $resultado['inscripcion'];

        return response()->json([
            'grado' => $inscripcion ? $inscripcion->grado . ', ' . $inscripcion->ciclo : null,
            'cursos' => array_map([$this, 'curso'], $resultado['cursos']),
            'tareas' => array_map(function (TareaDelAlumno $de) use ($ahora) {
                return $this->resumen($de, $ahora);
            }, $resultado['tareas']),
        ]);
    }

    public function temas(Request $request, VerTemas $verTemas, $unidadId)
    {
        $temas = $verTemas->ejecutar($this->usuario($request), $unidadId, new DateTimeImmutable());

        return response()->json(['temas' => array_map(function (Tema $tema) {
            return ['titulo' => $tema->titulo, 'descripcion' => $tema->descripcion, 'creditos' => $tema->puntos];
        }, $temas)]);
    }

    public function ver(Request $request, VerMiTarea $verTarea, TopeDeSubida $tope, $tareaId)
    {
        $ahora = new DateTimeImmutable();
        $de = $verTarea->ejecutar($this->usuario($request), $tareaId, $ahora);
        $entrega = $de->tarea->entrega;

        return response()->json($this->resumen($de, $ahora) + [
            'tema' => $de->tema,
            'instrucciones' => $de->tarea->instrucciones,
            'abre' => $this->fecha($de->tarea->abre),
            'puede_cambiar' => $de->puedeCambiar($ahora),
            'entregada_el' => $entrega ? $this->fecha($entrega->entregadaEl) : null,
            'archivo' => $entrega ? $entrega->archivo : null,
            'asignacion' => $de->asignacionId,
            'maximo_bytes' => (int) min(ArchivoDeEntrega::MAXIMO_BYTES, $tope->bytes()),
        ]);
    }

    /** Responde con la tarea como quedó, para que la pantalla no tenga que pedirla otra vez. */
    public function entregar(Request $request, EntregarTarea $entregar, VerMiTarea $verTarea, TopeDeSubida $tope, $tareaId)
    {
        $this->guardarEntrega($request, $entregar, $tope, $tareaId);

        return $this->ver($request, $verTarea, $tope, $tareaId);
    }

    public function cambiar(Request $request, CambiarEntrega $cambiar, VerMiTarea $verTarea, TopeDeSubida $tope, $tareaId)
    {
        $this->guardarCambio($request, $cambiar, $tope, $tareaId);

        return $this->ver($request, $verTarea, $tope, $tareaId);
    }

    public function comentarios(Request $request, VerComentarios $ver, $tareaId)
    {
        return $this->paginaDeComentarios($request, $ver, PuertaDeComentarios::ALUMNO, $tareaId);
    }

    public function comentar(Request $request, Comentar $comentar, $tareaId)
    {
        return $this->guardarComentario($request, $comentar, PuertaDeComentarios::ALUMNO, $tareaId);
    }

    private function curso(Curso $curso)
    {
        return [
            'id' => $curso->clase,
            'nombre' => $curso->nombre,
            'unidades' => array_map(function (Unidad $unidad) {
                return ['id' => $unidad->id, 'nombre' => $unidad->nombre];
            }, array_values($curso->unidades)),
        ];
    }

    /** Las fechas y lo que se puede hacer los decide el servidor: la hora de la computadora puede estar mal. */
    private function resumen(TareaDelAlumno $de, DateTimeImmutable $ahora)
    {
        return [
            'id' => $de->tarea->id,
            'titulo' => $de->tarea->titulo,
            'curso_id' => $de->grupoId,
            'curso' => $de->curso,
            'unidad' => $de->unidad,
            'valor' => $de->tarea->valor,
            'vence' => $this->fecha($de->tarea->vence),
            'estado' => $de->estado($ahora),
            'nota' => $de->tarea->entrega ? $de->tarea->entrega->nota : null,
            'puede_entregar' => $de->puedeEntregar($ahora),
        ];
    }
}
