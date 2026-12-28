<?php

namespace App\Movil\Nucleo\Avisos;

class AvisoPorEnviar
{
    public $id;
    public $usuarioId;
    public $intento;

    public function __construct($id, $usuarioId, $intento)
    {
        $this->id = (int) $id;
        $this->usuarioId = (int) $usuarioId;
        $this->intento = (int) $intento;
    }
}
