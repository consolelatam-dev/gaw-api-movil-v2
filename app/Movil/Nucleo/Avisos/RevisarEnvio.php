<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeImmutable;

/** Dice si el envío automático dejó de correr: con el programador apagado, los avisos quedarían en espera sin que nadie lo note. */
class RevisarEnvio
{
    /** Corre cada minuto, también de noche: más de esto ya no es un atraso normal. */
    const MINUTOS_SIN_CORRER = 10;

    private $corridas;

    public function __construct(Corridas $corridas)
    {
        $this->corridas = $corridas;
    }

    /** @return EstadoDelEnvio */
    public function ejecutar(DateTimeImmutable $ahora)
    {
        $ultima = $this->corridas->ultima();
        $limite = $ahora->modify('-' . self::MINUTOS_SIN_CORRER . ' minutes');

        return new EstadoDelEnvio(!$ultima || $ultima < $limite, $ultima);
    }
}
