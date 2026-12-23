<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Activacion\Codigos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class CodigosEnMySql implements Codigos
{
    const FORMATO = 'Y-m-d H:i:s';
    const VALOR_REPETIDO = 1062;

    private $cuentas;

    public function __construct(Cuentas $cuentas)
    {
        $this->cuentas = $cuentas;
    }

    public function buscarPersona($usuarioId)
    {
        return $this->usuario(DB::selectOne(
            'SELECT id, first_name, last_name, email, role FROM users WHERE id = ? AND deleted_at IS NULL',
            [$usuarioId]
        ));
    }

    public function guardar(array $huellas, $autorId, DateTimeInterface $ahora, DateTimeInterface $venceEn)
    {
        $creado = $ahora->format(self::FORMATO);
        $vence = $venceEn->format(self::FORMATO);
        $codigos = $registro = [];
        foreach ($huellas as $usuarioId => $huella) {
            array_push($codigos, $usuarioId, $huella, $creado, $vence);
            array_push($registro, $usuarioId, $autorId, $creado);
        }

        DB::transaction(function () use ($huellas, $codigos, $registro) {
            DB::insert(
                'INSERT INTO codigos_activacion (user_id, huella, creado_en, vence_en)
                 VALUES ' . $this->filas('(?, ?, ?, ?)', $huellas) . '
                 ON DUPLICATE KEY UPDATE
                    huella = VALUES(huella), creado_en = VALUES(creado_en), vence_en = VALUES(vence_en), usado_en = NULL',
                $codigos
            );
            DB::insert(
                'INSERT INTO codigos_generados (user_id, generado_por, generado_en)
                 VALUES ' . $this->filas('(?, ?, ?)', $huellas),
                $registro
            );
        });
    }

    private function filas($fila, array $huellas)
    {
        return implode(', ', array_fill(0, count($huellas), $fila));
    }

    public function buscarDueno($huella, DateTimeInterface $ahora)
    {
        return $this->usuario($this->vigente($huella, $ahora));
    }

    public function activar($huella, $correo, $claveCifrada, DateTimeInterface $ahora)
    {
        DB::transaction(function () use ($huella, $correo, $claveCifrada, $ahora) {
            // La fila queda apartada hasta terminar: dos teléfonos a la vez no pueden usar el mismo código
            $dueno = $this->vigente($huella, $ahora, 'FOR UPDATE');
            if (!$dueno) {
                throw new Rechazo(Rechazo::CODIGO_NO_SIRVE);
            }

            $fecha = $ahora->format(self::FORMATO);
            $this->cambiarCuenta($dueno->id, $correo, $claveCifrada, $fecha);
            DB::update('UPDATE codigos_activacion SET usado_en = ? WHERE user_id = ?', [$fecha, $dueno->id]);
            $this->cuentas->cerrarAccesos($dueno->id, Cuentas::NINGUNA_SESION, $ahora);
        });
    }

    private function cambiarCuenta($usuarioId, $correo, $claveCifrada, $fecha)
    {
        try {
            DB::update(
                'UPDATE users SET email = ?, password = ?, updated_at = ? WHERE id = ?',
                [$correo, $claveCifrada, $fecha, $usuarioId]
            );
        } catch (QueryException $e) {
            if ((int) $e->errorInfo[1] !== self::VALOR_REPETIDO) {
                throw $e;
            }
            throw new Rechazo(Rechazo::CORREO_OCUPADO);
        }
    }

    private function vigente($huella, DateTimeInterface $ahora, $bloqueo = '')
    {
        return DB::selectOne(
            "SELECT u.id, u.first_name, u.last_name, u.email, u.role
               FROM codigos_activacion c
               JOIN users u ON u.id = c.user_id
              WHERE c.huella = ? AND c.usado_en IS NULL AND c.vence_en > ? AND u.deleted_at IS NULL
              $bloqueo",
            [$huella, $ahora->format(self::FORMATO)]
        );
    }

    private function usuario($fila)
    {
        return $fila
            ? new Usuario($fila->id, $fila->first_name, $fila->last_name, $fila->email, $fila->role)
            : null;
    }
}
