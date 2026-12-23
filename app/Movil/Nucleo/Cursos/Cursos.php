<?php

namespace App\Movil\Nucleo\Cursos;

interface Cursos
{
    /** @return Inscripcion[] las activas de esos dos años: primero el más viejo y, dentro de cada uno, la más nueva */
    public function inscripciones($alumnoId, $desdeCiclo, $hastaCiclo);

    /** @return Curso[] los cursos activos con sus unidades abiertas, por nombre */
    public function deInscripcion(Inscripcion $inscripcion);

    /** Si es una unidad abierta de uno de los cursos activos de esa inscripción. */
    public function tieneUnidad(Inscripcion $inscripcion, $unidadId);

    /** @return Tema[] con sus tareas, y en cada una solo la entrega de ese alumno */
    public function temas($unidadId, $alumnoId);

    /** @return TareaDelAlumno[] las de todas las unidades abiertas de sus cursos activos, sin orden */
    public function tareas(Inscripcion $inscripcion, $alumnoId);

    /** @return TareaDelAlumno|null null si no es de sus cursos */
    public function tarea(Inscripcion $inscripcion, $alumnoId, $tareaId);
}
