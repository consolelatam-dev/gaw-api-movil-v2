<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\Contacto;
use App\Movil\Nucleo\Chat\Conversacion;
use App\Movil\Nucleo\Chat\Conversaciones;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class ConversacionesEnMySql implements Conversaciones
{
    public function conAlgoSinLeer($usuarioId)
    {
        return (int) DB::selectOne(
            'SELECT COUNT(*) AS cuantas FROM chat_participantes WHERE user_id = ? AND sin_leer > 0',
            [$usuarioId]
        )->cuantas;
    }

    public function abrir(Contacto $contacto, DateTimeInterface $ahora)
    {
        if ($contacto->chatId !== null) {
            return ['id' => $contacto->chatId, 'nueva' => false];
        }

        return DB::transaction(function () use ($contacto, $ahora) {
            // Si el otro la abrió recién, la llave única no deja crear otra: LAST_INSERT_ID(id) devuelve la que ya está
            $nueva = DB::affectingStatement(
                'INSERT INTO chat_conversaciones (docente_curso_id, alumno_id, docente_id, creada_en)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
                [$contacto->claseId, $contacto->alumnoId, $contacto->docenteId, $ahora->format('Y-m-d H:i:s')]
            ) === 1;
            $id = (int) DB::getPdo()->lastInsertId();
            if ($nueva) {
                DB::table('chat_participantes')->insert([
                    ['conversacion_id' => $id, 'user_id' => $contacto->alumnoId],
                    ['conversacion_id' => $id, 'user_id' => $contacto->docenteId],
                ]);
            }

            return ['id' => $id, 'nueva' => $nueva];
        });
    }

    public function buscar($id)
    {
        $fila = DB::selectOne(
            'SELECT id, docente_curso_id, alumno_id, docente_id FROM chat_conversaciones WHERE id = ?', [$id]
        );

        return $fila ? new Conversacion($fila->id, $fila->docente_curso_id, $fila->alumno_id, $fila->docente_id) : null;
    }
}
