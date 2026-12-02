<?php

namespace App\Establecimiento;

/**
 * Un nivel puede tener datos de establecimiento propios (nombre, logo, dirección...).
 * Se guardan en la tabla parametros como "NIVEL_<nivel>.<PARAMETRO>", por ejemplo
 * NIVEL_12.ESTABLECIMIENTO. Si el nivel no define un parámetro, se usa el general.
 */
class ParametrosPorNivel
{
    const PREFIJO = 'NIVEL_%d.';

    public static function aplicar($parametros, $nivel)
    {
        $generales = collect($parametros)->all();
        $prefijo = sprintf(self::PREFIJO, $nivel);
        $resultado = $generales;

        foreach ($generales as $clave => $valor) {
            if (strpos($clave, $prefijo) === 0) {
                $resultado[substr($clave, strlen($prefijo))] = $valor;
            }
        }

        return collect($resultado);
    }
}
