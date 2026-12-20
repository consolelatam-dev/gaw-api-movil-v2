<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerEntregas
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
     * @return EntregaDeAlumno[]
     */
    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $hoy)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $hoy);
        if (!$ciclo || !$this->docencia->tieneTarea($usuario->id, $ciclo, $tareaId)) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }

        return $this->docencia->entregas($tareaId);
    }
}
