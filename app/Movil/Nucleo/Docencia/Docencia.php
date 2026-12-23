<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Tema;
use DateTimeInterface;

/** Lo que da un docente. Un curso suyo es uno activo que tiene a su nombre, en ese año. */
interface Docencia
{
    /** @return int|null el primero de esos años en que da algún curso */
    public function primerCiclo($docenteId, $desdeCiclo, $hastaCiclo);

    /** @return Grado[] sus cursos con las unidades abiertas, del grado más bajo al más alto */
    public function grados($docenteId, $ciclo);

    /** @return ResumenDeUnidad[] por id de unidad, solo de las que tienen alguna tarea */
    public function resumenDeUnidades($docenteId, $ciclo, DateTimeInterface $ahora);

    /** Si es una unidad abierta de un curso suyo. */
    public function tieneUnidad($docenteId, $ciclo, $unidadId);

    /** Si es una tarea de una unidad abierta de un curso suyo. */
    public function tieneTarea($docenteId, $ciclo, $tareaId);

    /** @return int|null la unidad del tema, si es de una unidad abierta de un curso suyo */
    public function unidadDeTema($docenteId, $ciclo, $temaId);

    /** @return int|null la unidad de la tarea, si es de una unidad abierta de un curso suyo */
    public function unidadDeTarea($docenteId, $ciclo, $tareaId);

    /** @return Tema[] con sus tareas como TareaConResumen */
    public function temas($unidadId);

    /** @return EntregaDeAlumno[] una por alumno activo en la sección que tiene la tarea, por nombre */
    public function entregas($tareaId);

    /** @return ClaseConNotas|null sin alumnos todavía; null si no es una clase activa suya de ese año */
    public function clase($docenteId, $ciclo, $claseId);

    /** @return AlumnoConNotas[] uno por alumno activo en la sección, por nombre, con tantas notas como unidades */
    public function notasDeClase(ClaseConNotas $clase);
}
