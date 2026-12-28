<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Alumnos\Alumno;

interface Planificacion
{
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
     * @return int el id de la tarea nueva
     */
    public function crearTarea($temaId, DatosDeTarea $datos);

    public function cambiarTarea($tareaId, $temaId, DatosDeTarea $datos);

    /** @return Alumno[] los que tienen inscripción activa en la sección de la tarea, por nombre */
    public function alumnosDeTarea($tareaId);

    /** @return int[] los alumnos que ya tienen la tarea, también los retirados */
    public function idsConLaTarea($tareaId);

    public function asignar($tareaId, $alumnoId);

    public function asignarATodos($tareaId);
}
