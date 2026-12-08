<?php

namespace App\Establecimiento;

/**
 * Un nivel puede llevar su propia numeración de recibos (talonario), definida en
 * el parámetro NIVEL_<nivel>.TALONARIO_RECIBOS. Sin ese parámetro, el nivel usa
 * la numeración general (talonario null).
 */
class TalonarioRecibos
{
    const PARAMETRO = 'TALONARIO_RECIBOS';

    public static function delNivel($parametros, $nivel)
    {
        $talonario = ParametrosPorNivel::aplicar($parametros, $nivel)->get(self::PARAMETRO);

        return empty($talonario) ? null : $talonario;
    }

    /** Indica si el cliente tiene algún nivel con numeración aparte. */
    public static function enUso($parametros)
    {
        return collect($parametros)->contains(function ($valor, $clave) {
            return preg_match('/^NIVEL_\d+\.' . self::PARAMETRO . '$/', $clave) === 1 && !empty($valor);
        });
    }

    /**
     * Dato del talonario para guardar en el recibo. Sin talonario no se envía la columna:
     * los clientes que no separan la numeración pueden no tenerla en su base.
     */
    public static function columna($talonario)
    {
        return is_null($talonario) ? [] : ['talonario' => $talonario];
    }
}
