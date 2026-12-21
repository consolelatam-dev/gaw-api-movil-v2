<?php

namespace App\Movil\Nucleo\Docencia;

use DateTimeInterface;

/** Las notas que pone el docente en las tareas. */
interface Calificaciones
{
    /**
     * Solo si el alumno está activo en la sección del curso y tiene la tarea asignada.
     * La tarea ya debe estar revisada como suya del docente.
     *
     * @return EntregaPorCalificar|null
     */
    public function entregaDe($tareaId, $alumnoId);

    /**
     * Pone la nota solo si sigue entregada o calificada y con la nota de antes, en un solo paso (regla 77).
     *
     * @param int|null $centavosAntes la nota que vio el docente, por 100; null si no tenía
     * @return bool false si mientras tanto cambió
     */
    public function ponerNota($asignacionId, $centavosAntes, $nota, DateTimeInterface $ahora);
}
