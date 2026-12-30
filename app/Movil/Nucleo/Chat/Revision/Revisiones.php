<?php

namespace App\Movil\Nucleo\Chat\Revision;

use DateTimeInterface;

interface Revisiones
{
    /** @return AlumnoEncontrado[] también los dados de baja, como mucho $cuantos */
    public function buscarAlumnos($texto, $cuantos);

    /** @return ConversacionRevisable[] las que tienen mensajes, de todos los años, la más reciente primero */
    public function deAlumno($alumnoId);

    /** @return int el id de la revisión, ya guardada */
    public function guardar($conversacionId, $administradorId, $motivo, DateTimeInterface $ahora);

    /** @return Revision|null */
    public function buscar($id);
}
