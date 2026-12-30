<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;

class PuertaDelChat
{
    const ROLES_CON_CHAT = ['alumno', 'docente'];

    private $encendido;

    /** @param bool $encendido si el colegio tiene el chat encendido */
    public function __construct($encendido)
    {
        $this->encendido = $encendido;
    }

    public function abiertaPara(Usuario $usuario)
    {
        return $this->encendido && $this->tieneRol($usuario);
    }

    /** Va antes de cualquier consulta: con el chat apagado, sus tablas pueden no existir todavía. */
    public function revisar(Usuario $usuario)
    {
        $this->revisarEncendido();
        if (!$this->tieneRol($usuario)) {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }
    }

    public function revisarEncendido()
    {
        if (!$this->encendido) {
            throw new Rechazo(Rechazo::CHAT_APAGADO);
        }
    }

    private function tieneRol(Usuario $usuario)
    {
        return in_array($usuario->rol(), self::ROLES_CON_CHAT, true);
    }
}
