<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Docencia\Docencia;
use App\Movil\Nucleo\Docencia\ElegirCiclo;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/**
 * Regla 24: el docente cambia solo lo que ve por la B-20. Lo ajeno responde igual que lo que no existe.
 * Cada método devuelve la unidad, porque ahí se revisa si algo cabe.
 */
class LoSuyo
{
    private $elegirCiclo;
    private $docencia;

    public function __construct(ElegirCiclo $elegirCiclo, Docencia $docencia)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
    }

    public function unidad(Usuario $usuario, $unidadId, DateTimeInterface $hoy)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $hoy);
        if (!$ciclo || !$this->docencia->tieneUnidad($usuario->id, $ciclo, $unidadId)) {
            throw new Rechazo(Rechazo::UNIDAD_NO_ENCONTRADA);
        }

        return (int) $unidadId;
    }

    public function unidadDeTema(Usuario $usuario, $temaId, DateTimeInterface $hoy)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $hoy);
        $unidadId = $ciclo ? $this->docencia->unidadDeTema($usuario->id, $ciclo, $temaId) : null;
        if ($unidadId === null) {
            throw new Rechazo(Rechazo::TEMA_NO_ENCONTRADO);
        }

        return $unidadId;
    }

    public function unidadDeTarea(Usuario $usuario, $tareaId, DateTimeInterface $hoy)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $hoy);
        $unidadId = $ciclo ? $this->docencia->unidadDeTarea($usuario->id, $ciclo, $tareaId) : null;
        if ($unidadId === null) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }

        return $unidadId;
    }
}
