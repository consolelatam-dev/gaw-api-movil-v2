<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\Usuario;
use Illuminate\Support\Facades\DB;

class CuentasEnMySql implements Cuentas
{
    public function buscarPorCorreo($correo)
    {
        $fila = DB::selectOne(
            'SELECT id, first_name, last_name, email, role, password
               FROM users
              WHERE email = ? AND deleted_at IS NULL',
            [$correo]
        );

        if (!$fila) {
            return null;
        }

        return [
            'usuario' => new Usuario($fila->id, $fila->first_name, $fila->last_name, $fila->email, $fila->role),
            'claveCifrada' => $fila->password,
        ];
    }
}
