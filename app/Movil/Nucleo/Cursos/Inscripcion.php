<?php

namespace App\Movil\Nucleo\Cursos;

/** Un alumno en un grado, durante un ciclo. */
class Inscripcion
{
    public $id;
    public $ciclo;
    public $gradoId;
    public $grado;

    public function __construct($id, $ciclo, $gradoId, $grado)
    {
        $this->id = (int) $id;
        $this->ciclo = (int) $ciclo;
        $this->gradoId = (int) $gradoId;
        $this->grado = $grado;
    }
}
