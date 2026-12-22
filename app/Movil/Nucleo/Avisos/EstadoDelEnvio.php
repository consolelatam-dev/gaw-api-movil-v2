<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeImmutable;

class EstadoDelEnvio
{
    public $detenido;
    public $ultimaCorrida;

    /** @param DateTimeImmutable|null $ultimaCorrida */
    public function __construct($detenido, DateTimeImmutable $ultimaCorrida = null)
    {
        $this->detenido = $detenido;
        $this->ultimaCorrida = $ultimaCorrida;
    }
}
