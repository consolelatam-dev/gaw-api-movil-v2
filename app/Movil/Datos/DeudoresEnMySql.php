<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Avisos\Aviso;
use App\Movil\Nucleo\Avisos\Deudores;
use App\Movil\Nucleo\Avisos\Encargado;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class DeudoresEnMySql implements Deudores
{
    const ENCARGADO = 6;

    const COBROS_VENCIDOS = '
               FROM ficha_inscripcion_cargos fc
               JOIN ficha_inscripciones f ON f.id = fc.ficha_inscripcion_id AND f.estado = 1 AND f.deleted_at IS NULL
               JOIN ciclo_grados cg ON cg.id = f.ciclo_grado_id
               JOIN ciclos c ON c.id = cg.ciclo_id
               JOIN users a ON a.id = f.estudiante_id
              WHERE fc.deleted_at IS NULL AND fc.fecha_limite_pago < ? AND ' . PagosEnMySql::PENDIENTE . '
                AND ' . AlumnosEnMySql::CON_INSCRIPCION;

    public function conAlgoVencido($desdeCiclo, DateTimeInterface $hoy)
    {
        $filas = DB::select(
            'SELECT DISTINCT a.id, a.first_name, a.last_name' . self::COBROS_VENCIDOS . ' ORDER BY a.first_name, a.id',
            [$hoy->format('Y-m-d'), $desdeCiclo]
        );

        return array_map(function ($fila) {
            return new Alumno($fila->id, $fila->first_name, $fila->last_name);
        }, $filas);
    }

    public function ciclosConAlgoVencido($desdeCiclo, DateTimeInterface $hoy)
    {
        $filas = DB::select('SELECT DISTINCT c.ciclo' . self::COBROS_VENCIDOS, [$hoy->format('Y-m-d'), $desdeCiclo]);

        return array_map('intval', array_column($filas, 'ciclo'));
    }

    public function encargadosDe(array $alumnosIds)
    {
        $encargados = [];
        foreach ($this->filas($alumnosIds) as $fila) {
            $encargados[$fila->alumno_id][] = new Encargado(
                $fila->id,
                $fila->first_name,
                $fila->last_name,
                $fila->telefonos,
                $fila->le_llega,
                $fila->estado === null ? null : new Aviso(
                    $fila->estado,
                    new DateTimeImmutable($fila->pedido_en),
                    "$fila->autor_nombres $fila->autor_apellidos",
                    $fila->enviado_en === null ? null : new DateTimeImmutable($fila->enviado_en)
                )
            );
        }

        return $encargados;
    }

    private function filas(array $alumnosIds)
    {
        if (!$alumnosIds) {
            return []; // "IN ()" no es SQL válido
        }
        $signos = implode(', ', array_fill(0, count($alumnosIds), '?'));

        return DB::select(
            'SELECT p.user_id AS alumno_id, e.id, e.first_name, e.last_name, e.telefonos,
                    EXISTS (SELECT 1 FROM dispositivos d WHERE d.user_id = e.id) AS le_llega,
                    av.estado, av.pedido_en, av.enviado_en,
                    autor.first_name AS autor_nombres, autor.last_name AS autor_apellidos
               FROM user_parents p
               JOIN users e ON e.id = p.parent_id AND e.role = ? AND e.deleted_at IS NULL
               LEFT JOIN avisos av
                 ON av.id = (SELECT MAX(ultimo.id) FROM avisos ultimo WHERE ultimo.user_id = e.id AND ultimo.tipo = ?)
               LEFT JOIN users autor ON autor.id = av.pedido_por
              WHERE p.es_encargado = 1 AND p.deleted_at IS NULL AND p.user_id IN (' . $signos . ')
              ORDER BY e.last_name, e.id',
            array_merge([self::ENCARGADO, Aviso::PAGO_PENDIENTE], $alumnosIds)
        );
    }
}
