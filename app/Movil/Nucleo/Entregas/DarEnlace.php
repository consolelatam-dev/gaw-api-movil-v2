<?php

namespace App\Movil\Nucleo\Entregas;

use DateTimeImmutable;
use DateTimeInterface;

/** Regla 109: el enlace dura 5 minutos. No revisa permisos: eso lo hace antes quien la llama. */
class DarEnlace
{
    const SEGUNDOS = 300;

    private $almacen;

    public function __construct(Almacen $almacen)
    {
        $this->almacen = $almacen;
    }

    /** @return EnlaceDeArchivo */
    public function ejecutar($direccion, DateTimeInterface $ahora)
    {
        $vence = (new DateTimeImmutable('@' . ($ahora->getTimestamp() + self::SEGUNDOS)))->setTimezone($ahora->getTimezone());

        return new EnlaceDeArchivo($this->almacen->enlace($direccion, $vence), $vence);
    }
}
