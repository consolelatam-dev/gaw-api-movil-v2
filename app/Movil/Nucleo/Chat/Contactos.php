<?php

namespace App\Movil\Nucleo\Chat;

/** Quién puede escribirse con quién. Los tres métodos usan la misma condición: si el alumno ve al docente, el docente lo ve a él. */
interface Contactos
{
    /** @return Contacto[] uno por clase, por curso */
    public function delAlumno($alumnoId, $ciclo);

    /** @return Contacto[] uno por alumno, por nombre. No revisa de quién es la clase */
    public function deClase($claseId, $ciclo);

    /** @return Contacto|null */
    public function buscar($claseId, $alumnoId, $ciclo);
}
