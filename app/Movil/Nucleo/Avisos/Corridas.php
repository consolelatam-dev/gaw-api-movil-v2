<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeImmutable;
use DateTimeInterface;

/** Cuándo terminó bien por última vez el envío automático. */
interface Corridas
{
    public function anotar(DateTimeInterface $terminoEn);

    /** @return DateTimeImmutable|null null si nunca corrió */
    public function ultima();
}
