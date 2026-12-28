<?php

namespace App\Movil\Nucleo\Cursos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerMiTarea
{
    private $elegirInscripcion;
    private $cursos;

    public function __construct(ElegirInscripcion $elegirInscripcion, Cursos $cursos)
    {
        $this->elegirInscripcion = $elegirInscripcion;
        $this->cursos = $cursos;
    }

    /**
     * Una tarea ajena responde igual que una que no existe.
     *
     * @return TareaDelAlumno
     */
    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $ahora)
    {
        $inscripcion = $this->elegirInscripcion->ejecutar($usuario, $ahora);
        $tarea = $inscripcion ? $this->cursos->tarea($inscripcion, $usuario->id, $tareaId) : null;
        if (!$tarea) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }

        return $tarea;
    }
}
