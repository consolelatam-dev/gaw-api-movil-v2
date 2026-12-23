<?php

namespace App\Traits;

use App\Cuentas\PermisoDeCuenta;
use App\User;
use Auth;
use Hashids;

/** Corta el pedido de quien no puede crear o cambiar esa cuenta. Se llama fuera del try de cada método. */
trait ExigePermisoDeCuenta
{
    use RechazaPedidos;

    private function exigirCrearCuenta($rol)
    {
        if (!(new PermisoDeCuenta)->crea(Auth::user(), $rol)) {
            $this->rechazar(403, 'Solo un administrador puede crear cuentas de administrador o de secretaría.');
        }
    }

    /** Si la cuenta no existe, sigue: cada método ya responde a eso. */
    private function exigirCambiarCuenta($cuentaHash, $rolNuevo = null)
    {
        $id = Hashids::decode($cuentaHash);
        $cuenta = $id ? User::find($id[0]) : null;
        if ($cuenta && !(new PermisoDeCuenta)->cambia(Auth::user(), $cuenta, $rolNuevo)) {
            $this->rechazar(403, 'Solo un administrador puede cambiar esa cuenta o su rol.');
        }
    }
}
