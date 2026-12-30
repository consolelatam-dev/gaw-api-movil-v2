<?php

namespace App\Movil\Nucleo\Chat;

class Conversacion
{
    public $id;
    public $claseId;
    public $alumnoId;
    public $docenteId;

    public function __construct($id, $claseId, $alumnoId, $docenteId)
    {
        $this->id = (int) $id;
        $this->claseId = (int) $claseId;
        $this->alumnoId = (int) $alumnoId;
        $this->docenteId = (int) $docenteId;
    }

    public function esDe($usuarioId)
    {
        return in_array((int) $usuarioId, [$this->alumnoId, $this->docenteId], true);
    }
}
