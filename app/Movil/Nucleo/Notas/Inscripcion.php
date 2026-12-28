<?php

namespace App\Movil\Nucleo\Notas;

class Inscripcion
{
    public $id;
    public $ciclo;
    public $grado;
    public $unidades;
    public $tieneNotas;
    public $bloqueada;
    public $cicloId;
    public $semestral;

    public function __construct($id, $ciclo, $grado, $unidades, $tieneNotas, $bloqueada, $cicloId, $semestral)
    {
        $this->id = (int) $id;
        $this->ciclo = (int) $ciclo;
        $this->grado = $grado;
        $this->unidades = (int) $unidades;
        $this->tieneNotas = (bool) $tieneNotas;
        $this->bloqueada = (bool) $bloqueada;
        $this->cicloId = (int) $cicloId;
        $this->semestral = (bool) $semestral;
    }
}
