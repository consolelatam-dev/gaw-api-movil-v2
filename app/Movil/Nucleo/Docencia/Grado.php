<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Curso;

/** Un grado con su sección, como "Primero Básico A", y los cursos que el docente da ahí. */
class Grado
{
    /** El de la sección: dos secciones del mismo grado tienen distinto id. */
    public $id;
    public $nombre;
    /** @var Curso[] */
    public $cursos = [];

    public function __construct($id, $nombre)
    {
        $this->id = (int) $id;
        $this->nombre = trim($nombre);
    }
}
