<?php

namespace App\Cuentas;

use App\User;

/**
 * Quién puede crear, editar o borrar una cuenta. Las de administrador y de secretaría las maneja solo un administrador,
 * y solo él cambia un rol: si no, cualquiera que registre alumnos podría volverse administrador.
 */
class PermisoDeCuenta
{
    const ADMINISTRADOR = 1;
    const SECRETARIA = 2;

    /** Sin rol no se deja: la columna pone 2 (secretaría) cuando nadie lo dice. */
    public function crea(User $quien, $rol)
    {
        return $quien->isAdmin() || (is_numeric($rol) && !$this->esReservado($rol));
    }

    /** @param mixed $rolNuevo null si el pedido no lo trae. Mandar el mismo que ya tiene no es un cambio. */
    public function cambia(User $quien, User $cuenta, $rolNuevo = null)
    {
        return $quien->isAdmin()
            || (!$this->esReservado($cuenta->role) && ($rolNuevo === null || $rolNuevo == $cuenta->role));
    }

    private function esReservado($rol)
    {
        return in_array((int) $rol, [self::ADMINISTRADOR, self::SECRETARIA], true);
    }
}
