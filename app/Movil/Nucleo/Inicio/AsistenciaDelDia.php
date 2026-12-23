<?php

namespace App\Movil\Nucleo\Inicio;

/** A qué hora entró y salió un alumno en un día. Null es que no se registró. */
class AsistenciaDelDia
{
    public $entrada;
    public $salida;

    public function __construct($entrada, $salida)
    {
        $this->entrada = $entrada;
        $this->salida = $salida;
    }
}
