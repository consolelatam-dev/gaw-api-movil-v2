<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Cursos\Curso;
use App\Movil\Nucleo\Cursos\Cursos;
use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Cursos\Inscripcion;
use App\Movil\Nucleo\Cursos\Tarea;
use App\Movil\Nucleo\Cursos\Tema;
use App\Movil\Nucleo\Cursos\Unidad;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class CursosEnMySql implements Cursos
{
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

    /** Cada fila es una tarea. Un tema sin tareas trae una sola fila, con la tarea en null. */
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

        $temas = [];
        foreach ($filas as $fila) {
            if (!isset($temas[$fila->tema_id])) {
                $temas[$fila->tema_id] = new Tema($fila->tema_id, $fila->tema, $fila->tema_descripcion, $fila->credits);
            }
            if ($fila->id !== null) {
                $temas[$fila->tema_id]->tareas[$fila->id] = $this->tarea($fila);
            }
        }

        return array_values($temas);
    }

    private function tarea($fila)
    {
        return new Tarea(
            $fila->id,
            $fila->title,
            $fila->description,
            $fila->value,
            $fila->accept_delays,
            $this->fecha($fila->active_since),
            $this->fecha($fila->active_until),
            $fila->entrega_id === null
                ? null
                : new Entrega($fila->status, $fila->score, $this->fecha($fila->delivered_at), $fila->path)
        );
    }

    /** MySQL puede guardar "0000-00-00 00:00:00": es lo mismo que no tener fecha. */
    private function fecha($texto)
    {
        return $texto === null || strpos($texto, '0000-00-00') === 0 ? null : new DateTimeImmutable($texto);
    }
}
