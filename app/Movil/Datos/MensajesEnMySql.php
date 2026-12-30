<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\Conversacion;
use App\Movil\Nucleo\Chat\Mensaje;
use App\Movil\Nucleo\Chat\Mensajes;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class MensajesEnMySql implements Mensajes
{
    const COLUMNAS = 'SELECT id, conversacion_id, autor_id, texto, enviado_en FROM chat_mensajes';

    public function anteriores($conversacionId, $antesDe, $cuantos)
    {
        $filtro = $antesDe === null ? '' : ' AND id < ?';
        $valores = $antesDe === null ? [$conversacionId] : [$conversacionId, $antesDe];

        return $this->mensajes("WHERE conversacion_id = ?$filtro ORDER BY id DESC LIMIT " . (int) $cuantos, $valores);
    }

    public function posteriores($conversacionId, $despuesDe, $cuantos)
    {
        return $this->mensajes(
            'WHERE conversacion_id = ? AND id > ? ORDER BY id LIMIT ' . (int) $cuantos, [$conversacionId, $despuesDe]
        );
    }

    public function conNumero($autorId, $numeroUnico)
    {
        $mensajes = $this->mensajes('WHERE autor_id = ? AND numero_unico = ?', [$autorId, $numeroUnico]);

        return $mensajes ? $mensajes[0] : null;
    }

    public function guardar(
        Conversacion $conversacion,
        $autorId,
        $texto,
        $numeroUnico,
        DateTimeInterface $ahora,
        DateTimeInterface $avisarDesde
    ) {
        return DB::transaction(function () use ($conversacion, $autorId, $texto, $numeroUnico, $ahora, $avisarDesde) {
            // Aparta la conversación: sin esto, un id menor podría aparecer después de uno mayor y `despues_de` lo saltearía
            DB::select('SELECT id FROM chat_conversaciones WHERE id = ? FOR UPDATE', [$conversacion->id]);
            // Si el mismo envío llegó dos veces a la vez, la llave única no deja guardar el segundo
            $nuevo = DB::affectingStatement(
                'INSERT INTO chat_mensajes (conversacion_id, autor_id, texto, numero_unico, enviado_en)
                 VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
                [$conversacion->id, $autorId, $texto, $numeroUnico, $ahora->format('Y-m-d H:i:s')]
            ) === 1;
            $id = (int) DB::getPdo()->lastInsertId();
            if ($nuevo) {
                DB::update(
                    'UPDATE chat_participantes SET ultimo_id = ?, sin_leer = sin_leer + IF(user_id = ?, 0, 1)
                      WHERE conversacion_id = ?',
                    [$id, $autorId, $conversacion->id]
                );
                $this->anotarAviso($conversacion, $autorId, $ahora, $avisarDesde);
            }

            return ['mensaje' => $this->mensajes('WHERE id = ?', [$id])[0], 'nuevo' => $nuevo];
        });
    }

    /**
     * Si ya había un aviso que sale antes, este mensaje va con él. No cuenta uno de hace más de un día: el programador
     * estuvo apagado, ese aviso se va a descartar y se llevaría este.
     */
    private function anotarAviso(
        Conversacion $conversacion,
        $autorId,
        DateTimeInterface $ahora,
        DateTimeInterface $avisarDesde
    ) {
        $desde = $avisarDesde->format('Y-m-d H:i:s');
        DB::update(
            'UPDATE chat_participantes SET avisar_desde = ?, avisar_intentos = 0
              WHERE conversacion_id = ? AND user_id <> ?
                AND (avisar_desde IS NULL OR avisar_desde > ? OR avisar_desde < ? - INTERVAL 1 DAY)',
            [$desde, $conversacion->id, $autorId, $desde, $ahora->format('Y-m-d H:i:s')]
        );
    }

    /** @return Mensaje[] */
    private function mensajes($condicion, array $valores)
    {
        return array_map(function ($fila) {
            return new Mensaje(
                $fila->id, $fila->conversacion_id, $fila->autor_id, $fila->texto, new DateTimeImmutable($fila->enviado_en)
            );
        }, DB::select(self::COLUMNAS . ' ' . $condicion, $valores));
    }
}
