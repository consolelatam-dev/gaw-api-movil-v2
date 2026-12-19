<?php

namespace App\Movil\Nucleo\Pagos;

use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerPagos
{
    private $alumnos;
    private $pagos;

    public function __construct(ConsultarAlumnos $alumnos, Pagos $pagos)
    {
        $this->alumnos = $alumnos;
        $this->pagos = $pagos;
    }

    /** @return EstadoDePagos */
    public function ejecutar(Usuario $usuario, $alumnoId, DateTimeInterface $hoy)
    {
        // El alumno sí puede ver sus notas, pero no los montos
        if ($usuario->rol() !== 'encargado') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }
        $this->alumnos->comprobar($usuario, $alumnoId, $hoy);

        $cobros = $this->pagos->cobrosDe([(int) $alumnoId], (int) $hoy->format('Y'));

        return new EstadoDePagos($cobros[(int) $alumnoId], $hoy);
    }
}
