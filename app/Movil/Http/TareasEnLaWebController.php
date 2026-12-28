<?php

namespace App\Movil\Http;

use App\Http\Controllers\Controller;
use App\Movil\Nucleo\Cursos\Tema;
use App\Movil\Nucleo\Docencia\ClaseConTareas;
use App\Movil\Nucleo\Docencia\TareaConResumen;
use App\Movil\Nucleo\Docencia\VerClasesConTareas;
use App\Movil\Nucleo\Docencia\VerTemasConResumen;
use App\Movil\Nucleo\Planificacion\DatosDeTarea;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Http\Request;

/** La pantalla Tareas del docente. Es parte de la web de gaw, no de la API. Solo entra el docente (DocenteMiddleware). */
class TareasEnLaWebController extends Controller
{
    use PedidoDeLaWeb;

    public function clases(Request $request, VerClasesConTareas $verClases)
    {
        $resultado = $verClases->ejecutar($this->usuario($request), new DateTimeImmutable());

        return response()->json([
            'ciclo' => $resultado['ciclo'],
            'clases' => array_map([$this, 'clase'], $resultado['clases']),
        ]);
    }

    public function temas(Request $request, VerTemasConResumen $verTemas, $unidadId)
    {
        $ahora = new DateTimeImmutable();
        $temas = $verTemas->ejecutar($this->usuario($request), $unidadId, $ahora);

        // "ahora" es la fecha de inicio que propone una tarea nueva: la hora del colegio, no la de la computadora
        return response()->json(['temas' => array_map([$this, 'tema'], $temas), 'ahora' => $ahora->format(DatosDeTarea::FORMATO)]);
    }

    private function clase(ClaseConTareas $clase)
    {
        $inicial = $clase->unidadInicial();

        return [
            'id' => $clase->id,
            'nombre' => $clase->nombre,
            'grado' => ['id' => $clase->grado->id, 'nombre' => $clase->grado->nombre],
            'unidad_inicial' => $inicial ? $inicial->id : null,
            'unidades' => array_map(function ($unidad) use ($clase) {
                return ['id' => $unidad->id, 'nombre' => $unidad->nombre, 'por_calificar' => $clase->porCalificar($unidad)];
            }, $clase->unidades),
        ];
    }

    private function tema(Tema $tema)
    {
        $tareas = array_values($tema->tareas);

        return [
            'id' => $tema->id,
            'titulo' => $tema->titulo,
            'descripcion' => $tema->descripcion,
            'creditos' => $tema->puntos,
            'creditos_usados' => round(array_sum(array_map(function (TareaConResumen $de) {
                return $de->tarea->valor;
            }, $tareas)), 2),
            'tareas' => array_map([$this, 'tarea'], $tareas),
        ];
    }

    private function tarea(TareaConResumen $de)
    {
        return [
            'id' => $de->tarea->id,
            'titulo' => $de->tarea->titulo,
            'valor' => $de->tarea->valor,
            'abre' => $this->fecha($de->tarea->abre),
            'vence' => $this->fecha($de->tarea->vence),
            'edicion' => $this->edicion($de),
            'asignados' => $de->asignados,
            'entregaron' => $de->entregaron,
            'por_calificar' => $de->porCalificar,
        ];
    }

    /** Lo que solo necesita la ventana de editar. Las fechas van con segundos, para poder devolverlas sin cambiarlas. */
    private function edicion(TareaConResumen $de)
    {
        return [
            'instrucciones' => $de->tarea->instrucciones,
            'acepta_atrasos' => $de->tarea->aceptaAtrasos,
            'abre' => $de->tarea->abre ? $de->tarea->abre->format(DatosDeTarea::FORMATO) : null,
            'vence' => $de->tarea->vence ? $de->tarea->vence->format(DatosDeTarea::FORMATO) : null,
            'calificadas' => $de->entregaron - $de->porCalificar,
        ];
    }

    private function fecha(DateTimeInterface $fecha = null)
    {
        return $fecha ? $fecha->format('d/m/Y H:i') : null;
    }
}
