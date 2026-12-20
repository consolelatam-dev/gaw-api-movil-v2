<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Cursos\Entrega;

class EntregaDeAlumno
{
    /** @var Alumno */
    public $alumno;
    /** @var Entrega */
    public $entrega;

    public function __construct(Alumno $alumno, Entrega $entrega)
    {
        $this->alumno = $alumno;
        $this->entrega = $entrega;
    }
}
