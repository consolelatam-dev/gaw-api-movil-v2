<?php

namespace App\Movil\Nucleo\Claves;

use App\Movil\Nucleo\Sesiones\Usuario;

interface CorreoDeClave
{
    public function enviar(Usuario $usuario, $token);
}
