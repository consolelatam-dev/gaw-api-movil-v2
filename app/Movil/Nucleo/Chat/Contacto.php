<?php

namespace App\Movil\Nucleo\Chat;

class Contacto
{
    public $claseId;
    public $curso;
    public $alumnoId;
    public $alumno;
    public $docenteId;
    public $docente;
    /** @var int|null la conversación, si ya la abrieron */
    public $chatId;

    public function __construct($claseId, $curso, $alumnoId, $alumno, $docenteId, $docente, $chatId)
    {
        $this->claseId = (int) $claseId;
        $this->curso = trim($curso);
        $this->alumnoId = (int) $alumnoId;
        $this->alumno = $alumno;
        $this->docenteId = (int) $docenteId;
        $this->docente = $docente;
        $this->chatId = $chatId === null ? null : (int) $chatId;
    }

    public function nombrePara($usuarioId)
    {
        return $usuarioId === $this->docenteId ? $this->alumno : $this->docente;
    }
}
