<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Sesiones\Usuario;

class VerSinLeer
{
    const ROLES_CON_CHAT = ['alumno', 'docente'];

    private $conversaciones;
    private $encendido;

    /** @param bool $encendido si el colegio tiene el chat encendido */
    public function __construct(Conversaciones $conversaciones, $encendido)
    {
        $this->conversaciones = $conversaciones;
        $this->encendido = $encendido;
    }

    /**
     * Sin chat no consulta la base: las tablas pueden no existir todavía.
     *
     * @return array ['activo' => bool, 'sinLeer' => int]
     */
    public function ejecutar(Usuario $usuario)
    {
        if (!$this->encendido || !in_array($usuario->rol(), self::ROLES_CON_CHAT, true)) {
            return ['activo' => false, 'sinLeer' => 0];
        }

        return ['activo' => true, 'sinLeer' => $this->conversaciones->conAlgoSinLeer($usuario->id)];
    }
}
