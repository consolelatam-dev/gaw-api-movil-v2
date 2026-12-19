<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Sesiones\Sesiones;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class SesionesEnMySql implements Sesiones
{
    const FORMATO = 'Y-m-d H:i:s';

    public function abrir($usuarioId, $huella, DateTimeInterface $ahora, DateTimeInterface $venceEn)
    {
        // De paso se borran las vencidas de esta persona, para que la tabla no crezca sin fin
        DB::delete(
            'DELETE FROM sesiones_movil WHERE user_id = ? AND vence_en <= ?',
            [$usuarioId, $ahora->format(self::FORMATO)]
        );
        DB::insert(
            'INSERT INTO sesiones_movil (user_id, huella, creada_en, vence_en) VALUES (?, ?, ?, ?)',
            [$usuarioId, $huella, $ahora->format(self::FORMATO), $venceEn->format(self::FORMATO)]
        );
    }

    public function buscarVigente($huella, DateTimeInterface $ahora)
    {
        $fila = DB::selectOne(
            'SELECT u.id, u.first_name, u.last_name, u.email, u.role, s.vence_en
               FROM sesiones_movil s
               JOIN users u ON u.id = s.user_id
              WHERE s.huella = ? AND s.vence_en > ? AND u.deleted_at IS NULL',
            [$huella, $ahora->format(self::FORMATO)]
        );

        if (!$fila) {
            return null;
        }

        return [
            'usuario' => new Usuario($fila->id, $fila->first_name, $fila->last_name, $fila->email, $fila->role),
            'venceEn' => new DateTimeImmutable($fila->vence_en),
        ];
    }

    public function extender($huella, DateTimeInterface $venceEn)
    {
        DB::update(
            'UPDATE sesiones_movil SET vence_en = ? WHERE huella = ?',
            [$venceEn->format(self::FORMATO), $huella]
        );
    }

    public function cerrar($huella)
    {
        DB::delete('DELETE FROM sesiones_movil WHERE huella = ?', [$huella]);
    }
}
