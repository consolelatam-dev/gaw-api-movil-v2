<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Avisos\Aviso;
use App\Movil\Nucleo\Avisos\AvisoRecibido;
use App\Movil\Nucleo\Avisos\Bandeja;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

/** Las tres consultas usan la llave avisos_persona (user_id, tipo): cada persona tiene pocas filas. */
class BandejaEnMySql implements Bandeja
{
    public function recibidos($usuarioId, $cuantos)
    {
        $filas = DB::select(
            'SELECT id, tipo, enviado_en, leido_en FROM avisos
              WHERE user_id = ? AND estado = ? ORDER BY enviado_en DESC, id DESC LIMIT ' . (int) $cuantos,
            [$usuarioId, Aviso::ENVIADO]
        );

        return array_map(function ($fila) {
            return new AvisoRecibido($fila->id, $fila->tipo, new DateTimeImmutable($fila->enviado_en), $fila->leido_en !== null);
        }, $filas);
    }

    public function sinLeer($usuarioId)
    {
        return (int) DB::selectOne(
            'SELECT COUNT(*) AS cuantos FROM avisos WHERE user_id = ? AND estado = ? AND leido_en IS NULL',
            [$usuarioId, Aviso::ENVIADO]
        )->cuantos;
    }

    public function marcarLeidos($usuarioId, $hastaId, DateTimeInterface $ahora)
    {
        DB::update(
            'UPDATE avisos SET leido_en = ? WHERE user_id = ? AND estado = ? AND leido_en IS NULL AND id <= ?',
            [$ahora->format('Y-m-d H:i:s'), $usuarioId, Aviso::ENVIADO, $hastaId]
        );
    }
}
