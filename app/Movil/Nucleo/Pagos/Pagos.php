<?php

namespace App\Movil\Nucleo\Pagos;

interface Pagos
{
    /**
     * De las inscripciones activas: todo lo que falta pagar y, solo del ciclo $anio, lo que ya se pagó.
     *
     * @return Cobro[] del vencimiento más viejo al más nuevo
     */
    public function cobros($alumnoId, $anio);
}
