<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeImmutable;

/** Una fila de la bandeja. */
class AvisoRecibido
{
    public $id;
    public $tipo;
    public $enviadoEn;
    public $leido;

    public function __construct($id, $tipo, DateTimeImmutable $enviadoEn, $leido)
    {
        $this->id = (int) $id;
        $this->tipo = $tipo;
        $this->enviadoEn = $enviadoEn;
        $this->leido = (bool) $leido;
    }

    /** El mismo texto que la notificación: la bandeja tampoco lleva nombres ni montos. */
    public function mensaje()
    {
        return Mensaje::deTipo($this->tipo);
    }
}
