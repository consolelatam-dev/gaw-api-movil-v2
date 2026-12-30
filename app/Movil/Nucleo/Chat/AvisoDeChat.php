<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeImmutable;

/** Lo que una persona tiene por avisar de una conversación. */
class AvisoDeChat
{
    public $conversacionId;
    public $usuarioId;
    public $nivel;
    public $desde;
    /** Cuántas veces ya se intentó. */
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
