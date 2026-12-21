<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Comentarios\Comentario;
use App\Movil\Nucleo\Comentarios\Comentarios;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class ComentariosEnMySql implements Comentarios
{
    /** El número de rol de los docentes en users.role. */
    const ROL_DOCENTE = 3;

    public function anteriores($tareaId, $antesDe, $cuantos)
    {
        // El índice de task_id ya trae el id adentro: MySQL no tiene que ordenar nada
        $filas = DB::select(
            'SELECT c.id, c.content, c.created_at, u.first_name, u.last_name, u.role
               FROM task_comments c
               JOIN users u ON u.id = c.user_id
              WHERE c.task_id = ? AND c.status = 0 AND c.deleted_at IS NULL AND (? IS NULL OR c.id < ?)
              ORDER BY c.id DESC
              LIMIT ' . (int) $cuantos,
            [$tareaId, $antesDe, $antesDe]
        );

        return array_map(function ($fila) {
            return new Comentario(
                $fila->id,
                $fila->content,
                new DateTimeImmutable($fila->created_at),
                $this->nombre($fila->first_name, $fila->last_name),
                (int) $fila->role === self::ROL_DOCENTE
            );
        }, $filas);
    }

    public function agregar($tareaId, Usuario $autor, $texto, DateTimeInterface $ahora)
    {
        $cuando = $ahora->format('Y-m-d H:i:s');
        $id = DB::table('task_comments')->insertGetId([
            'task_id' => $tareaId, 'user_id' => $autor->id, 'status' => 0, 'content' => $texto,
            'created_at' => $cuando, 'updated_at' => $cuando,
        ]);

        return new Comentario(
            $id,
            $texto,
            new DateTimeImmutable($cuando),
            $this->nombre($autor->nombres, $autor->apellidos),
            $autor->rol() === 'docente'
        );
    }

    private function nombre($nombres, $apellidos)
    {
        return trim(trim($nombres) . ' ' . trim($apellidos));
    }
}
