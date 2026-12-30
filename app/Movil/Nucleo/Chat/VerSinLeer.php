<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Sesiones\Usuario;

class VerSinLeer
{
    private $puerta;
    private $conversaciones;
    private $tiempoReal;

    public function __construct(PuertaDelChat $puerta, Conversaciones $conversaciones, TiempoReal $tiempoReal)
    {
        $this->puerta = $puerta;
        $this->conversaciones = $conversaciones;
        $this->tiempoReal = $tiempoReal;
    }

    /**
     * Sin chat no consulta la base: las tablas pueden no existir todavía.
     *
     * @return array ['activo' => bool, 'sinLeer' => int, 'tiempoReal' => string|null]
     */
    public function ejecutar(Usuario $usuario)
    {
        if (!$this->puerta->abiertaPara($usuario)) {
            return ['activo' => false, 'sinLeer' => 0, 'tiempoReal' => null];
        }

        return [
            'activo' => true,
            'sinLeer' => $this->conversaciones->conAlgoSinLeer($usuario->id),
            'tiempoReal' => $this->tiempoReal->direccion(),
        ];
    }
}
