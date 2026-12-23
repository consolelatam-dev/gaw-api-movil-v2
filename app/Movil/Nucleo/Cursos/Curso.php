<?php

namespace App\Movil\Nucleo\Cursos;

class Curso
{
    public $id;
    public $nombre;
    /** @var Unidad[] */
    public $unidades = [];
    /** El curso en esa sección (docente_cursos). El id es la materia y no alcanza. */
    public $clase;

    public function __construct($id, $nombre)
    {
        $this->id = (int) $id;
        $this->nombre = trim($nombre);
    }
}
