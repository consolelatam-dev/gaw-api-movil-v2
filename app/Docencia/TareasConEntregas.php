<?php

namespace App\Docencia;

use App\AssignedTask;
use App\Movil\Nucleo\Docencia\VerTemasConResumen;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use App\Task;
use App\User;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Las tareas de una unidad con sus entregas, como las necesitan el detalle y calificar de hoy.
 * Es de paso: la W-13 pide las entregas de una sola tarea, y esta clase se borra.
 */
class TareasConEntregas
{
    private $verTemas;

    public function __construct(VerTemasConResumen $verTemas)
    {
        $this->verTemas = $verTemas;
    }

    /** @return array|null null si la unidad no es suya o no existe: no se dice cuál */
    public function ejecutar(User $docente, $unidadId)
    {
        $usuario = new Usuario($docente->id, $docente->first_name, $docente->last_name, $docente->email, $docente->role);
        try {
            $temas = $this->verTemas->ejecutar($usuario, $unidadId, new DateTimeImmutable());
        } catch (Rechazo $rechazo) {
            return null;
        }
        $tareas = [];
        foreach ($temas as $tema) {
            $tareas = array_merge($tareas, array_keys($tema->tareas));
        }

        return Task::whereIn('id', $tareas)->orderBy('id')->with(['assigned' => function ($entregas) use ($unidadId) {
            $entregas->whereIn('user_id', $this->alumnosActivos($unidadId))->with(['user' => function ($alumno) {
                $alumno->withTrashed();
            }]);
        }])->get()->map(function (Task $tarea) {
            return ['assigned' => $tarea->assigned->map([$this, 'entrega'])->all()] + $tarea->toArray();
        })->all();
    }

    /** Solo lo que la pantalla muestra. El modelo User completo lleva CUI, dirección y tokens. */
    public function entrega(AssignedTask $entrega)
    {
        $alumno = $entrega->user;

        return [
            'id' => $entrega->id,
            'task_id' => $entrega->task_id,
            'user_id' => $entrega->user_id,
            'status' => $entrega->status,
            'score' => $entrega->score,
            'mime' => $entrega->mime,
            'delivered_at' => $entrega->delivered_at,
            'user' => ['id' => $alumno->id, 'first_name' => $alumno->first_name, 'last_name' => $alumno->last_name],
        ];
    }

    private function alumnosActivos($unidadId)
    {
        return DB::table('ficha_inscripciones as f')
            ->join('docente_cursos as dc', 'dc.ciclo_grado_id', '=', 'f.ciclo_grado_id')
            ->join('course_units as u', 'u.teacher_course_id', '=', 'dc.id')
            ->where('u.id', $unidadId)->where('f.estado', 1)->whereNull('f.deleted_at')
            ->pluck('f.estudiante_id')->all();
    }
}
