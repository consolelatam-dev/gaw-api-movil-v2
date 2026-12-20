<?php

namespace App\Movil\Nucleo\Cursos;

use DateTimeInterface;

class Tarea
{
    public $id;
    public $titulo;
    public $instrucciones;
    public $valor;
    /** @var DateTimeInterface|null */
    public $abre;
    /** @var DateTimeInterface|null */
    public $vence;
    public $aceptaAtrasos;
    /** @var Entrega|null null si el docente no se la asignó a este alumno */
    public $entrega;

    public function __construct(
        $id,
        $titulo,
        $instrucciones,
        $valor,
        $aceptaAtrasos,
        DateTimeInterface $abre = null,
        DateTimeInterface $vence = null,
        Entrega $entrega = null
    ) {
        $this->id = (int) $id;
        $this->titulo = trim($titulo);
        $this->instrucciones = trim($instrucciones);
        $this->valor = (float) $valor;
        $this->aceptaAtrasos = (bool) $aceptaAtrasos;
        $this->abre = $abre;
        $this->vence = $vence;
        $this->entrega = $entrega;
    }
}
