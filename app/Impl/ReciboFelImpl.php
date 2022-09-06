<?php

namespace App\Impl;

use App\Interfaces\FelInterface;
use App\Recibos;
use App\Fel\ServiceFel;
use App\Fel\ReciboFel;

class ReciboFelImpl implements FelInterface
{
    public function toSign(Recibos $recibos)
    {
        $xml = ReciboFel::xml($recibos);
        return ServiceFel::procesoUnificado($xml, $recibos->no_recibo);
    }

    public function toCancelSign(Recibos $recibos, $motivoAnulacion){
        $xml = ReciboFel::xmlNull($recibos, $motivoAnulacion);
        return ServiceFel::procesoUnificado($xml, $recibos->no_recibo);
    }
}