<?php

namespace App\Movil\Nucleo\Pagos;

interface Pagos
{
    /**
     * De las inscripciones activas: todo lo que falta pagar y, solo del ciclo $anio, lo que ya se pagó.
     *
     * @param int[] $alumnosIds
     * @return array por id de alumno, sus Cobro[] del vencimiento más viejo al más nuevo; vacío si no tiene
     */
    public function cobrosDe(array $alumnosIds, $anio);
}
