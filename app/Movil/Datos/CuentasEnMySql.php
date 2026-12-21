<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;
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

    public function claveCifrada($usuarioId)
    {
        return DB::table('users')->where('id', $usuarioId)->whereNull('deleted_at')->value('password');
    }

    public function cambiarClave($usuarioId, $claveCifrada, $huellaQueSigue, DateTimeInterface $ahora)
    {
        DB::transaction(function () use ($usuarioId, $claveCifrada, $huellaQueSigue, $ahora) {
            // remember_token en null cierra también la app Flutter (/mobile lo revisa) y el "recordarme" de la web
            DB::update(
                'UPDATE users SET password = ?, remember_token = NULL, updated_at = ? WHERE id = ?',
                [$claveCifrada, $ahora->format('Y-m-d H:i:s'), $usuarioId]
            );
            DB::delete('DELETE FROM sesiones_movil WHERE user_id = ? AND huella <> ?', [$usuarioId, $huellaQueSigue]);
        });
    }
}
