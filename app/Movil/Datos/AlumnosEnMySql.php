<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Alumnos\Alumnos;
use Illuminate\Support\Facades\DB;

class AlumnosEnMySql implements Alumnos
{
    const CON_INSCRIPCION = 'a.deleted_at IS NULL AND EXISTS (
        SELECT 1 FROM ficha_inscripciones f
          JOIN ciclo_grados cg ON cg.id = f.ciclo_grado_id
          JOIN ciclos c ON c.id = cg.ciclo_id
         WHERE f.estudiante_id = a.id AND f.estado = 1 AND f.deleted_at IS NULL AND c.ciclo >= ?)';

    public function aCargoDe($encargadoId, $desdeCiclo)
    {
        return $this->comoAlumnos(DB::select(
            'SELECT a.id, a.first_name, a.last_name
               FROM user_parents p
               JOIN users a ON a.id = p.user_id
              WHERE p.parent_id = ? AND p.es_encargado = 1 AND p.deleted_at IS NULL AND ' . self::CON_INSCRIPCION . '
              ORDER BY a.first_name, a.id',
            [$encargadoId, $desdeCiclo]
        ));
    }

    public function elMismo($alumnoId, $desdeCiclo)
    {
        return $this->comoAlumnos(DB::select(
            'SELECT a.id, a.first_name, a.last_name FROM users a WHERE a.id = ? AND ' . self::CON_INSCRIPCION,
            [$alumnoId, $desdeCiclo]
        ));
    }

    private function comoAlumnos(array $filas)
    {
        return array_map(function ($fila) {
            return new Alumno($fila->id, $fila->first_name, $fila->last_name);
        }, $filas);
    }
}
