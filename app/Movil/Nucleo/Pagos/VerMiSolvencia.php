<?php

namespace App\Movil\Nucleo\Pagos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerMiSolvencia
{
    private $pagos;

    public function __construct(Pagos $pagos)
    {
        $this->pagos = $pagos;
    }

    /** @return SolvenciaDelCiclo */
    public function ejecutar(Usuario $usuario, $ciclo, DateTimeInterface $hoy)
    {
        if ($usuario->rol() !== 'alumno') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }

        return new SolvenciaDelCiclo($this->pagos->cobrosDe([$usuario->id], $ciclo)[$usuario->id], $ciclo, $hoy);
    }
}
