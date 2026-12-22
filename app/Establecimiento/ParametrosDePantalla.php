<?php

namespace App\Establecimiento;

/**
 * Parámetros que el navegador necesita para pintar el historial y la boleta de pago.
 * La tabla parametros también guarda credenciales (certificador FEL, etc.): esas
 * nunca deben viajar al navegador, por eso se envía solo esta lista.
 */
class ParametrosDePantalla
{
    const CLAVES = [
        'ESTABLECIMIENTO',
        'NOMBRE_EMISOR',
        'NIT_EMISOR',
        'DIRECCION',
        'MUNICIPIO',
        'DEPARTAMENTO',
        'TELEFONO',
        'CORREO',
        'PAGINA',
        'LOGO',
        'CONFIGURACION_BOLETA_NOTA',
        'DECIMALES_REPORTE_NOTAS',
    ];

    /** Cuando la pantalla no depende del nivel del alumno. */
    public static function generales($parametros)
    {
        return collect($parametros)->only(self::CLAVES);
    }

    public static function delNivel($parametros, $nivel)
    {
        return ParametrosPorNivel::aplicar($parametros, $nivel)->only(self::CLAVES);
    }
}
