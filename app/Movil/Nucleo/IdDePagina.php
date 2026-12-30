<?php

namespace App\Movil\Nucleo;

/** El id desde donde se pide otra página, como `antes_de`. */
class IdDePagina
{
    /**
     * @param mixed $valor como llegó en la dirección
     * @return int|null null si no vino
     */
    public static function leer($valor, $campo)
    {
        if ($valor === null) {
            return null;
        }
        if (!is_string($valor) || !preg_match('/\A[1-9][0-9]{0,9}\z/', $valor)) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, $campo);
        }

        return (int) $valor;
    }
}
