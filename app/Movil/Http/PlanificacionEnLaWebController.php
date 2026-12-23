<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Planificacion\AsignarATodos;
use App\Movil\Nucleo\Planificacion\AsignarTarea;
use App\Movil\Nucleo\Planificacion\CrearTarea;
use App\Movil\Nucleo\Planificacion\CrearTema;
use App\Movil\Nucleo\Planificacion\EditarTarea;
use App\Movil\Nucleo\Planificacion\EditarTema;
use App\Movil\Nucleo\Planificacion\VerAlumnosPorAsignar;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Las ventanas de crear, editar y asignar de la pantalla Tareas (W-12). Las reglas son las mismas de la app. */
class PlanificacionEnLaWebController
{
    use CuerpoJson;
    use PedidoDeLaWeb;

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

    public function alumnos(Request $request, VerAlumnosPorAsignar $verAlumnos, $tareaId)
    {
        $alumnos = $verAlumnos->ejecutar($this->usuario($request), $tareaId, new DateTimeImmutable());

        return response()->json([
            'faltan' => array_map([$this, 'alumno'], $alumnos->faltan),
            'asignados' => array_map([$this, 'alumno'], $alumnos->asignados),
        ]);
    }

    public function asignar(Request $request, AsignarTarea $asignar, $tareaId, $alumnoId)
    {
        $asignar->ejecutar($this->usuario($request), $tareaId, $alumnoId, new DateTimeImmutable());

        return response('', 204);
    }

    public function asignarATodos(Request $request, AsignarATodos $asignar, $tareaId)
    {
        $asignar->ejecutar($this->usuario($request), $tareaId, new DateTimeImmutable());

        return response('', 204);
    }

    private function alumno(Alumno $alumno)
    {
        return ['id' => $alumno->id, 'nombre' => trim($alumno->nombres . ' ' . $alumno->apellidos)];
    }
}
