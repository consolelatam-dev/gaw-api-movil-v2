<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Notas\NotasPorUnidad;

class AlumnoConNotas
{
    public $alumno;
    public $notas;
    public $fichaId;
    public $notaId;
    /** La web cerró sus notas (finalizar_ingreso_bimestres). */
    public $cerrada;

    public function __construct(Alumno $alumno, NotasPorUnidad $notas, $fichaId = null, $notaId = null, $cerrada = false)
    {
        $this->alumno = $alumno;
        $this->notas = $notas;
        $this->fichaId = $fichaId === null ? null : (int) $fichaId;
        $this->notaId = $notaId === null ? null : (int) $notaId;
        $this->cerrada = (bool) $cerrada;
    }
}
