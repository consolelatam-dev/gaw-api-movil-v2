<?php

namespace App\Movil\Nucleo\Notas;

class CursoConNotas
{
    public $nombre;
    /** @var array una por unidad; null si el docente todavía no la ha puesto */
    public $notas;
    /** Sus notas son fases: no lleva promedio (ver CursoEspecial). */
    public $especial;

    public function __construct($nombre, array $notas, $especial = false)
    {
        $this->nombre = trim($nombre);
        $this->especial = (bool) $especial;
        $this->notas = (new NotasPorUnidad($notas))->notas;
    }

    public function promedio($decimales = 0)
    {
        return $this->especial ? null : (new NotasPorUnidad($this->notas))->promedio($decimales);
    }

    public function unidadesConNota()
    {
        return (new NotasPorUnidad($this->notas))->cuantasPuestas();
    }
}
