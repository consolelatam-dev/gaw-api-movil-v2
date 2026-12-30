<?php

namespace App\Movil\Nucleo\Chat;

class Conversacion
{
    public $id;
    public $claseId;
    public $alumnoId;
    public $docenteId;
    public $nivel;

    public function __construct($id, $claseId, $alumnoId, $docenteId, $nivel)
    {
        $this->id = (int) $id;
        $this->claseId = (int) $claseId;
        $this->alumnoId = (int) $alumnoId;
        $this->docenteId = (int) $docenteId;
        $this->nivel = (int) $nivel;
    }

    public function esDe($usuarioId)
    {
        return in_array((int) $usuarioId, [$this->alumnoId, $this->docenteId], true);
    }

    public function elOtro($usuarioId)
    {
        return (int) $usuarioId === $this->alumnoId ? $this->docenteId : $this->alumnoId;
    }
}
