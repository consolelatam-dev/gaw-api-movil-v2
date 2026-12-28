<?php

namespace App\Movil\Nucleo\Comentarios;

use DateTimeInterface;

class Comentario
{
    public $id;
    public $texto;
    /** @var DateTimeInterface */
    public $fecha;
    public $autor;
    public $esDelDocente;

    public function __construct($id, $texto, DateTimeInterface $fecha, $autor, $esDelDocente)
    {
        $this->id = (int) $id;
        $this->texto = $texto;
        $this->fecha = $fecha;
        $this->autor = $autor;
        $this->esDelDocente = (bool) $esDelDocente;
    }
}
