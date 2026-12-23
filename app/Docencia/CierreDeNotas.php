<?php

namespace App\Docencia;

use App\DocenteCursos;
use App\Movil\Nucleo\Notas\CursoEspecial;
use App\Notas;

/**
 * Cuándo se puede finalizar una clase y quién la aprueba.
 * Mira solo a los inscritos: `DocenteCursos::notas` ya deja afuera a los retirados.
 * Lo que ya se finalizó no se vuelve a tocar: quien se inscribe después se finaliza aparte.
 */
class CierreDeNotas
{
    const PROMEDIO_MINIMO = 60;

    private $notas;
    /** Entre cuántas se divide el promedio: las del grado. */
    private $unidades;
    /** Cuántas tienen que estar puestas. Un curso especial lleva sus cuatro fases, también en un grado de tres. */
    private $exigidas;

    public function __construct(DocenteCursos $clase)
    {
        $this->notas = $clase->notas;
        $this->unidades = (int) $clase->ciclogrado->grado->cantidad_ingreso_notas;
        $especial = CursoEspecial::es($clase->curso->nombre, $clase->curso->afecta_promedio);
        $this->exigidas = CursoEspecial::unidades($especial, $this->unidades);
    }

    public function sePuede()
    {
        return !$this->yaEstaFinalizada() && $this->incompletas()->isEmpty();
    }

    public function yaEstaFinalizada()
    {
        return Notas::closeInNotas($this->notas->pluck('finalizar_ingreso_bimestres')->all());
    }

    /** Las que todavía no se finalizaron. */
    public function abiertas()
    {
        return $this->notas->filter(function (Notas $nota) {
            return !$nota->finalizar_ingreso_bimestres;
        });
    }

    /** Las abiertas con alguna unidad vacía. Un 0 es una nota. */
    public function incompletas()
    {
        return $this->abiertas()->filter(function (Notas $nota) {
            foreach (range(1, $this->exigidas) as $unidad) {
                if (is_null($nota->getOriginal("nota$unidad"))) {
                    return true;
                }
            }

            return false;
        });
    }

    /** De las abiertas: son las que va a cambiar finalizar(). */
    public function cuantosAprueban()
    {
        return $this->abiertas()->filter(function (Notas $nota) {
            return $this->aprueba($nota);
        })->count();
    }

    public function cuantosReprueban()
    {
        return $this->abiertas()->count() - $this->cuantosAprueban();
    }

    public function finalizar()
    {
        foreach ($this->abiertas() as $nota) {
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
