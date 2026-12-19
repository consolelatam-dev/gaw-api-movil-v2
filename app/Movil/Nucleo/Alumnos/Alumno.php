<?php

namespace App\Movil\Nucleo\Alumnos;

class Alumno
{
    public $id;
    public $nombres;
    public $apellidos;

    public function __construct($id, $nombres, $apellidos)
    {
        $this->id = (int) $id;
        $this->nombres = trim($nombres);
        $this->apellidos = trim($apellidos);
    }
}
