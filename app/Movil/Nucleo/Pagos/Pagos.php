<?php

namespace App\Movil\Nucleo\Pagos;

interface Pagos
{
    /**
     * @param int[] $alumnosIds
     * @return array por id de alumno, sus Cobro[] del vencimiento más viejo al más nuevo; vacío si no tiene
     */
    public function cobrosDe(array $alumnosIds, $anio);
}
