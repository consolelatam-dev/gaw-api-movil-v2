<?php

namespace App\Movil\Nucleo\Chat;

class ConversacionEnLista
{
    public $id;
    public $curso;
    public $grado;
    public $ciclo;
    public $con;
    public $sinLeer;
    /** @var Mensaje */
    public $ultimo;

    public function __construct($id, $curso, $grado, $ciclo, $con, $sinLeer, Mensaje $ultimo)
    {
        $this->id = (int) $id;
        $this->curso = trim($curso);
        $this->grado = trim($grado);
        $this->ciclo = (int) $ciclo;
        $this->con = $con;
        $this->sinLeer = (int) $sinLeer;
        $this->ultimo = $ultimo;
    }
}
