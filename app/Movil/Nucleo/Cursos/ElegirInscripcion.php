<?php

namespace App\Movil\Nucleo\Cursos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Dice de qué inscripción ve cursos un alumno. La lista y los temas preguntan aquí, para que coincidan. */
class ElegirInscripcion
{
    private $cursos;

    public function __construct(Cursos $cursos)
    {
        $this->cursos = $cursos;
    }

    /** @return Inscripcion|null la de este año o, si no tiene, la del siguiente */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        if ($usuario->rol() !== 'alumno') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }
        $anio = (int) $hoy->format('Y');
        $inscripciones = $this->cursos->inscripciones($usuario->id, $anio, $anio + 1);

        return $inscripciones ? $inscripciones[0] : null;
    }
}
