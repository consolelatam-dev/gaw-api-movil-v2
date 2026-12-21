<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Reglas 1 a 7 de la etapa 6: el docente ve las notas de una clase suya. Sin bloqueo por deuda. */
class VerNotasDeClase
{
    private $elegirCiclo;
    private $docencia;

    public function __construct(ElegirCiclo $elegirCiclo, Docencia $docencia)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
    }

    /** Una clase ajena responde igual que una que no existe. */
    public function ejecutar(Usuario $usuario, $claseId, DateTimeInterface $hoy)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $hoy);
        $clase = $ciclo ? $this->docencia->clase($usuario->id, $ciclo, $claseId) : null;
        if (!$clase) {
            throw new Rechazo(Rechazo::CLASE_NO_ENCONTRADA);
        }
        $clase->alumnos = $this->docencia->notasDeClase($clase);

        return $clase;
    }
}
