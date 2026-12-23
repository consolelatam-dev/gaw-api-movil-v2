<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Decisión B de la W-12: al asignar se ve a quién le falta la tarea y quién ya la tiene. */
class VerAlumnosPorAsignar
{
    private $verAlumnos;
    private $planificacion;

    public function __construct(VerAlumnosDeTarea $verAlumnos, Planificacion $planificacion)
    {
        $this->verAlumnos = $verAlumnos;
        $this->planificacion = $planificacion;
    }

    /** @return AlumnosPorAsignar */
    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $hoy)
    {
        $alumnos = $this->verAlumnos->ejecutar($usuario, $tareaId, $hoy);

        return new AlumnosPorAsignar($alumnos, $this->planificacion->idsConLaTarea($tareaId));
    }
}
