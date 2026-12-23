<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class CuentasEnMySql implements Cuentas
{
    /** Cómo se llama cada dato en la tabla users. */
    const COLUMNAS = [
        'nombres' => 'first_name', 'apellidos' => 'last_name', 'correo' => 'email',
        'telefonos' => 'telefonos', 'direccion' => 'direccion', 'foto' => 'foto',
    ];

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

    public function guardarDatos($usuarioId, array $datos, DateTimeInterface $ahora)
    {
        $fila = ['updated_at' => $ahora->format('Y-m-d H:i:s')];
        foreach ($datos as $dato => $valor) {
            $fila[self::COLUMNAS[$dato]] = $valor;
        }

        try {
            DB::transaction(function () use ($usuarioId, $datos, $fila, $ahora) {
                if (isset($datos['correo'])) {
                    $this->anularEnlaceDeClave($usuarioId, $ahora);
                }
                DB::table('users')->where('id', $usuarioId)->update($fila);
            });
        } catch (QueryException $e) {
            // Lo decide la base, que también cuenta a los borrados y a quien guarda en el mismo momento
            if ((int) $e->errorInfo[1] !== CodigosEnMySql::VALOR_REPETIDO) {
                throw $e;
            }
            throw Rechazo::enCampo(Rechazo::CORREO_OCUPADO, 'correo');
        }
    }

    public function cambiarClave($usuarioId, $claveCifrada, $huellaQueSigue, DateTimeInterface $ahora)
    {
        DB::transaction(function () use ($usuarioId, $claveCifrada, $huellaQueSigue, $ahora) {
            $this->cerrarAccesos($usuarioId, $huellaQueSigue, $ahora);
            DB::update(
                'UPDATE users SET password = ?, updated_at = ? WHERE id = ?',
                [$claveCifrada, $ahora->format('Y-m-d H:i:s'), $usuarioId]
            );
        });
    }

    public function cerrarAccesos($usuarioId, $huellaQueSigue, DateTimeInterface $ahora)
    {
        DB::transaction(function () use ($usuarioId, $huellaQueSigue, $ahora) {
            $this->anularEnlaceDeClave($usuarioId, $ahora);
            // Cierra también la app Flutter (al abrirse, /mobile lo revisa) y el "recordarme" de la web
            DB::update('UPDATE users SET remember_token = NULL WHERE id = ?', [$usuarioId]);
            DB::delete('DELETE FROM sesiones_movil WHERE user_id = ? AND huella <> ?', [$usuarioId, $huellaQueSigue]);
            DB::delete('DELETE FROM dispositivos WHERE user_id = ? AND sesion_huella <> ?', [$usuarioId, $huellaQueSigue]);
        });
    }

    public function anularEnlaceDeClave($usuarioId, DateTimeInterface $ahora)
    {
        DB::update(
            'UPDATE enlaces_de_clave SET usado_en = ? WHERE user_id = ? AND usado_en IS NULL',
            [$ahora->format('Y-m-d H:i:s'), $usuarioId]
        );
    }
}
