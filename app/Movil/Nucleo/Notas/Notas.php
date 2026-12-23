<?php

namespace App\Movil\Nucleo\Notas;

use DateTimeInterface;

interface Notas
{
    /** @return Inscripcion[] las activas, de la más nueva a la más vieja */
    public function inscripciones($alumnoId, DateTimeInterface $hoy);

    /**
     * @param int $semestre el 2 es solo de grados semestrales
     * @return CursoConNotas[] los cursos activos, por nombre
     */
    public function cursos(Inscripcion $inscripcion, $semestre = 1);
}
