<?php

namespace App\Movil\Nucleo\Sesiones;

use DateTimeInterface;

interface Cuentas
{
    /** Al cambiar la clave desde la web no hay ninguna sesión de la app que deba seguir abierta. */
    const NINGUNA_SESION = '';

    /** @return array|null ['usuario' => Usuario, 'claveCifrada' => string|null] */
    public function buscarPorCorreo($correo);

    /** @return string|null la contraseña cifrada; null si la cuenta no tiene */
    public function claveCifrada($usuarioId);

    /** @param array $datos los que cambian: nombres, apellidos, correo, telefonos, direccion y foto */
    public function guardarDatos($usuarioId, array $datos, DateTimeInterface $ahora);

    /** Guarda la clave nueva y cierra todas las sesiones de la persona menos la de [huellaQueSigue]. */
    public function cambiarClave($usuarioId, $claveCifrada, $huellaQueSigue, DateTimeInterface $ahora);
}
