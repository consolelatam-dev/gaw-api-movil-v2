<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Cursos\Inscripcion;
use App\Movil\Nucleo\Entregas\Entregas;
use App\Movil\Nucleo\Entregas\TareaPorEntregar;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class EntregasEnMySql implements Entregas
{
    public function tareaDelAlumno($tareaId, $alumnoId, Inscripcion $inscripcion)
    {
        $fila = DB::selectOne(
            'SELECT k.id AS tarea_id, a.id AS asignacion_id, a.status, a.path, k.active_since, k.active_until, k.accept_delays,
                    c.ciclo, cg.grado_id, cg.seccion_id, dc.curso_id
               FROM tasks k
               JOIN topics t ON t.id = k.topic_id AND t.deleted_at IS NULL
               JOIN course_units u ON u.id = t.course_unit_id AND u.open = 1 AND u.deleted_at IS NULL
               JOIN ' . NotasEnMySql::DE_CURSOS_ACTIVOS . ' AND dc.id = u.teacher_course_id
               JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id
               JOIN ciclos c ON c.id = cg.ciclo_id
               JOIN assigned_tasks a ON a.task_id = k.id AND a.user_id = ?
              WHERE k.id = ? AND k.deleted_at IS NULL AND n.ficha_inscripcion_id = ? AND n.deleted_at IS NULL
              ORDER BY a.id
              LIMIT 1',
            [$alumnoId, $tareaId, $inscripcion->id]
        );
        if (!$fila) {
            return null;
        }

        return new TareaPorEntregar(
            $fila->tarea_id,
            $fila->asignacion_id,
            $fila->status,
            $fila->accept_delays,
            $fila->ciclo,
            $fila->grado_id,
            $fila->seccion_id,
            $fila->curso_id,
            $this->fecha($fila->active_since),
            $this->fecha($fila->active_until),
            $fila->path
        );
    }

    public function marcarEntregada($asignacionId, $direccion, $tipo, DateTimeInterface $ahora)
    {
        // Con la condición en el mismo UPDATE, MySQL deja pasar uno solo aunque lleguen dos a la vez
        $cambiadas = DB::update(
            'UPDATE assigned_tasks SET status = 2, path = ?, mime = ?, delivered_at = ?, updated_at = ?
              WHERE id = ? AND status NOT IN (2, 3)',
            [$direccion, mb_substr($tipo, 0, 128), $ahora->format('Y-m-d H:i:s'), $ahora->format('Y-m-d H:i:s'), $asignacionId]
        );

        return $cambiadas === 1;
    }

    public function reemplazarEntrega($asignacionId, $direccionAnterior, $direccionNueva, $tipo, DateTimeInterface $ahora)
    {
        // <=> compara también NULL con NULL. Si la calificaron (3) o cambió el archivo, no encuentra la fila
        $cambiadas = DB::update(
            'UPDATE assigned_tasks SET path = ?, mime = ?, delivered_at = ?, updated_at = ?
              WHERE id = ? AND status = 2 AND path <=> ?',
            [
                $direccionNueva, mb_substr($tipo, 0, 128), $ahora->format('Y-m-d H:i:s'), $ahora->format('Y-m-d H:i:s'),
                $asignacionId, $direccionAnterior,
            ]
        );

        return $cambiadas === 1;
    }

    public function archivoQuePuedeVer($asignacionId, $usuarioId)
    {
        $fila = DB::selectOne(
            "SELECT a.path
               FROM assigned_tasks a
               JOIN tasks k ON k.id = a.task_id AND k.deleted_at IS NULL
               JOIN topics t ON t.id = k.topic_id AND t.deleted_at IS NULL
               JOIN course_units u ON u.id = t.course_unit_id AND u.deleted_at IS NULL
               JOIN docente_cursos dc ON dc.id = u.teacher_course_id AND dc.deleted_at IS NULL
              WHERE a.id = ? AND a.status IN (2, 3) AND a.path <> ''
                AND (a.user_id = ? OR dc.user_id = ? OR EXISTS (
                    SELECT 1 FROM user_parents p
                     WHERE p.user_id = a.user_id AND p.parent_id = ? AND p.es_encargado = 1 AND p.deleted_at IS NULL))",
            [$asignacionId, $usuarioId, $usuarioId, $usuarioId]
        );

        return $fila ? $fila->path : null;
    }

    /** MySQL puede guardar "0000-00-00 00:00:00": es lo mismo que no tener fecha. */
    private function fecha($texto)
    {
        return $texto === null || strpos($texto, '0000-00-00') === 0 ? null : new DateTimeImmutable($texto);
    }
}
