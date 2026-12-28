<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Tarea;

class TareaConResumen
{
    /** @var Tarea */
    public $tarea;
    public $asignados;
    public $entregaron;
    public $porCalificar;

    public function __construct(Tarea $tarea, $asignados, $entregaron, $calificadas)
    {
        $this->tarea = $tarea;
        $this->asignados = (int) $asignados;
        $this->entregaron = (int) $entregaron;
        $this->porCalificar = (int) $entregaron - (int) $calificadas;
    }
}
