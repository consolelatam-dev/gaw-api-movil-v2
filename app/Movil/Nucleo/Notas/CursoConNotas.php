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
        $this->notas = (new NotasPorUnidad($notas))->notas;
    }

    public function promedio($decimales = 0)
    {
        return (new NotasPorUnidad($this->notas))->promedio($decimales);
    }

    public function unidadesConNota()
    {
        return (new NotasPorUnidad($this->notas))->cuantasPuestas();
    }
}
