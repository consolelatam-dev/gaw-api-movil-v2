<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Tema;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerTemasConResumen
{
    private $elegirCiclo;
    private $docencia;

    public function __construct(ElegirCiclo $elegirCiclo, Docencia $docencia)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
    }

    /**
     * Una unidad ajena responde igual que una que no existe.
     *
     * @return Tema[] con sus tareas como TareaConResumen
     */
    public function ejecutar(Usuario $usuario, $unidadId, DateTimeInterface $hoy)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $hoy);
        if (!$ciclo || !$this->docencia->tieneUnidad($usuario->id, $ciclo, $unidadId)) {
            throw new Rechazo(Rechazo::UNIDAD_NO_ENCONTRADA);
        }

        return $this->docencia->temas($unidadId);
    }
}
