<?php

namespace App\Movil\Nucleo\Inicio;

/** Una falta de disciplina, como la ve el alumno. */
class Falta
{
    const ESTADOS = [1 => 'Pendiente', 2 => 'Resuelta', 3 => 'Anulada'];

    public $descripcion;
    public $resolucion;
    public $registro;
    public $resolvio;
    public $estado;

    public function __construct($descripcion, $resolucion, $registro, $resolvio, $estado)
    {
        $this->descripcion = $descripcion;
        $this->resolucion = $resolucion;
        $this->registro = $registro;
        $this->resolvio = $resolvio;
        $this->estado = isset(self::ESTADOS[$estado]) ? self::ESTADOS[$estado] : null;
    }
}
