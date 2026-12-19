<?php

namespace App\Movil\Nucleo\Activacion;

class Seccion
{
    public $id;
    public $nombre;
    public $nivel;
    public $ciclo;

    public function __construct($id, $nombre, $nivel, $ciclo)
    {
        $this->id = (int) $id;
        $this->nombre = $nombre;
        $this->nivel = (int) $nivel;
        $this->ciclo = (int) $ciclo;
    }
}
