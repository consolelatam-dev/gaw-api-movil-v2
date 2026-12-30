<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Sesiones\Usuario;

class VerSinLeer
{
    private $puerta;
    private $conversaciones;

    public function __construct(PuertaDelChat $puerta, Conversaciones $conversaciones)
    {
        $this->puerta = $puerta;
        $this->conversaciones = $conversaciones;
    }

    /**
     * Sin chat no consulta la base: las tablas pueden no existir todavía.
     *
     * @return array ['activo' => bool, 'sinLeer' => int]
     */
    public function ejecutar(Usuario $usuario)
    {
        if (!$this->puerta->abiertaPara($usuario)) {
            return ['activo' => false, 'sinLeer' => 0];
        }

        return ['activo' => true, 'sinLeer' => $this->conversaciones->conAlgoSinLeer($usuario->id)];
    }
}
