<?php

namespace App\Movil\Nucleo\Alumnos;

/** Solo alumnos con una inscripción activa en el ciclo $desdeCiclo o en uno posterior. */
interface Alumnos
{
    /** @return Alumno[] de quienes está marcado como encargado, por nombre */
    public function aCargoDe($encargadoId, $desdeCiclo);

    /** @return Alumno[] el propio alumno, o vacío si no tiene inscripción */
    public function elMismo($alumnoId, $desdeCiclo);
}
