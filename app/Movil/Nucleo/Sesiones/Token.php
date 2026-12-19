<?php

namespace App\Movil\Nucleo\Sesiones;

/** La llave que lleva el teléfono en cada petición. */
class Token
{
    public static function nuevo()
    {
        return bin2hex(random_bytes(32));
    }

    /** En la base se guarda solo esto: quien la lea no puede hacerse pasar por nadie. */
    public static function huella($token)
    {
        return hash('sha256', $token);
    }
}
