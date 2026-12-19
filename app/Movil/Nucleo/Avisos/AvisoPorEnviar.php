<?php

namespace App\Movil\Nucleo\Avisos;

/** Un aviso en espera que este proceso apartó para enviarlo. */
class AvisoPorEnviar
{
    public $id;
    public $usuarioId;
    /** Cuál intento es este: el primero es 1. */
    public $intento;

    public function __construct($id, $usuarioId, $intento)
    {
        $this->id = (int) $id;
        $this->usuarioId = (int) $usuarioId;
        $this->intento = (int) $intento;
    }
}
