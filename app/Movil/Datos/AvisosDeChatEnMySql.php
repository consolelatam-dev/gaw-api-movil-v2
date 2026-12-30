<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\AvisoDeChat;
use App\Movil\Nucleo\Chat\AvisosDeChat;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class AvisosDeChatEnMySql implements AvisosDeChat
{
    /** Un turno por base: varios colegios pueden compartir el mismo MySQL. md5 porque el nombre admite 64 letras. */
    const TURNO = "CONCAT('avisos-chat-', MD5(DATABASE()))";
    const SEGUNDOS_DE_TURNO = 10;

    /**
     * De a una corrida por vez: si dos se repartieran las conversaciones de una persona, le sonaría dos veces.
     * No es FOR UPDATE: apartar muchas filas a la vez podría trabar a quien está enviando un mensaje.
     */
    public function tomar($personas, DateTimeInterface $ahora, DateTimeInterface $apartadosHasta)
    {
        if (!DB::selectOne('SELECT GET_LOCK(' . self::TURNO . ', ' . self::SEGUNDOS_DE_TURNO . ') AS turno')->turno) {
            return [];
        }
        try {
            return array_values(array_filter(
                $this->queTocan($personas, $ahora),
                function (AvisoDeChat $aviso) use ($apartadosHasta) {
                    return $this->cambiar($aviso, $aviso->desde, $apartadosHasta, $aviso->intentos + 1);
                }
            ));
        } finally {
            DB::select('SELECT RELEASE_LOCK(' . self::TURNO . ')');
        }
    }

    public function dejar(
        AvisoDeChat $aviso,
        DateTimeInterface $apartadoHasta,
        DateTimeInterface $desde = null,
        $intentos = 0
    ) {
        $this->cambiar($aviso, $apartadoHasta, $desde, $intentos);
    }

    /** @return AvisoDeChat[] */
    private function queTocan($personas, DateTimeInterface $ahora)
    {
        $filas = DB::select(
            'SELECT p.conversacion_id, p.user_id, p.avisar_desde, p.avisar_intentos, g.nivel
               FROM (SELECT user_id, MIN(avisar_desde) AS primero
                       FROM chat_participantes WHERE avisar_desde <= ?
                      GROUP BY user_id ORDER BY primero, user_id LIMIT ' . (int) $personas . ') espera
               JOIN chat_participantes p ON p.user_id = espera.user_id AND p.avisar_desde <= ?
               JOIN chat_conversaciones ch ON ch.id = p.conversacion_id
               JOIN docente_cursos dc ON dc.id = ch.docente_curso_id
               JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id
               JOIN grados g ON g.id = cg.grado_id
              ORDER BY espera.primero, p.user_id, p.conversacion_id',
            [$this->fecha($ahora), $this->fecha($ahora)]
        );

        return array_map(function ($fila) {
            return new AvisoDeChat(
                $fila->conversacion_id, $fila->user_id, $fila->nivel, new DateTimeImmutable($fila->avisar_desde),
                $fila->avisar_intentos
            );
        }, $filas);
    }

    /** Solo si sigue con la hora que se conoce: si cambió, llegó otro mensaje, lo leyó o lo tomó otra corrida. */
    private function cambiar(AvisoDeChat $aviso, DateTimeInterface $estaba, DateTimeInterface $desde = null, $intentos = 0)
    {
        return DB::update(
            'UPDATE chat_participantes SET avisar_desde = ?, avisar_intentos = ?
              WHERE conversacion_id = ? AND user_id = ? AND avisar_desde = ?',
            [
                $desde ? $this->fecha($desde) : null, $intentos, $aviso->conversacionId, $aviso->usuarioId,
                $this->fecha($estaba),
            ]
        ) === 1;
    }

    private function fecha(DateTimeInterface $fecha)
    {
        return $fecha->format('Y-m-d H:i:s');
    }
}
