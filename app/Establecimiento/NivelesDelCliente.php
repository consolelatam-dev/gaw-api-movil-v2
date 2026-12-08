<?php

namespace App\Establecimiento;

/**
 * El código es el mismo para todos los clientes, pero el nivel 12 (Magisterio Bilingüe)
 * solo lo usa el que lo tiene configurado con el parámetro NIVEL_12.ESTABLECIMIENTO.
 */
class NivelesDelCliente
{
    const ULTIMO_NIVEL_COMUN = 11;
    const MAGISTERIO_BILINGUE = 12;
    const PARAMETRO = 'NIVEL_12.ESTABLECIMIENTO';

    public static function usaMagisterioBilingue($parametros)
    {
        return !empty($parametros[self::PARAMETRO]);
    }

    /** Número del último nivel que el cliente puede ver y guardar. */
    public static function ultimo($parametros)
    {
        return self::usaMagisterioBilingue($parametros) ? self::MAGISTERIO_BILINGUE : self::ULTIMO_NIVEL_COMUN;
    }
}
