<?php

namespace App\Movil\Nucleo\Docencia;

/** Lo que el docente necesita saber de una unidad antes de abrirla. */
class ResumenDeUnidad
{
    /** Entregas sin nota, de alumnos activos en la sección. */
    public $porCalificar;
    /** Si alguna de sus tareas ya abrió. */
    public $empezo;

    public function __construct($porCalificar, $empezo)
    {
        $this->porCalificar = (int) $porCalificar;
        $this->empezo = (bool) $empezo;
    }
}
