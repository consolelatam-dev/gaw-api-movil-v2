<?php

namespace App\Movil\Nucleo\Chat;

interface Conversaciones
{
    /** @return int cuántas conversaciones de esa persona tienen algo sin leer, no cuántos mensajes */
    public function conAlgoSinLeer($usuarioId);
}
