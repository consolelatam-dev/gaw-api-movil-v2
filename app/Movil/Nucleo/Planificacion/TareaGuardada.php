<?php

namespace App\Movil\Nucleo\Planificacion;

use DateTimeInterface;

class TareaGuardada
{
    public $id;
    public $temaId;
    /** @var DateTimeInterface */
    public $vence;
    /** @var int|null la nota más alta que ya tiene, en centésimas; null si nadie tiene nota */
    public $notaMasAlta;

    public function __construct($id, $temaId, DateTimeInterface $vence, $notaMasAlta)
    {
        $this->id = (int) $id;
        $this->temaId = (int) $temaId;
        $this->vence = $vence;
        $this->notaMasAlta = $notaMasAlta === null ? null : (int) round($notaMasAlta * 100);
    }
}
