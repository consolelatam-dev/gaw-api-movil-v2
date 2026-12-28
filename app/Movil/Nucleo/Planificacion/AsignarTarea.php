<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class AsignarTarea
{
    private $verAlumnos;
    private $planificacion;

    public function __construct(VerAlumnosDeTarea $verAlumnos, Planificacion $planificacion)
    {
        $this->verAlumnos = $verAlumnos;
        $this->planificacion = $planificacion;
    }

    public function ejecutar(Usuario $usuario, $tareaId, $alumnoId, DateTimeInterface $hoy)
    {
        $esDeLaSeccion = array_filter($this->verAlumnos->ejecutar($usuario, $tareaId, $hoy), function (Alumno $alumno) use ($alumnoId) {
            return $alumno->id === (int) $alumnoId;
        });
        if (!$esDeLaSeccion) {
            throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
        }

        $this->planificacion->asignar($tareaId, $alumnoId);
    }
}
