<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Tarea;

class TareaConEntregas
{
    public $unidadId;
    /** @var Tarea */
    public $tarea;
    /** @var EntregaDeAlumno[] */
    public $entregas;

    public function __construct($unidadId, Tarea $tarea, array $entregas)
    {
        $this->unidadId = (int) $unidadId;
        $this->tarea = $tarea;
        $this->entregas = $entregas;
    }
}
