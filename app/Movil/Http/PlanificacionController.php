<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Planificacion\AsignarTarea;
use App\Movil\Nucleo\Planificacion\CrearTarea;
use App\Movil\Nucleo\Planificacion\CrearTema;
use App\Movil\Nucleo\Planificacion\EditarTarea;
use App\Movil\Nucleo\Planificacion\EditarTema;
use App\Movil\Nucleo\Planificacion\VerAlumnosDeTarea;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** El docente crea y edita temas y tareas, y las asigna. Las reglas están en el núcleo. */
class PlanificacionController
{
    use MuestraCursos;

    public function crearTema(Request $request, CrearTema $crearTema, $unidadId)
    {
        $id = $crearTema->ejecutar($this->usuario($request), $unidadId, $this->pedido($request), new DateTimeImmutable());

        return response()->json(['id' => $id], 201);
    }

    public function editarTema(Request $request, EditarTema $editarTema, $temaId)
    {
        $editarTema->ejecutar($this->usuario($request), $temaId, $this->pedido($request), new DateTimeImmutable());

        return response('', 204);
    }

    public function crearTarea(Request $request, CrearTarea $crearTarea, $temaId)
    {
        $id = $crearTarea->ejecutar($this->usuario($request), $temaId, $this->pedido($request), new DateTimeImmutable());

        return response()->json(['id' => $id], 201);
    }

    public function editarTarea(Request $request, EditarTarea $editarTarea, $tareaId)
    {
        $editarTarea->ejecutar($this->usuario($request), $tareaId, $this->pedido($request), new DateTimeImmutable());

        return response('', 204);
    }

    public function alumnos(Request $request, VerAlumnosDeTarea $verAlumnos, $tareaId)
    {
        $alumnos = $verAlumnos->ejecutar($this->usuario($request), $tareaId, new DateTimeImmutable());

        return response()->json(['alumnos' => array_map(function (Alumno $alumno) {
            return ['id' => $alumno->id, 'nombres' => $alumno->nombres, 'apellidos' => $alumno->apellidos];
        }, $alumnos)]);
    }

    public function asignar(Request $request, AsignarTarea $asignar, $tareaId, $alumnoId)
    {
        $asignar->ejecutar($this->usuario($request), $tareaId, $alumnoId, new DateTimeImmutable());

        return response('', 204);
    }

    /** Solo el cuerpo JSON: así un número llega como número y no como texto. */
    private function pedido(Request $request)
    {
        $pedido = $request->isJson() ? $request->json()->all() : [];

        return is_array($pedido) ? $pedido : [];
    }
}
