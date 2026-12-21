<?php

namespace App\Movil\Nucleo\Comentarios;

use DateTimeInterface;

/** Un comentario de una tarea, como lo ve cualquiera de la clase (regla 85). */
class Comentario
{
    public $id;
    public $texto;
    /** @var DateTimeInterface */
    public $fecha;
    /** Nombres y apellidos de quien lo escribió (regla 87). */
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
