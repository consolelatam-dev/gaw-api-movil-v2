<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Tarea;

/** Una tarea abierta por su docente: sus datos y lo que entregó cada alumno. */
class TareaConEntregas
{
    /** La ventana de editar la necesita para ofrecer los temas de la misma unidad. */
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
