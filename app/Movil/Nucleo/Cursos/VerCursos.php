<?php

namespace App\Movil\Nucleo\Cursos;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerCursos
{
    private $elegirInscripcion;
    private $cursos;

    public function __construct(ElegirInscripcion $elegirInscripcion, Cursos $cursos)
    {
        $this->elegirInscripcion = $elegirInscripcion;
        $this->cursos = $cursos;
    }

    /** @return array ['inscripcion' => Inscripcion|null, 'cursos' => Curso[]] */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        $inscripcion = $this->elegirInscripcion->ejecutar($usuario, $hoy);

        return [
            'inscripcion' => $inscripcion,
            'cursos' => $inscripcion ? $this->cursos->deInscripcion($inscripcion) : [],
        ];
    }
}
