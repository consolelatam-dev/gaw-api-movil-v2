<?php

namespace App\Movil\Nucleo\Inicio;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerInicioDelDocente
{
    private $datos;

    public function __construct(DatosDeInicio $datos)
    {
        $this->datos = $datos;
    }

    /** @return TotalesDelDocente */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        if ($usuario->rol() !== 'docente') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }

        return $this->datos->totalesDelDocente($usuario->id, (int) $hoy->format('Y'));
    }
}
