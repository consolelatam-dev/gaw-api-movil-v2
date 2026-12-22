<?php

namespace App\Docencia;

/** Qué se acepta como nota de una unidad: un entero de 0 a 100, o vacío, que quiere decir "sin nota" y no es lo mismo que 0. */
class NotaDeUnidad
{
    const MAXIMA = 100;

    public static function esValida($valor)
    {
        return self::estaVacia($valor)
            || ((is_int($valor) || is_string($valor)) && preg_match('/^\d{1,3}$/D', $valor) && $valor <= self::MAXIMA);
    }

    /** @return int|null lo que se guarda, si es válida */
    public static function leer($valor)
    {
        return self::estaVacia($valor) ? null : (int) $valor;
    }

    private static function estaVacia($valor)
    {
        return $valor === null || $valor === '';
    }
}
