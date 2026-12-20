<?php

namespace App\Reportes;

class NotaDeReporte
{
    const MINIMA = 60;

    /** Redondea, pero una nota menor a la mínima nunca se muestra como si hubiera llegado (59.75 es 59, no 60). */
    public static function mostrar($nota, $conDecimales)
    {
        $decimales = $conDecimales ? 2 : 0;
        $redondeada = round($nota, $decimales);
        if ($nota < self::MINIMA && $redondeada >= self::MINIMA) {
            $factor = pow(10, $decimales);
            return floor($nota * $factor) / $factor;
        }

        return $redondeada;
    }

    public static function aprueba($nota)
    {
        return $nota >= self::MINIMA;
    }
}
