<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Reglas 1 a 5 de la W-13: todo lo que muestra la pantalla de una tarea, en un solo pedido. */
class VerTareaConEntregas
{
    private $elegirCiclo;
    private $docencia;

    public function __construct(ElegirCiclo $elegirCiclo, Docencia $docencia)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
    }

    /**
     * Una tarea ajena responde igual que una que no existe.
     *
     * @return TareaConEntregas
     */
    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $ahora)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $ahora);
        $unidadId = $ciclo ? $this->docencia->unidadDeTarea($usuario->id, $ciclo, $tareaId) : null;
        if ($unidadId === null) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }

        return new TareaConEntregas($unidadId, $this->tarea($unidadId, $tareaId), $this->docencia->entregas($tareaId));
    }

    private function tarea($unidadId, $tareaId)
    {
        foreach ($this->docencia->temas($unidadId) as $tema) {
            foreach ($tema->tareas as $de) {
                if ($de->tarea->id === (int) $tareaId) {
                    return $de->tarea;
                }
            }
        }
        // La borraron entre una consulta y la otra
        throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
    }
}
