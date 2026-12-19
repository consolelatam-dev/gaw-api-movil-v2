<?php

namespace App\Movil\Nucleo\Sesiones;

interface Cuentas
{
    /** @return array|null ['usuario' => Usuario, 'claveCifrada' => string|null] */
    public function buscarPorCorreo($correo);
}
