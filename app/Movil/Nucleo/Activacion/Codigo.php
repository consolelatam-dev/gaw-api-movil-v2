<?php

namespace App\Movil\Nucleo\Activacion;

/** El código impreso que entrega el colegio, como K7M4-2QXD. */
class Codigo
{
    /** Sin 0, O, 1, I ni L, que se confunden en un papel. */
    const LETRAS = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';
    const LARGO = 8;

    public static function nuevo()
    {
        $codigo = '';
        for ($i = 0; $i < self::LARGO; $i++) {
            $codigo .= self::LETRAS[random_int(0, strlen(self::LETRAS) - 1)];
        }

        return substr($codigo, 0, 4) . '-' . substr($codigo, 4);
    }

    /** Dan igual las minúsculas, el guion y los espacios. */
    public static function normalizar($escrito)
    {
        return preg_replace('/[^0-9A-Z]/', '', strtoupper($escrito));
    }
}
