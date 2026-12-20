<?php

namespace App\Movil\Nucleo\Cursos;

class Unidad
{
    public $id;
    public $nombre;

    public function __construct($id, $nombre)
    {
        $this->id = (int) $id;
        $this->nombre = trim($nombre);
    }
}
