<?php

namespace App\Movil\Nucleo;

/** Cuenta los fallos de alguien: un correo, o la conexión desde la que llama. */
interface LimiteDeIntentos
{
    /** @return int segundos que faltan para poder intentar; 0 si ya se puede */
    public function segundosDeEspera($quien);

    public function anotarFallo($quien);

    public function olvidar($quien);
}
