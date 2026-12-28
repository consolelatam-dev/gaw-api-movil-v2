<?php

namespace App\Movil\Nucleo\Entregas;

use DateTimeInterface;

class EnlaceDeArchivo
{
    public $direccion;
    /** @var DateTimeInterface */
    public $venceEn;

    public function __construct($direccion, DateTimeInterface $venceEn)
    {
        $this->direccion = $direccion;
        $this->venceEn = $venceEn;
    }
}
