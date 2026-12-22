<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Entregas\DarEnlace;
use App\Movil\Nucleo\Entregas\EnlaceDeArchivo;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Regla 110: el docente abre el archivo que entregó un alumno de su clase. */
class AbrirEntregaDeAlumno
{
    private $buscarEntrega;
    private $darEnlace;

    public function __construct(BuscarEntregaDeAlumno $buscarEntrega, DarEnlace $darEnlace)
    {
        $this->buscarEntrega = $buscarEntrega;
        $this->darEnlace = $darEnlace;
    }

    /** @return EnlaceDeArchivo */
    public function ejecutar(Usuario $usuario, $tareaId, $alumnoId, DateTimeInterface $ahora)
    {
        $direccion = $this->buscarEntrega->ejecutar($usuario, $tareaId, $alumnoId, $ahora)->entrega->direccion;
        if ($direccion === null) {
            throw new Rechazo(Rechazo::ALUMNO_SIN_ENTREGA);
        }

        return $this->darEnlace->ejecutar($direccion, $ahora);
    }
}
