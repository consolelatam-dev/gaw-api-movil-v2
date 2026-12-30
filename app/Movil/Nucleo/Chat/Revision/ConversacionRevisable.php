<?php

namespace App\Movil\Nucleo\Chat\Revision;

use DateTimeInterface;

/** Lo que se ve de una conversación antes de abrirla: ningún texto. */
class ConversacionRevisable
{
    public $id;
    public $curso;
    public $grado;
    public $ciclo;
    public $docente;
    public $mensajes;
    /** @var DateTimeInterface */
    public $ultimoEn;
    /** @var Revision[] la más reciente primero */
    public $revisiones;

    public function __construct(
        $id, $curso, $grado, $ciclo, $docente, $mensajes, DateTimeInterface $ultimoEn, array $revisiones
    ) {
        $this->id = (int) $id;
        $this->curso = trim($curso);
        $this->grado = trim($grado);
        $this->ciclo = (int) $ciclo;
        $this->docente = $docente;
        $this->mensajes = (int) $mensajes;
        $this->ultimoEn = $ultimoEn;
        $this->revisiones = $revisiones;
    }
}
