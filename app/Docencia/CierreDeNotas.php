<?php

namespace App\Docencia;

use App\DocenteCursos;
use App\Notas;

/**
 * Cuándo se puede finalizar una clase y quién la aprueba.
 * Mira solo a los inscritos: `DocenteCursos::notas` ya deja afuera a los retirados.
 */
class CierreDeNotas
{
    const PROMEDIO_MINIMO = 60;

    private $notas;
    private $unidades;

    public function __construct(DocenteCursos $clase)
    {
        $this->notas = $clase->notas;
        $this->unidades = (int) $clase->ciclogrado->grado->cantidad_ingreso_notas;
    }

    public function sePuede()
    {
        return !$this->yaEstaFinalizada() && $this->incompletas()->isEmpty();
    }

    public function yaEstaFinalizada()
    {
        return Notas::closeInNotas($this->notas->pluck('finalizar_ingreso_bimestres')->all());
    }

    /** Las filas con alguna unidad del grado vacía. Un 0 es una nota. */
    public function incompletas()
    {
        return $this->notas->filter(function (Notas $nota) {
            foreach (range(1, $this->unidades) as $unidad) {
                if (is_null($nota->getOriginal("nota$unidad"))) {
                    return true;
                }
            }

            return false;
        });
    }

    public function cuantosAprueban()
    {
        return $this->notas->filter(function (Notas $nota) {
            return $this->aprueba($nota);
        })->count();
    }

    public function cuantosReprueban()
    {
        return $this->notas->count() - $this->cuantosAprueban();
    }

    public function finalizar()
    {
        foreach ($this->notas as $nota) {
            $nota->resultado = $this->aprueba($nota);
            $nota->finalizar_ingreso_bimestres = true;
            $nota->save();
        }
    }

    /** Suma las cuatro notas aunque el grado tenga tres unidades: Práctica Supervisada las usa. */
    private function aprueba(Notas $nota)
    {
        $notas = [$nota->nota1, $nota->nota2, $nota->nota3, $nota->nota4];

        return Notas::calcularPromedio($notas, $this->unidades) >= self::PROMEDIO_MINIMO;
    }
}
