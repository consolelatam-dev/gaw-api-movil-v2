<?php

namespace App\Docencia;

use App\DocenteCursos;
use App\Notas;

/**
 * La recuperación de una clase finalizada: quién tiene derecho, qué nota sacó y cuándo se cierra.
 * Guardar y cerrar son pasos distintos. Lo cerrado no se cambia ni se reabre.
 */
class RecuperacionDeClase
{
    const NOTA_MINIMA = 60;

    private $limite;
    private $conDerecho;
    private $sinDerecho;
    private $cursosPerdidos = [];

    public function __construct(DocenteCursos $clase)
    {
        $this->limite = $clase->ciclogrado->grado->min_cursos_perder;
        $perdieron = $clase->studentsReproach->sortBy(function (Notas $nota) {
            return $nota->fichaestudiante->solo_estudiante->nombre_completo;
        });
        foreach ($perdieron as $nota) {
            $this->cursosPerdidos[$nota->id] = Notas::coursesLostByFicha($nota->ficha_inscripcion_id);
        }
        list($this->conDerecho, $this->sinDerecho) = $perdieron->partition(function (Notas $nota) {
            return $this->cursosPerdidos($nota) <= $this->limite;
        });
    }

    /** Cuántos cursos puede perder un alumno de este grado sin quedarse sin recuperación. */
    public function limite()
    {
        return $this->limite;
    }

    public function conDerecho()
    {
        return $this->conDerecho;
    }

    public function sinDerecho()
    {
        return $this->sinDerecho;
    }

    public function cursosPerdidos(Notas $nota)
    {
        return $this->cursosPerdidos[$nota->id];
    }

    /** Las que todavía se pueden cambiar. */
    public function abiertas()
    {
        return $this->conDerecho->filter(function (Notas $nota) {
            return !$nota->finalizar_ingreso_recuperaciones;
        });
    }

    /** Sin nota es null. El modelo lo convierte en 0, y un 0 es una nota. */
    public static function notaDe(Notas $nota)
    {
        return is_null($nota->getOriginal('nota_recuperacion')) ? null : $nota->nota_recuperacion;
    }

    /** Cómo quedarían las abiertas si se cierra ahora. */
    public function resumen()
    {
        $notas = $this->abiertas()->map(function (Notas $nota) {
            return self::notaDe($nota);
        });
        $sinNota = $notas->filter(function ($nota) {
            return is_null($nota);
        })->count();
        $aprueban = $notas->filter(function ($nota) {
            return $this->aprueba($nota);
        })->count();

        return ['aprueban' => $aprueban, 'reprueban' => $notas->count() - $aprueban - $sinNota, 'sin_nota' => $sinNota];
    }

    /** @param int|null $valor null la deja sin nota */
    public function guardar(Notas $nota, $valor)
    {
        $nota->nota_recuperacion = $valor;
        $nota->resultado_recuperacion = $this->aprueba($valor);
        $nota->fecha_nota_recuperacion = is_null($valor) ? null : date('Y-m-d H:i:s');
        $nota->save();
    }

    /** Quien no tiene nota queda sin nota y reprobado. */
    public function cerrar()
    {
        foreach ($this->abiertas() as $nota) {
            $nota->finalizar_ingreso_recuperaciones = true;
            $nota->save();
        }
    }

    private function aprueba($valor)
    {
        return !is_null($valor) && $valor >= self::NOTA_MINIMA;
    }
}
