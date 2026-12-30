<?php

namespace App\Movil\Nucleo\Chat;

interface Contactos
{
    /** @return Contacto[] uno por clase, por curso */
    public function delAlumno($alumnoId, $ciclo);

    /** @return Contacto[] uno por alumno, por nombre. No revisa de quién es la clase */
    public function deClase($claseId, $ciclo);

    /** @return Contacto|null */
    public function buscar($claseId, $alumnoId, $ciclo);

    /**
     * @param int[] $chatIds
     * @return int[] de esas conversaciones, en las que los dos siguen siendo contactos
     */
    public function chatsAbiertos(array $chatIds, $ciclo);
}
