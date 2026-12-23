<?php

namespace App\Movil\Nucleo\Cursos;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Reglas 2 a 8 de la W-14: las tareas de todos los cursos del alumno, en una sola lista. */
class VerMisTareas
{
    private $elegirInscripcion;
    private $cursos;

    public function __construct(ElegirInscripcion $elegirInscripcion, Cursos $cursos)
    {
        $this->elegirInscripcion = $elegirInscripcion;
        $this->cursos = $cursos;
    }

    /** @return array ['inscripcion' => Inscripcion|null, 'cursos' => Curso[], 'tareas' => TareaDelAlumno[]] */
    public function ejecutar(Usuario $usuario, DateTimeInterface $ahora)
    {
        $inscripcion = $this->elegirInscripcion->ejecutar($usuario, $ahora);
        if (!$inscripcion) {
            return ['inscripcion' => null, 'cursos' => [], 'tareas' => []];
        }

        return [
            'inscripcion' => $inscripcion,
            'cursos' => $this->cursos->deInscripcion($inscripcion),
            'tareas' => $this->ordenar($this->cursos->tareas($inscripcion, $usuario->id), $ahora),
        ];
    }

    /** Las que están a tiempo, desde la que vence antes; después las atrasadas y el resto, desde la más reciente (regla 6). */
    private function ordenar(array $tareas, DateTimeInterface $ahora)
    {
        usort($tareas, function (TareaDelAlumno $una, TareaDelAlumno $otra) use ($ahora) {
            return $this->lugar($una, $ahora) <=> $this->lugar($otra, $ahora);
        });

        return $tareas;
    }

    /** @return int[] se comparan de a uno: primero el grupo, después la fecha y al final el id */
    private function lugar(TareaDelAlumno $de, DateTimeInterface $ahora)
    {
        $grupos = [TareaDelAlumno::PENDIENTE => 0, TareaDelAlumno::ATRASADA => 1];
        $estado = $de->estado($ahora);
        $grupo = isset($grupos[$estado]) ? $grupos[$estado] : 2;
        // Sin fecha límite no hay apuro: va al final de su grupo
        $vence = $de->tarea->vence ? $de->tarea->vence->getTimestamp() : null;
        $porFecha = $vence === null ? PHP_INT_MAX : ($grupo === 0 ? $vence : -$vence);

        return [$grupo, $porFecha, $de->tarea->id];
    }
}
