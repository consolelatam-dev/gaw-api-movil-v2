<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeImmutable;
use DateTimeInterface;

interface Corridas
{
    public function anotar(DateTimeInterface $terminoEn);

    /** @return DateTimeImmutable|null null si nunca corrió */
    public function ultima();
}
