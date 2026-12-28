<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\Inscripcion;
use DateTimeInterface;

interface Entregas
{
    /**
     * @return TareaPorEntregar|null
     */
    public function tareaDelAlumno($tareaId, $alumnoId, Inscripcion $inscripcion);

    /**
     * La marca como entregada solo si todavía no lo estaba, en un solo paso: si llegan dos a la vez, gana una.
     *
     * @return bool false si ya estaba entregada
     */
    public function marcarEntregada($asignacionId, $direccion, $tipo, DateTimeInterface $ahora);

    /**
     * Cambia el archivo solo si sigue entregada sin calificar y con el mismo archivo, en un solo paso.
     *
     * @param string|null $direccionAnterior el archivo que tenía al leerla
     * @return bool false si mientras tanto la calificaron o entró otro cambio
     */
    public function reemplazarEntrega($asignacionId, $direccionAnterior, $direccionNueva, $tipo, DateTimeInterface $ahora);

    /**
     * @return string|null la dirección del archivo entregado
     */
    public function archivoQuePuedeVer($asignacionId, $usuarioId);
}
