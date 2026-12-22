<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Avisos\Corridas;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class CorridasEnMySql implements Corridas
{
    /** La tabla tiene siempre una sola fila. */
    const FILA = 1;

    public function anotar(DateTimeInterface $terminoEn)
    {
        DB::insert(
            'INSERT INTO avisos_ultima_corrida (id, termino_en) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE termino_en = VALUES(termino_en)',
            [self::FILA, $terminoEn->format('Y-m-d H:i:s')]
        );
    }

    public function ultima()
    {
        $fila = DB::selectOne('SELECT termino_en FROM avisos_ultima_corrida WHERE id = ?', [self::FILA]);

        return $fila ? new DateTimeImmutable($fila->termino_en) : null;
    }
}
