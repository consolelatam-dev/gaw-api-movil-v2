<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\ElegirInscripcion;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Una tarea del alumno, como la ve por la B-19. Lo ajeno responde igual que lo que no existe (reglas 47 y 59). */
class BuscarTareaDelAlumno
{
    private $elegirInscripcion;
    private $entregas;

    public function __construct(ElegirInscripcion $elegirInscripcion, Entregas $entregas)
    {
        $this->elegirInscripcion = $elegirInscripcion;
        $this->entregas = $entregas;
    }

    /** @return TareaPorEntregar */
    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $ahora)
    {
        $inscripcion = $this->elegirInscripcion->ejecutar($usuario, $ahora);
        $tarea = $inscripcion ? $this->entregas->tareaDelAlumno($tareaId, $usuario->id, $inscripcion) : null;
        if (!$tarea) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }

        return $tarea;
    }
}
