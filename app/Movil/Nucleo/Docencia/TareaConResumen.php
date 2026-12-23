<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Tarea;

/** Lo que el docente ve de una tarea sin abrirla. */
class TareaConResumen
{
    /** @var Tarea */
    public $tarea;
    /** Cuántos alumnos activos de la sección la tienen. */
    public $asignados;
    /** Cuántos de ellos ya entregaron, calificados o no. */
    public $entregaron;
    /** Cuántas de esas entregas todavía no tienen nota. */
    public $porCalificar;

    public function __construct(Tarea $tarea, $asignados, $entregaron, $calificadas)
    {
        $this->tarea = $tarea;
        $this->asignados = (int) $asignados;
        $this->entregaron = (int) $entregaron;
        $this->porCalificar = (int) $entregaron - (int) $calificadas;
    }
}
