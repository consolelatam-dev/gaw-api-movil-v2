<?php

namespace App\Movil\Nucleo\Docencia;

use DateTimeInterface;

interface Calificaciones
{
    /**
     * @return EntregaPorCalificar|null
     */
    public function entregaDe($tareaId, $alumnoId);

    /**
     * Pone la nota solo si sigue entregada o calificada y con la nota de antes, en un solo paso.
     *
     * @param int|null $centavosAntes la nota que vio el docente, por 100; null si no tenía
     * @return bool false si mientras tanto cambió
     */
    public function ponerNota($asignacionId, $centavosAntes, $nota, DateTimeInterface $ahora);
}
