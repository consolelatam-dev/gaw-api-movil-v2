<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeImmutable;

/** Cuándo puede sonar el teléfono por un mensaje: de 7 a 18, los días que tocan según el plan de la clase. */
class HorarioDeAvisos
{
    const ABRE = 7;
    const CIERRA = 18;
    /** Los de grados.nivel que tienen clases en fin de semana. Los demás son de lunes a viernes. */
    const NIVELES_DE_FIN_DE_SEMANA = [7, 8, 9, 10];

    /** @return DateTimeImmutable ese mismo momento si se puede avisar; si no, la próxima vez que abre */
    public static function desde(DateTimeImmutable $momento, $nivel)
    {
        $hora = (int) $momento->format('G');
        if ($hora >= self::ABRE && $hora < self::CIERRA && self::tocaEseDia($momento, $nivel)) {
            return $momento;
        }

        $apertura = $momento->setTime(self::ABRE, 0, 0);
        while ($apertura < $momento || !self::tocaEseDia($apertura, $nivel)) {
            $apertura = $apertura->modify('+1 day');
        }

        return $apertura;
    }

    /** Las clases de fin de semana avisan todos los días: una duda del miércoles no puede esperar al sábado. */
    private static function tocaEseDia(DateTimeImmutable $dia, $nivel)
    {
        return (int) $dia->format('N') <= 5 || in_array((int) $nivel, self::NIVELES_DE_FIN_DE_SEMANA, true);
    }
}
