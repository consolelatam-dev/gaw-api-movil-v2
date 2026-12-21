<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\Inscripcion;
use DateTimeInterface;

interface Entregas
{
    /**
     * Solo si el alumno la ve por la B-19 (curso activo de esa inscripción, unidad abierta) y está asignada a él.
     *
     * @return TareaPorEntregar|null
     */
    public function tareaDelAlumno($tareaId, $alumnoId, Inscripcion $inscripcion);

    /**
     * La marca como entregada solo si todavía no lo estaba, en un solo paso: si llegan dos a la vez, gana una (regla 56).
     *
     * @return bool false si ya estaba entregada
     */
    public function marcarEntregada($asignacionId, $direccion, $tipo, DateTimeInterface $ahora);
}
