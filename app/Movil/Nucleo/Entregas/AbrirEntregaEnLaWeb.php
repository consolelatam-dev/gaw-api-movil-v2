<?php

namespace App\Movil\Nucleo\Entregas;

use DateTimeInterface;

class AbrirEntregaEnLaWeb
{
    private $entregas;
    private $darEnlace;

    public function __construct(Entregas $entregas, DarEnlace $darEnlace)
    {
        $this->entregas = $entregas;
        $this->darEnlace = $darEnlace;
    }

    /** @return EnlaceDeArchivo|null null si no existe, no tiene archivo o no es de los suyos: no se dice cuál */
    public function ejecutar($usuarioId, $asignacionId, DateTimeInterface $ahora)
    {
        $direccion = $this->entregas->archivoQuePuedeVer($asignacionId, $usuarioId);

        return $direccion === null ? null : $this->darEnlace->ejecutar($direccion, $ahora);
    }
}
