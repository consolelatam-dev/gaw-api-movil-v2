<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Pagos\Cobro;
use App\Movil\Nucleo\Pagos\Pagos;
use Illuminate\Support\Facades\DB;

class PagosEnMySql implements Pagos
{
    /**
     * Estados de gaw: 0 pendiente, 1 pagado, 4 con abono y 5 abono completo. No salen 2 (expulsado) ni 3 (cambio de
     * grado). El monto es lo que falta, salvo en el 1, que conserva lo que se pagó.
     */
    const PENDIENTE = '(fc.estado IN (0, 4) AND fc.monto > 0)';
    const PAGADO = '((fc.estado = 1 AND fc.monto > 0) OR fc.estado = 5 OR (fc.estado = 4 AND fc.monto = 0))';

    public function cobrosDe(array $alumnosIds, $anio)
    {
        $cobros = array_fill_keys($alumnosIds, []);
        foreach ($this->filas($alumnosIds, $anio) as $fila) {
            $cobros[$fila->estudiante_id][] = new Cobro(
                $fila->descripcion,
                round($fila->monto * 100),
                $fila->fecha_limite_pago,
                $fila->pagado,
                (int) $fila->estado === 4,
                $fila->aplicar_moratoria,
                $fila->ciclo
            );
        }

        return $cobros;
    }

    private function filas(array $alumnosIds, $anio)
    {
        if (!$alumnosIds) {
            return []; // "IN ()" no es SQL válido
        }
        $signos = implode(', ', array_fill(0, count($alumnosIds), '?'));

        return DB::select(
            'SELECT f.estudiante_id, ca.descripcion, fc.monto, fc.fecha_limite_pago, fc.estado, ca.aplicar_moratoria,
                    ' . self::PAGADO . ' AS pagado, c.ciclo
               FROM ficha_inscripciones f
               JOIN ciclo_grados cg ON cg.id = f.ciclo_grado_id
               JOIN ciclos c ON c.id = cg.ciclo_id
               JOIN ficha_inscripcion_cargos fc ON fc.ficha_inscripcion_id = f.id AND fc.deleted_at IS NULL
               LEFT JOIN ciclo_grado_cargos cgc ON cgc.id = fc.ciclo_grado_cargo_id
               LEFT JOIN cargos ca ON ca.id = COALESCE(cgc.cargo_id, fc.cargo_id)
              WHERE f.estudiante_id IN (' . $signos . ') AND f.estado = 1 AND f.deleted_at IS NULL
                AND (' . self::PENDIENTE . ' OR (c.ciclo = ? AND ' . self::PAGADO . '))
              ORDER BY fc.fecha_limite_pago, fc.id',
            array_merge($alumnosIds, [$anio])
        );
    }
}
