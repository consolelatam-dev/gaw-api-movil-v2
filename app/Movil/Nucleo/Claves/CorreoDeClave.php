<?php

namespace App\Movil\Nucleo\Claves;

use App\Movil\Nucleo\Sesiones\Usuario;

interface CorreoDeClave
{
    /** Lanza Rechazo si el correo no pudo salir. */
    public function enviar(Usuario $usuario, $token);
}
