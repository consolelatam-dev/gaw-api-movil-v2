<?php

namespace App\Movil\Nucleo\Cursos;

class Curso
{
    public $id;
    public $nombre;
    /** @var Unidad[] */
    public $unidades = [];

    public function __construct($id, $nombre)
    {
        $this->id = (int) $id;
        $this->nombre = trim($nombre);
    }
}
