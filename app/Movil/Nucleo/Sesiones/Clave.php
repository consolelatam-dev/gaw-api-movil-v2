<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\Rechazo;

/** El largo que se acepta en una contraseña nueva. Activar la cuenta usa el mismo mínimo. */
class Clave
{
    const MINIMA = 8;
    const MAXIMA = 64;
    /** bcrypt, la forma de cifrar de gaw, ignora lo que pase de aquí: dos claves distintas valdrían lo mismo. */
    const BYTES_DE_BCRYPT = 72;

    public static function revisarNueva($clave, $campo = null)
    {
        if (mb_strlen($clave, 'UTF-8') < self::MINIMA) {
            throw new Rechazo(Rechazo::CLAVE_CORTA, null, $campo);
        }
        // Con letras como la ñ, 64 caracteres pueden pasar de 72 bytes
        if (mb_strlen($clave, 'UTF-8') > self::MAXIMA || strlen($clave) > self::BYTES_DE_BCRYPT) {
            throw new Rechazo(Rechazo::CLAVE_LARGA, null, $campo);
        }
    }
}
