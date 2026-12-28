<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Notas\CursoEspecial;

class ClaseConNotas
{
    public $id;
    public $ciclo;
    public $curso;
    public $grado;
    /** Cuántas unidades tiene el grado: 3 o 4. Un curso especial siempre tiene 4: son sus fases. */
    public $unidades;
    public $especial;
    /** @var AlumnoConNotas[] */
    public $alumnos = [];

    public function __construct($id, $ciclo, $curso, $grado, $unidades, $especial = false)
    {
        $this->id = (int) $id;
        $this->ciclo = (int) $ciclo;
        $this->curso = trim($curso);
        $this->grado = trim($grado);
        $this->unidades = CursoEspecial::unidades($especial, $unidades);
        $this->especial = (bool) $especial;
    }

    /**
     * Como la web: cerrada si todas las filas de los alumnos activos lo están.
     * Quien todavía no tiene fila no cuenta; sin ninguna fila, está abierta.
     */
    public function cerrada()
    {
        $conFila = array_filter($this->alumnos, function (AlumnoConNotas $de) {
            return $de->notaId !== null;
        });
        foreach ($conFila as $de) {
            if (!$de->cerrada) {
                return false;
            }
        }

        return (bool) $conFila;
    }
}
