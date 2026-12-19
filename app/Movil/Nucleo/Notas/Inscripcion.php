<?php

namespace App\Movil\Nucleo\Notas;

/** Un alumno en un grado, durante un ciclo. */
class Inscripcion
{
    public $id;
    public $ciclo;
    public $grado;
    public $unidades;
    public $tieneNotas;
    /** Hay un cobro vencido de este ciclo. */
    public $bloqueada;

    public function __construct($id, $ciclo, $grado, $unidades, $tieneNotas, $bloqueada)
    {
        $this->id = (int) $id;
        $this->ciclo = (int) $ciclo;
        $this->grado = $grado;
        $this->unidades = (int) $unidades;
        $this->tieneNotas = (bool) $tieneNotas;
        $this->bloqueada = (bool) $bloqueada;
    }
}
