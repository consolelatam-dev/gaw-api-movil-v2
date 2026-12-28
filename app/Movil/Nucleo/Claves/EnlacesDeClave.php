<?php

namespace App\Movil\Nucleo\Claves;

use DateTimeInterface;

interface EnlacesDeClave
{
    public function guardar($usuarioId, $huella, DateTimeInterface $ahora, DateTimeInterface $venceEn);

    /** @return bool si todavía se puede usar */
    public function sirve($huella, DateTimeInterface $ahora);

    /**
     * Gasta el enlace, cambia la clave y cierra las sesiones de la app de esa persona: todo o nada.
     * Lanza Rechazo si el enlace ya no sirve.
     */
    public function usar($huella, $claveCifrada, DateTimeInterface $ahora);
}
