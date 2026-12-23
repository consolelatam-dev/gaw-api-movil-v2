<?php

namespace App\Movil\Nucleo\Notas;

/** Las notas de un curso, una por unidad, y su promedio. Lo usan la familia y el docente, para que vean lo mismo. */
class NotasPorUnidad
{
    /** @var array una por unidad; null si el docente todavía no la ha puesto */
    public $notas;

    public function __construct(array $notas)
    {
        $this->notas = array_map(function ($nota) {
            return $nota === null ? null : (int) $nota;
        }, array_values($notas));
    }

    /** Solo cuentan las unidades que ya tienen nota. Sin ninguna, no hay promedio. */
    public function promedio($decimales = 0)
    {
        $puestas = $this->puestas();
        if (!$puestas) {
            return null;
        }
        $promedio = round(array_sum($puestas) / count($puestas), $decimales);

        return $decimales ? $promedio : (int) $promedio;
    }

    public function cuantasPuestas()
    {
        return count($this->puestas());
    }

    private function puestas()
    {
        return array_filter($this->notas, function ($nota) {
            return $nota !== null;
        });
    }
}
