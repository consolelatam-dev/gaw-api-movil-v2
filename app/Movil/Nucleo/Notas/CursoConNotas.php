<?php

namespace App\Movil\Nucleo\Notas;

class CursoConNotas
{
    public $nombre;
    /** @var array una por unidad; null si el docente todavía no la ha puesto */
    public $notas;

    public function __construct($nombre, array $notas)
    {
        $this->nombre = trim($nombre);
        $this->notas = array_map(function ($nota) {
            return $nota === null ? null : (int) $nota;
        }, $notas);
    }

    /** Solo cuentan las unidades que ya tienen nota. Sin ninguna, no hay promedio. */
    public function promedio()
    {
        $puestas = array_filter($this->notas, function ($nota) {
            return $nota !== null;
        });

        return $puestas ? (int) round(array_sum($puestas) / count($puestas)) : null;
    }
}
