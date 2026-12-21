<?php

namespace App\Movil\Nucleo\Sesiones;

use DateTimeInterface;

interface Cuentas
{
    /** @return array|null ['usuario' => Usuario, 'claveCifrada' => string|null] */
    public function buscarPorCorreo($correo);

    /** @return string|null la contraseña cifrada; null si la cuenta no tiene */
    public function claveCifrada($usuarioId);

    /** Guarda la clave nueva y cierra todas las sesiones de la persona menos la de [huellaQueSigue]. */
    public function cambiarClave($usuarioId, $claveCifrada, $huellaQueSigue, DateTimeInterface $ahora);
}
