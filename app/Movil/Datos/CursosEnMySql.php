<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Cursos\Curso;
use App\Movil\Nucleo\Cursos\Cursos;
use App\Movil\Nucleo\Cursos\Inscripcion;
use App\Movil\Nucleo\Cursos\TareaDelAlumno;
use App\Movil\Nucleo\Cursos\Unidad;
use Illuminate\Support\Facades\DB;

class CursosEnMySql implements Cursos
{
    use ArmaTemas;

    const UNIDAD_ABIERTA = 'u.teacher_course_id = dc.id AND u.open = 1 AND u.deleted_at IS NULL';

    public function inscripciones($alumnoId, $desdeCiclo, $hastaCiclo)
    {
        $filas = DB::select(
            'SELECT f.id, c.ciclo, g.id AS grado_id, g.nombre, s.letra
               FROM ficha_inscripciones f
               JOIN ciclo_grados cg ON cg.id = f.ciclo_grado_id
               JOIN ciclos c ON c.id = cg.ciclo_id
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
              WHERE f.estudiante_id = ? AND f.estado = 1 AND f.deleted_at IS NULL AND c.ciclo BETWEEN ? AND ?
              ORDER BY c.ciclo, f.id DESC',
            [$alumnoId, $desdeCiclo, $hastaCiclo]
        );

        return array_map(function ($fila) {
            $grado = trim(trim($fila->nombre) . ' ' . $fila->letra);

            return new Inscripcion($fila->id, $fila->ciclo, $fila->grado_id, $grado);
        }, $filas);
    }

    /** Cada fila es una unidad. Un curso sin unidades trae una sola fila, con la unidad en null. */
    public function deInscripcion(Inscripcion $inscripcion)
    {
        $filas = DB::select(
            'SELECT dc.id AS grupo, cu.id, cu.nombre, u.id AS unidad_id, u.name AS unidad
               FROM ' . NotasEnMySql::DE_CURSOS_ACTIVOS . '
               JOIN cursos cu ON cu.id = dc.curso_id
               LEFT JOIN course_units u ON ' . self::UNIDAD_ABIERTA . '
              WHERE n.ficha_inscripcion_id = ? AND n.deleted_at IS NULL
              ORDER BY cu.nombre, dc.id, u.id',
            [$inscripcion->id]
        );

        $cursos = [];
        foreach ($filas as $fila) {
            if (!isset($cursos[$fila->grupo])) {
                $cursos[$fila->grupo] = new Curso($fila->id, $fila->nombre);
                $cursos[$fila->grupo]->clase = (int) $fila->grupo;
            }
            if ($fila->unidad_id !== null) {
                // Con la llave, una fila de notas repetida no repite la unidad
                $cursos[$fila->grupo]->unidades[$fila->unidad_id] = new Unidad($fila->unidad_id, $fila->unidad);
            }
        }

        return array_values($cursos);
    }

    public function tieneUnidad(Inscripcion $inscripcion, $unidadId)
    {
        return (bool) DB::select(
            'SELECT 1
               FROM ' . NotasEnMySql::DE_CURSOS_ACTIVOS . '
               JOIN course_units u ON ' . self::UNIDAD_ABIERTA . '
              WHERE u.id = ? AND n.ficha_inscripcion_id = ? AND n.deleted_at IS NULL
              LIMIT 1',
            [$unidadId, $inscripcion->id]
        );
    }

    public function temas($unidadId, $alumnoId)
    {
        $filas = DB::select(
            'SELECT t.id AS tema_id, t.title AS tema, t.description AS tema_descripcion, t.credits,
                    k.id, k.title, k.description, k.value, k.active_since, k.active_until, k.accept_delays,
                    a.id AS entrega_id, a.status, a.score, a.delivered_at, a.path
               FROM topics t
               LEFT JOIN tasks k ON k.topic_id = t.id AND k.deleted_at IS NULL
               LEFT JOIN assigned_tasks a ON a.task_id = k.id AND a.user_id = ?
              WHERE t.course_unit_id = ? AND t.deleted_at IS NULL
              ORDER BY t.id, k.id',
            [$alumnoId, $unidadId]
        );

        return $this->armarTemas($filas, function ($fila) {
            return $this->armarTarea($fila, $fila->entrega_id === null ? null : $this->armarEntrega($fila));
        });
    }

    public function tareas(Inscripcion $inscripcion, $alumnoId)
    {
        return $this->tareasDonde('', [$alumnoId, $inscripcion->id]);
    }

    public function tarea(Inscripcion $inscripcion, $alumnoId, $tareaId)
    {
        $tareas = $this->tareasDonde('AND k.id = ?', [$alumnoId, $inscripcion->id, $tareaId]);

        return $tareas ? $tareas[0] : null;
    }

    private function tareasDonde($condicion, array $valores)
    {
        $filas = DB::select(
            'SELECT k.id, k.title, k.description, k.value, k.active_since, k.active_until, k.accept_delays,
                    a.id AS entrega_id, a.status, a.score, a.delivered_at, a.path,
                    dc.id AS grupo, cu.nombre AS curso, u.name AS unidad, t.title AS tema
               FROM ' . NotasEnMySql::DE_CURSOS_ACTIVOS . '
               JOIN cursos cu ON cu.id = dc.curso_id
               JOIN course_units u ON ' . self::UNIDAD_ABIERTA . '
               JOIN topics t ON t.course_unit_id = u.id AND t.deleted_at IS NULL
               JOIN tasks k ON k.topic_id = t.id AND k.deleted_at IS NULL
               LEFT JOIN assigned_tasks a ON a.task_id = k.id AND a.user_id = ?
              WHERE n.ficha_inscripcion_id = ? AND n.deleted_at IS NULL ' . $condicion . '
              ORDER BY k.id, a.id',
            $valores
        );

        $tareas = [];
        foreach ($filas as $fila) {
            // Con notas o asignaciones repetidas la tarea sale una vez, con la misma asignación que usa EntregasEnMySql
            if (!isset($tareas[$fila->id])) {
                $entrega = $fila->entrega_id === null ? null : $this->armarEntrega($fila);
                $tareas[$fila->id] = new TareaDelAlumno(
                    $this->armarTarea($fila, $entrega), $fila->grupo, $fila->curso, $fila->unidad, $fila->tema, $fila->entrega_id
                );
            }
        }

        return array_values($tareas);
    }
}
