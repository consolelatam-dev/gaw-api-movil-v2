<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\Avisos\Dispositivos;

/** Salir también apaga los avisos de ese teléfono. Si la sesión solo vence, siguen llegando. */
class CerrarSesion
{
    private $sesiones;
    private $dispositivos;

    public function __construct(Sesiones $sesiones, Dispositivos $dispositivos)
    {
        $this->sesiones = $sesiones;
        $this->dispositivos = $dispositivos;
    }

    public function ejecutar($huella)
    {
        // Primero los avisos: si algo falla en medio, la sesión sigue abierta y se puede repetir
        $this->dispositivos->quitarLosDeSesion($huella);
        $this->sesiones->cerrar($huella);
    }
}
