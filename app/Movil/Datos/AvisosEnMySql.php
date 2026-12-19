<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Avisos\Aviso;
use App\Movil\Nucleo\Avisos\AvisoPorEnviar;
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
            array_push($valores, $usuarioId, $tipo, Aviso::EN_ESPERA, $autorId, $this->fecha($ahora));
        }

        DB::insert(
            'INSERT INTO avisos (user_id, tipo, estado, pedido_por, pedido_en)
             VALUES ' . $this->repetir('(?, ?, ?, ?, ?)', $usuariosIds),
            $valores
        );
    }

    public function tomar($tipo, $cuantos, $maximoDeIntentos, DateTimeInterface $ahora, DateTimeInterface $apartadosHasta)
    {
        return DB::transaction(function () use ($tipo, $cuantos, $maximoDeIntentos, $ahora, $apartadosHasta) {
            // FOR UPDATE: si otro proceso está tomando los suyos, este espera y ya no los encuentra
            $filas = DB::select(
                'SELECT id, user_id, intentos + 1 AS intento
                   FROM avisos
                  WHERE estado = ? AND tipo = ? AND intentos < ? AND (intentar_desde IS NULL OR intentar_desde <= ?)
                  ORDER BY id LIMIT ' . (int) $cuantos . ' FOR UPDATE',
                [Aviso::EN_ESPERA, $tipo, $maximoDeIntentos, $this->fecha($ahora)]
            );
            if ($filas) {
                $ids = array_column($filas, 'id');
                DB::update(
                    'UPDATE avisos SET intentos = intentos + 1, intentar_desde = ?
                      WHERE id IN (' . $this->repetir('?', $ids) . ')',
                    array_merge([$this->fecha($apartadosHasta)], $ids)
                );
            }

            return array_map(function ($fila) {
                return new AvisoPorEnviar($fila->id, $fila->user_id, $fila->intento);
            }, $filas);
        });
    }

    public function reintentarDesde($id, DateTimeInterface $desde)
    {
        DB::update('UPDATE avisos SET intentar_desde = ? WHERE id = ?', [$this->fecha($desde), $id]);
    }

    public function terminar($id, $estado, DateTimeInterface $enviadoEn = null)
    {
        DB::update(
            'UPDATE avisos SET estado = ?, enviado_en = ? WHERE id = ?',
            [$estado, $enviadoEn ? $this->fecha($enviadoEn) : null, $id]
        );
    }

    public function darPorFallidos(DateTimeInterface $pedidosAntesDe)
    {
        return DB::update(
            'UPDATE avisos SET estado = ? WHERE estado = ? AND pedido_en < ?',
            [Aviso::FALLO, Aviso::EN_ESPERA, $this->fecha($pedidosAntesDe)]
        );
    }

    private function fecha(DateTimeInterface $fecha)
    {
        return $fecha->format('Y-m-d H:i:s');
    }

    private function repetir($texto, array $veces)
    {
        return implode(', ', array_fill(0, count($veces), $texto));
    }
}
