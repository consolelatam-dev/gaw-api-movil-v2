<?php

namespace App\Movil\Nucleo\Chat;

/** Una fila de la lista, como la ve una de las dos personas. */
class ConversacionEnLista
{
    public $id;
    public $curso;
    public $grado;
    public $ciclo;
    /** El nombre de la otra persona. */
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
