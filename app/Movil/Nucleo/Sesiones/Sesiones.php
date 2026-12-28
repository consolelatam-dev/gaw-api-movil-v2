<?php

namespace App\Movil\Nucleo\Sesiones;

use DateTimeInterface;

interface Sesiones
{
    public function abrir($usuarioId, $huella, DateTimeInterface $ahora, DateTimeInterface $venceEn);

    /** @return array|null ['usuario' => Usuario, 'venceEn' => DateTimeImmutable] si la sesión sigue vigente */
    public function buscarVigente($huella, DateTimeInterface $ahora);

    public function extender($huella, DateTimeInterface $venceEn);

    public function cerrar($huella);
}
