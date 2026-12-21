<?php

namespace App\Movil\Nucleo\Docencia;

/** Un curso dado en una sección, como "Matemática de Primero Básico A": una fila de docente_cursos. */
class ClaseConNotas
{
    public $id;
    public $ciclo;
    public $curso;
    /** Con la sección: "Primero Básico A". */
    public $grado;
    /** Cuántas unidades tiene el grado: 3 o 4. */
    public $unidades;
    /** @var AlumnoConNotas[] */
    public $alumnos = [];

    public function __construct($id, $ciclo, $curso, $grado, $unidades)
    {
        $this->id = (int) $id;
        $this->ciclo = (int) $ciclo;
        $this->curso = trim($curso);
        $this->grado = trim($grado);
        $this->unidades = (int) $unidades;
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
