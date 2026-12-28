<?php

namespace App\Movil\Nucleo\Inicio;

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
