<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Alumnos\Alumno;

/** Guardar temas y tareas, y asignarlas. Quién puede hacerlo lo revisa Docencia antes. */
interface Planificacion
{
    /** Corre todo junto o nada. Devuelve lo que devuelva $trabajo. */
    public function transaccion(callable $trabajo);

    /**
     * Solo dentro de transaccion(). Bloquea la unidad hasta que termine: dos cambios a la vez en la misma unidad
     * no pueden pasarse juntos del límite.
     */
    public function bloquearUnidad($unidadId);

    /** @return TareaGuardada */
    public function tarea($tareaId);

    /** @return int el id del tema nuevo */
    public function crearTema($unidadId, DatosDeTema $datos);

    public function cambiarTema($temaId, DatosDeTema $datos);

    /**
     * Regla 37: la asigna a los alumnos con inscripción activa en la sección.
     *
     * @return int el id de la tarea nueva
     */
    public function crearTarea($temaId, DatosDeTarea $datos);

    public function cambiarTarea($tareaId, $temaId, DatosDeTarea $datos);

    /** @return Alumno[] los que tienen inscripción activa en la sección de la tarea, por nombre */
    public function alumnosDeTarea($tareaId);

    /** @return int[] los alumnos que ya tienen la tarea, también los retirados */
    public function idsConLaTarea($tareaId);

    /** Regla 38: si ya la tenía, no hace nada. */
    public function asignar($tareaId, $alumnoId);

    /** La asigna a los alumnos activos de la sección que no la tienen. */
    public function asignarATodos($tareaId);
}
