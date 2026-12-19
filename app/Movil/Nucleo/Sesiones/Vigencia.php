<?php

namespace App\Movil\Nucleo\Sesiones;

use DateTimeImmutable;

/** Una sesión dura 30 días desde el último uso. */
class Vigencia
{
    const DIAS = 30;

    public static function desde(DateTimeImmutable $ahora)
    {
        return $ahora->modify('+' . self::DIAS . ' days');
    }

    /** Se extiende como mucho una vez al día, para no escribir en la base en cada petición. */
    public static function convieneExtender(DateTimeImmutable $venceEn, DateTimeImmutable $ahora)
    {
        return $venceEn < self::desde($ahora)->modify('-1 day');
    }
}
