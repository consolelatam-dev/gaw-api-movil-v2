<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerGrados
{
    private $elegirCiclo;
    private $docencia;

    public function __construct(ElegirCiclo $elegirCiclo, Docencia $docencia)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
    }

    /** @return array ['ciclo' => int|null, 'grados' => Grado[]] */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $hoy);

        return [
            'ciclo' => $ciclo,
            'grados' => $ciclo ? $this->docencia->grados($usuario->id, $ciclo) : [],
        ];
    }
}
