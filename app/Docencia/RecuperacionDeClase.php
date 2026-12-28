<?php

namespace App\Docencia;

use App\DocenteCursos;
use App\Notas;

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
