<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\Rechazo;

/** Qué correo se acepta para una cuenta: al activarla y al cambiarlo en Mi cuenta. */
class Correo
{
    /** Lo que cabe en la columna. */
    const MAXIMO = 100;

    public static function revisar($correo, $campo = null)
    {
        if (!is_string($correo) || strlen($correo) > self::MAXIMO || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Rechazo(Rechazo::CORREO_INVALIDO, null, $campo);
        }
    }
}
