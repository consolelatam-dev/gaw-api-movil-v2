<?php

namespace App\Movil\Nucleo\Cursos;

class Tema
{
    public $id;
    public $titulo;
    public $descripcion;
    public $puntos;
    /** @var array Tarea para el alumno, TareaConResumen para el docente */
    public $tareas = [];

    public function __construct($id, $titulo, $descripcion, $puntos)
    {
        $this->id = (int) $id;
        $this->titulo = trim($titulo);
        $this->descripcion = trim($descripcion);
        $this->puntos = (int) $puntos;
    }
}
