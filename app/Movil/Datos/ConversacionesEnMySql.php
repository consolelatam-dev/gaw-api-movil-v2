<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\Contacto;
use App\Movil\Nucleo\Chat\Conversacion;
use App\Movil\Nucleo\Chat\ConversacionEnLista;
use App\Movil\Nucleo\Chat\Conversaciones;
use App\Movil\Nucleo\Chat\Mensaje;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class ConversacionesEnMySql implements Conversaciones
{
    use ArmaNombre;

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
            'SELECT ch.id, ch.docente_curso_id, ch.alumno_id, ch.docente_id, g.nivel
               FROM chat_conversaciones ch
               JOIN docente_cursos dc ON dc.id = ch.docente_curso_id
               JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id
               JOIN grados g ON g.id = cg.grado_id
              WHERE ch.id = ?',
            [$id]
        );

        return $fila ? new Conversacion(
            $fila->id, $fila->docente_curso_id, $fila->alumno_id, $fila->docente_id, $fila->nivel
        ) : null;
    }

    public function deUsuario($usuarioId, $antesDe, $cuantas)
    {
        $filas = DB::select(
            'SELECT p.conversacion_id, p.sin_leer, m.id AS mensaje_id, m.autor_id, m.texto, m.enviado_en,
                    cu.nombre AS curso, g.nombre AS grado, s.letra, c.ciclo, otro.first_name, otro.last_name
               FROM chat_participantes p
               JOIN chat_mensajes m ON m.id = p.ultimo_id
               JOIN chat_conversaciones ch ON ch.id = p.conversacion_id
               JOIN users otro ON otro.id = IF(ch.docente_id = p.user_id, ch.alumno_id, ch.docente_id)
               JOIN docente_cursos dc ON dc.id = ch.docente_curso_id
               JOIN cursos cu ON cu.id = dc.curso_id
               JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id
               JOIN ciclos c ON c.id = cg.ciclo_id
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
              WHERE p.user_id = ?' . ($antesDe === null ? '' : ' AND p.ultimo_id < ?') . '
              ORDER BY p.ultimo_id DESC
              LIMIT ' . (int) $cuantas,
            $antesDe === null ? [$usuarioId] : [$usuarioId, $antesDe]
        );

        return array_map(function ($fila) {
            return new ConversacionEnLista(
                $fila->conversacion_id, $fila->curso, trim($fila->grado) . ' ' . $fila->letra, $fila->ciclo,
                $this->nombre($fila->first_name, $fila->last_name), $fila->sin_leer,
                new Mensaje(
                    $fila->mensaje_id, $fila->conversacion_id, $fila->autor_id, $fila->texto,
                    new DateTimeImmutable($fila->enviado_en)
                )
            );
        }, $filas);
    }

    public function marcarLeida($id, $usuarioId, $hasta)
    {
        DB::transaction(function () use ($id, $usuarioId, $hasta) {
            // Aparta la conversación, igual que al enviar: un mensaje que llega ahora espera y se suma después de contar
            DB::select('SELECT id FROM chat_conversaciones WHERE id = ? FOR UPDATE', [$id]);
            $va = DB::selectOne(
                'SELECT ultimo_id, leido_hasta FROM chat_participantes WHERE conversacion_id = ? AND user_id = ?',
                [$id, $usuarioId]
            );
            $hasta = min($hasta, (int) $va->ultimo_id);
            if ($hasta <= (int) $va->leido_hasta) {
                return;
            }
            $sinLeer = DB::selectOne(
                'SELECT COUNT(*) AS cuantos FROM chat_mensajes WHERE conversacion_id = ? AND id > ? AND autor_id <> ?',
                [$id, $hasta, $usuarioId]
            )->cuantos;
            DB::update(
                'UPDATE chat_participantes
                    SET leido_hasta = ?, sin_leer = ?, avisar_desde = IF(sin_leer = 0, NULL, avisar_desde),
                        avisar_intentos = IF(sin_leer = 0, 0, avisar_intentos)
                  WHERE conversacion_id = ? AND user_id = ?',
                [$hasta, $sinLeer, $id, $usuarioId]
            );
        });
    }
}
