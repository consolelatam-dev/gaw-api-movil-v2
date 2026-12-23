<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Notas\CursoEspecial;

/** Un curso dado en una sección, como "Matemática de Primero Básico A": una fila de docente_cursos. */
class ClaseConNotas
{
    public $id;
    public $ciclo;
    public $curso;
    /** Con la sección: "Primero Básico A". */
    public $grado;
    /** Cuántas unidades tiene el grado: 3 o 4. Un curso especial siempre tiene 4: son sus fases. */
    public $unidades;
    /** Sus notas son fases: no lleva promedio (ver CursoEspecial). */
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
     * Regla 14. Como la web: cerrada si todas las filas de los alumnos activos lo están.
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
