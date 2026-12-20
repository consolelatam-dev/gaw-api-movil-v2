<?php

namespace App\Movil\Nucleo\Cursos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerTemas
{
    private $elegirInscripcion;
    private $cursos;

    public function __construct(ElegirInscripcion $elegirInscripcion, Cursos $cursos)
    {
        $this->elegirInscripcion = $elegirInscripcion;
        $this->cursos = $cursos;
    }

    /**
     * Una unidad ajena responde igual que una que no existe.
     *
     * @return Tema[]
     */
    public function ejecutar(Usuario $usuario, $unidadId, DateTimeInterface $hoy)
    {
        $inscripcion = $this->elegirInscripcion->ejecutar($usuario, $hoy);
        if (!$inscripcion || !$this->cursos->tieneUnidad($inscripcion, $unidadId)) {
            throw new Rechazo(Rechazo::UNIDAD_NO_ENCONTRADA);
        }

        return $this->cursos->temas($unidadId, $usuario->id);
    }
}
