<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Alumnos\Alumno;

class AlumnosPorAsignar
{
    /** @var Alumno[] */
    public $faltan = [];
    /** @var Alumno[] */
    public $asignados = [];

    /**
     * @param Alumno[] $alumnos
     * @param int[] $idsConLaTarea
     */
    public function __construct(array $alumnos, array $idsConLaTarea)
    {
        foreach ($alumnos as $alumno) {
            if (in_array($alumno->id, $idsConLaTarea, true)) {
                $this->asignados[] = $alumno;
            } else {
                $this->faltan[] = $alumno;
            }
        }
    }
}
