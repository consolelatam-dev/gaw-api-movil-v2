<?php

namespace App\Movil\Nucleo\Cursos;

use DateTimeInterface;

/** Hasta cuándo se puede entregar. Lo comparten lo que se muestra y lo que se revisa al recibir un archivo. */
trait ConPlazo
{
    /** @var DateTimeInterface|null */
    public $abre;
    /** @var DateTimeInterface|null */
    public $vence;
    public $aceptaAtrasos;

    public function todaviaNoAbre(DateTimeInterface $ahora)
    {
        return $this->abre && $ahora < $this->abre;
    }

    public function vencio(DateTimeInterface $ahora)
    {
        return $this->vence && $ahora > $this->vence;
    }

    public function yaNoSeEntrega(DateTimeInterface $ahora)
    {
        return $this->vencio($ahora) && !$this->aceptaAtrasos;
    }
}
