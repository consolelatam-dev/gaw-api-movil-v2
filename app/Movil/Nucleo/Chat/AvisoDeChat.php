<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeImmutable;

class AvisoDeChat
{
    public $conversacionId;
    public $usuarioId;
    public $nivel;
    public $desde;
    public $intentos;

    public function __construct($conversacionId, $usuarioId, $nivel, DateTimeImmutable $desde, $intentos)
    {
        $this->conversacionId = (int) $conversacionId;
        $this->usuarioId = (int) $usuarioId;
        $this->nivel = (int) $nivel;
        $this->desde = $desde;
        $this->intentos = (int) $intentos;
    }
}
