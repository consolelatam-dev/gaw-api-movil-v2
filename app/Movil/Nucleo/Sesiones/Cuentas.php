<?php

namespace App\Movil\Nucleo\Sesiones;

use DateTimeInterface;

interface Cuentas
{
    const NINGUNA_SESION = '';

    /** @return array|null ['usuario' => Usuario, 'claveCifrada' => string|null] */
    public function buscarPorCorreo($correo);

    /** @return string|null la contraseña cifrada; null si la cuenta no tiene */
    public function claveCifrada($usuarioId);

    /** @param array $datos los que cambian: nombres, apellidos, correo, telefonos, direccion y foto */
    public function guardarDatos($usuarioId, array $datos, DateTimeInterface $ahora);

    public function cambiarClave($usuarioId, $claveCifrada, $huellaQueSigue, DateTimeInterface $ahora);

    /**
     * Lo que se hace siempre que cambia la clave, por cualquier camino: cierra las sesiones de la persona menos la de
     * [huellaQueSigue], esos teléfonos dejan de recibir avisos, y el enlace para elegir otra clave deja de servir.
     */
    public function cerrarAccesos($usuarioId, $huellaQueSigue, DateTimeInterface $ahora);

    public function anularEnlaceDeClave($usuarioId, DateTimeInterface $ahora);
}
