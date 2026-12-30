<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\TiempoReal;
use LogicException;

class SinTiempoReal implements TiempoReal
{
    public function direccion()
    {
        return null;
    }

    public function pase($conexion, $usuarioId)
    {
        throw new LogicException('Este colegio no tiene socket: no hay pase que dar.');
    }

    public function avisar($usuarioId, $conversacionId)
    {
    }
}
