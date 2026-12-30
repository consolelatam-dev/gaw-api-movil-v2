<?php

namespace App\Movil\Nucleo\Chat\Revision;

class AlumnoEncontrado
{
    public $id;
    public $nombre;
    public $carnet;
    public $deBaja;
    public $conversaciones;

    public function __construct($id, $nombre, $carnet, $deBaja, $conversaciones)
    {
        $this->id = (int) $id;
        $this->nombre = $nombre;
        $this->carnet = $carnet;
        $this->deBaja = (bool) $deBaja;
        $this->conversaciones = (int) $conversaciones;
    }
}
