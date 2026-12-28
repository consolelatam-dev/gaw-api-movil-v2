<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

interface Bandeja
{
    /**
     * Por cuándo salió, no por id: el id es de cuando se pidió, y uno que esperó reintentos sale después.
     *
     * @return AvisoRecibido[] los más nuevos primero
     */
    public function recibidos($usuarioId, $cuantos);

    /** @return int */
    public function sinLeer($usuarioId);

    /** Marca los que tienen id hasta $hastaId. Los que ya estaban leídos conservan su fecha. */
    public function marcarLeidos($usuarioId, $hastaId, DateTimeInterface $ahora);
}
