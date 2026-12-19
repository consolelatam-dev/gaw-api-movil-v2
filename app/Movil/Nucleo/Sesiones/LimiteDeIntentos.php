<?php

namespace App\Movil\Nucleo\Sesiones;

interface LimiteDeIntentos
{
    /** @return int segundos que faltan para poder intentar; 0 si ya se puede */
    public function segundosDeEspera($correo);

    public function anotarFallo($correo);

    public function olvidar($correo);
}
