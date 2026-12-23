<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Claves\EnlacesDeClave;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Cuentas;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class EnlacesDeClaveEnMySql implements EnlacesDeClave
{
    const FORMATO = 'Y-m-d H:i:s';
    /** Las sesiones de la app se cierran todas: aquí no hay ninguna que deba seguir abierta. */
    const NINGUNA_SESION = '';

    private $cuentas;

    public function __construct(Cuentas $cuentas)
    {
        $this->cuentas = $cuentas;
    }

    public function guardar($usuarioId, $huella, DateTimeInterface $ahora, DateTimeInterface $venceEn)
    {
        DB::insert(
            'INSERT INTO enlaces_de_clave (user_id, huella, creado_en, vence_en)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                huella = VALUES(huella), creado_en = VALUES(creado_en), vence_en = VALUES(vence_en), usado_en = NULL',
            [$usuarioId, $huella, $ahora->format(self::FORMATO), $venceEn->format(self::FORMATO)]
        );
    }

    public function sirve($huella, DateTimeInterface $ahora)
    {
        return $this->vigente($huella, $ahora) !== null;
    }

    public function usar($huella, $claveCifrada, DateTimeInterface $ahora)
    {
        DB::transaction(function () use ($huella, $claveCifrada, $ahora) {
            // La fila queda apartada hasta terminar: dos pestañas a la vez no pueden usar el mismo enlace
            $enlace = $this->vigente($huella, $ahora, 'FOR UPDATE');
            if (!$enlace) {
                throw new Rechazo(Rechazo::ENLACE_NO_SIRVE);
            }

            DB::update(
                'UPDATE enlaces_de_clave SET usado_en = ? WHERE user_id = ?',
                [$ahora->format(self::FORMATO), $enlace->user_id]
            );
            $this->cuentas->cambiarClave($enlace->user_id, $claveCifrada, self::NINGUNA_SESION, $ahora);
        });
    }

    private function vigente($huella, DateTimeInterface $ahora, $bloqueo = '')
    {
        return DB::selectOne(
            "SELECT e.user_id
               FROM enlaces_de_clave e
               JOIN users u ON u.id = e.user_id
              WHERE e.huella = ? AND e.usado_en IS NULL AND e.vence_en > ? AND u.deleted_at IS NULL
              $bloqueo",
            [$huella, $ahora->format(self::FORMATO)]
        );
    }
}
