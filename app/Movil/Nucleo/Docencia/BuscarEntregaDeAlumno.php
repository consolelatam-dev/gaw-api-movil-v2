<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** La entrega de un alumno en una tarea del docente. Lo ajeno responde igual que lo que no existe. Lo usan calificar y abrir el archivo. */
class BuscarEntregaDeAlumno
{
    private $elegirCiclo;
    private $docencia;
    private $calificaciones;

    public function __construct(ElegirCiclo $elegirCiclo, Docencia $docencia, Calificaciones $calificaciones)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
        $this->calificaciones = $calificaciones;
    }

    /** @return EntregaPorCalificar */
    public function ejecutar(Usuario $usuario, $tareaId, $alumnoId, DateTimeInterface $ahora)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $ahora);
        if (!$ciclo || !$this->docencia->tieneTarea($usuario->id, $ciclo, $tareaId)) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }
        $entrega = $this->calificaciones->entregaDe($tareaId, $alumnoId);
        if ($entrega === null) {
            throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
        }
        if ($entrega->sinEntregar()) {
            throw new Rechazo(Rechazo::ALUMNO_SIN_ENTREGA);
        }

        return $entrega;
    }
}
