<?php

namespace App\Movil\Nucleo;

interface LimiteDeIntentos
{
    /** @return int segundos que faltan para poder intentar; 0 si ya se puede */
    public function segundosDeEspera($quien);

    public function anotarFallo($quien);

    public function olvidar($quien);
}
