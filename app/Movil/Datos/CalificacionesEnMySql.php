<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Docencia\Calificaciones;
use App\Movil\Nucleo\Docencia\EntregaPorCalificar;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class CalificacionesEnMySql implements Calificaciones
{
    public function entregaDe($tareaId, $alumnoId)
    {
        // Mismo alumno que lista DocenciaEnMySql::entregas. Si la tiene dos veces, la más avanzada
        $filas = DB::select(
            'SELECT a.id, a.status, a.score, a.delivered_at, a.path, k.value
               FROM tasks k
               JOIN topics t ON t.id = k.topic_id
               JOIN course_units u ON u.id = t.course_unit_id
               JOIN docente_cursos dc ON dc.id = u.teacher_course_id
               JOIN assigned_tasks a ON a.task_id = k.id AND a.user_id = ? AND ' . DocenciaEnMySql::ALUMNO_ACTIVO . '
              WHERE k.id = ?
              ORDER BY a.status DESC, a.id DESC
              LIMIT 1',
            [$alumnoId, $tareaId]
        );
        if (!$filas) {
            return null;
        }
        $fila = $filas[0];

        return new EntregaPorCalificar($fila->id, $fila->value, new Entrega(
            $fila->status, $fila->score, $this->fecha($fila->delivered_at), $fila->path
        ));
    }

    public function ponerNota($asignacionId, $centavosAntes, $nota, DateTimeInterface $ahora)
    {
        // ROUND(score * 100) compara enteros: con decimales, 8.33 podría no ser igual a 8.33.
        // <=> compara también NULL con NULL, que es la entrega todavía sin nota
        $cambiadas = DB::update(
            'UPDATE assigned_tasks SET score = ?, status = 3, updated_at = ?
              WHERE id = ? AND status IN (2, 3) AND ROUND(score * 100) <=> ?',
            [$nota, $ahora->format('Y-m-d H:i:s'), $asignacionId, $centavosAntes]
        );

        return $cambiadas === 1;
    }

    /** MySQL puede guardar "0000-00-00 00:00:00": es lo mismo que no tener fecha. */
    private function fecha($texto)
    {
        return $texto === null || strpos($texto, '0000-00-00') === 0 ? null : new DateTimeImmutable($texto);
    }
}
