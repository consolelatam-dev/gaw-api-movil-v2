<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Avisos\Dispositivos;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class DispositivosEnMySql implements Dispositivos
{
    public function registrar($usuarioId, $direccion, $huellaDeSesion, DateTimeInterface $ahora)
    {
        // Una sola instrucción: si la app lo manda dos veces a la vez, no se duplica ni falla
        DB::insert(
            'INSERT INTO dispositivos (user_id, direccion, sesion_huella, visto_en) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE user_id = VALUES(user_id), sesion_huella = VALUES(sesion_huella),
                                     visto_en = VALUES(visto_en)',
            [$usuarioId, $direccion, $huellaDeSesion, $ahora->format('Y-m-d H:i:s')]
        );
    }

    public function direccionesDe(array $usuariosIds)
    {
        if (!$usuariosIds) {
            return []; // "IN ()" no es SQL válido
        }
        $signos = implode(', ', array_fill(0, count($usuariosIds), '?'));

        $direcciones = [];
        foreach (DB::select("SELECT user_id, direccion FROM dispositivos WHERE user_id IN ($signos)", $usuariosIds) as $fila) {
            $direcciones[$fila->user_id][] = $fila->direccion;
        }

        return $direcciones;
    }

    public function quitar($direccion)
    {
        DB::delete('DELETE FROM dispositivos WHERE direccion = ?', [$direccion]);
    }

    public function quitarLosDeSesion($huellaDeSesion)
    {
        DB::delete('DELETE FROM dispositivos WHERE sesion_huella = ?', [$huellaDeSesion]);
    }
}
