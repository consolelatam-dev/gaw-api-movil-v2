<?php

namespace App\Movil\Nucleo\Docencia;

class ResumenDeUnidad
{
    public $porCalificar;
    public $empezo;

    public function __construct($porCalificar, $empezo)
    {
        $this->porCalificar = (int) $porCalificar;
        $this->empezo = (bool) $empezo;
    }
}
