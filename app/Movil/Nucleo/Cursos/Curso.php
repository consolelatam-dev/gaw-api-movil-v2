<?php

namespace App\Movil\Nucleo\Cursos;

class Curso
{
    public $id;
    public $nombre;
    /** @var Unidad[] */
    public $unidades = [];
    /** Solo en los del docente: el curso en esa sección (docente_cursos). El id es la materia y no alcanza. */
    public $clase;

    public function __construct($id, $nombre)
    {
        $this->id = (int) $id;
        $this->nombre = trim($nombre);
    }
}
