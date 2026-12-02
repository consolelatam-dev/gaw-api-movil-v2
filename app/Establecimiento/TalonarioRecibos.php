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
}
