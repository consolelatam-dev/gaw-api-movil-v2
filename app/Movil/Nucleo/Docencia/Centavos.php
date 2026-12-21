<?php

namespace App\Movil\Nucleo\Docencia;

/**
 * Una nota por 100, como entero. Los decimales de PHP no son exactos (0.1 + 0.2 no da 0.3):
 * comparar enteros sí lo es.
 */
class Centavos
{
    /** @return int|null */
    public static function de($nota)
    {
        return $nota === null ? null : (int) round($nota * 100);
    }

    /** Si tiene 2 decimales como máximo. */
    public static function exactos($nota)
    {
        return abs($nota * 100 - round($nota * 100)) < 0.000001;
    }
}
