<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Regla 25: los alumnos a quienes se puede asignar la tarea. Solo id y nombre. */
class VerAlumnosDeTarea
{
    private $loSuyo;
    private $planificacion;

    public function __construct(LoSuyo $loSuyo, Planificacion $planificacion)
    {
        $this->loSuyo = $loSuyo;
        $this->planificacion = $planificacion;
    }

    /** @return Alumno[] */
    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $hoy)
    {
        $this->loSuyo->unidadDeTarea($usuario, $tareaId, $hoy);

        return $this->planificacion->alumnosDeTarea($tareaId);
    }
}
