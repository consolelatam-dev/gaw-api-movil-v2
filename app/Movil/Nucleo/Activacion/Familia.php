<?php

namespace App\Movil\Nucleo\Activacion;

/** Un alumno y quienes están marcados como sus encargados: ninguno, uno o varios. */
class Familia
{
    public $alumno;
    public $encargados;

    /** @param Persona[] $encargados */
    public function __construct(Persona $alumno, array $encargados)
    {
        $this->alumno = $alumno;
        $this->encargados = $encargados;
    }

    /** @return Persona[] */
    public function personas()
    {
        return array_merge([$this->alumno], $this->encargados);
    }
}
