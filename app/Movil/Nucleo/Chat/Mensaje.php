<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeInterface;

class Mensaje
{
    public $id;
    public $conversacionId;
    public $autorId;
    public $texto;
    /** @var DateTimeInterface */
    public $fecha;

    public function __construct($id, $conversacionId, $autorId, $texto, DateTimeInterface $fecha)
    {
        $this->id = (int) $id;
        $this->conversacionId = (int) $conversacionId;
        $this->autorId = (int) $autorId;
        $this->texto = $texto;
        $this->fecha = $fecha;
    }
}
