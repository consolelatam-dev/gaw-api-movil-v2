<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\Conversaciones;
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
}
