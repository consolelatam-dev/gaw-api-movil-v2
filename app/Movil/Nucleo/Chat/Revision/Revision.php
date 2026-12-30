<?php

namespace App\Movil\Nucleo\Chat\Revision;

use DateTimeInterface;

/** Una vez que un administrador abrió una conversación ajena. */
class Revision
{
    public $id;
    public $conversacionId;
    /** @var int|null null si esa cuenta se borró de la base */
    public $administradorId;
    /** @var string|null */
    public $administrador;
    public $motivo;
    /** @var DateTimeInterface */
    public $fecha;

    public function __construct($id, $conversacionId, $administradorId, $administrador, $motivo, DateTimeInterface $fecha)
    {
        $this->id = (int) $id;
        $this->conversacionId = (int) $conversacionId;
        $this->administradorId = $administradorId === null ? null : (int) $administradorId;
        $this->administrador = $administrador;
        $this->motivo = $motivo;
        $this->fecha = $fecha;
    }
}
