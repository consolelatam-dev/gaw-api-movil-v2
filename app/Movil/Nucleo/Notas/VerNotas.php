<?php

namespace App\Movil\Nucleo\Notas;

use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerNotas
{
    private $alumnos;
    private $notas;
    private $elegir;

    public function __construct(ConsultarAlumnos $alumnos, Notas $notas, ElegirInscripcion $elegir)
    {
        $this->alumnos = $alumnos;
        $this->notas = $notas;
        $this->elegir = $elegir;
    }

    /** @return array ['inscripcion' => Inscripcion, 'cursos' => CursoConNotas[]] */
    public function ejecutar(Usuario $usuario, $alumnoId, DateTimeInterface $hoy)
    {
        $this->alumnos->comprobar($usuario, $alumnoId, $hoy);
        $inscripcion = $this->elegir->ejecutar($this->notas->inscripciones($alumnoId, $hoy), $hoy);
        if (!$inscripcion) {
            throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
        }

        return [
            'inscripcion' => $inscripcion,
            // Con un cobro vencido ni siquiera se consultan: lo que no sale del servidor no se puede leer
            'cursos' => $inscripcion->bloqueada ? [] : $this->notas->cursos($inscripcion),
        ];
    }
}
