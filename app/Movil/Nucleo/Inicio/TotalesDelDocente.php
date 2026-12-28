<?php

namespace App\Movil\Nucleo\Inicio;

class TotalesDelDocente
{
    public $grados;
    public $cursos;
    public $estudiantes;
    public $faltas;

    public function __construct($grados, $cursos, $estudiantes, $faltas)
    {
        $this->grados = (int) $grados;
        $this->cursos = (int) $cursos;
        $this->estudiantes = (int) $estudiantes;
        $this->faltas = (int) $faltas;
    }
}
