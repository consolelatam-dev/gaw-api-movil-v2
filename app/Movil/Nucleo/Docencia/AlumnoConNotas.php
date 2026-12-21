<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Notas\NotasPorUnidad;

class AlumnoConNotas
{
    public $alumno;
    public $notas;

    public function __construct(Alumno $alumno, NotasPorUnidad $notas)
    {
        $this->alumno = $alumno;
        $this->notas = $notas;
    }
}
