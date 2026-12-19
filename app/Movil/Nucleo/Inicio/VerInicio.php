<?php

namespace App\Movil\Nucleo\Inicio;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Pagos\EstadoDePagos;
use App\Movil\Nucleo\Pagos\Pagos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerInicio
{
    private $alumnos;
    private $pagos;

    public function __construct(ConsultarAlumnos $alumnos, Pagos $pagos)
    {
        $this->alumnos = $alumnos;
        $this->pagos = $pagos;
    }

    /** @return ResumenDeHijo[] primero los que deben algo; dentro de cada grupo, por nombre */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        // Lleva montos: el alumno no los puede ver
        if ($usuario->rol() !== 'encargado') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }

        $conDeuda = [];
        $alDia = [];
        foreach ($this->resumenes($this->alumnos->ejecutar($usuario, $hoy), $hoy) as $resumen) {
            if ($resumen->debe()) {
                $conDeuda[] = $resumen;
            } else {
                $alDia[] = $resumen;
            }
        }

        return array_merge($conDeuda, $alDia);
    }

    /** Los cobros de todos los hijos se piden juntos: con seis hijos no se hacen seis consultas. */
    private function resumenes(array $hijos, DateTimeInterface $hoy)
    {
        $cobros = $this->pagos->cobrosDe(array_column($hijos, 'id'), (int) $hoy->format('Y'));

        return array_map(function (Alumno $hijo) use ($cobros, $hoy) {
            return new ResumenDeHijo($hijo, new EstadoDePagos($cobros[$hijo->id], $hoy));
        }, $hijos);
    }
}
