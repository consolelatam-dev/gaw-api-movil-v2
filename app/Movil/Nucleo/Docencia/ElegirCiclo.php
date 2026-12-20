<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Dice de qué año ve cursos un docente. La lista, los temas y las entregas preguntan aquí, para que coincidan. */
class ElegirCiclo
{
    private $docencia;

    public function __construct(Docencia $docencia)
    {
        $this->docencia = $docencia;
    }

    /** @return int|null este año o, si no da ningún curso, el siguiente */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        if ($usuario->rol() !== 'docente') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }
        $anio = (int) $hoy->format('Y');

        return $this->docencia->primerCiclo($usuario->id, $anio, $anio + 1);
    }
}
