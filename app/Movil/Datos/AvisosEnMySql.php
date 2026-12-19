<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Avisos\Aviso;
use App\Movil\Nucleo\Avisos\Avisos;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class AvisosEnMySql implements Avisos
{
    public function apartando(array $usuariosIds, callable $accion)
    {
        return DB::transaction(function () use ($usuariosIds, $accion) {
            // En orden: si dos personas apartan a los mismos al revés, se quedarían esperando la una a la otra
            DB::select(
                'SELECT id FROM users WHERE id IN (' . $this->repetir('?', $usuariosIds) . ') ORDER BY id FOR UPDATE',
                $usuariosIds
            );

            return $accion();
        });
    }

    public function dejarEnEspera(array $usuariosIds, $tipo, $autorId, DateTimeInterface $ahora)
    {
        $valores = [];
        foreach ($usuariosIds as $usuarioId) {
            array_push($valores, $usuarioId, $tipo, Aviso::EN_ESPERA, $autorId, $ahora->format('Y-m-d H:i:s'));
        }

        DB::insert(
            'INSERT INTO avisos (user_id, tipo, estado, pedido_por, pedido_en)
             VALUES ' . $this->repetir('(?, ?, ?, ?, ?)', $usuariosIds),
            $valores
        );
    }

    private function repetir($texto, array $veces)
    {
        return implode(', ', array_fill(0, count($veces), $texto));
    }
}
