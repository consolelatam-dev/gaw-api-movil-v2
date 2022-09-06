<?php

namespace App\Interfaces;

use App\Recibos;

interface FelInterface
{
    public function toSign(Recibos $recibos);

    public function toCancelSign(Recibos $recibos, $motivoAnulacion);
}
