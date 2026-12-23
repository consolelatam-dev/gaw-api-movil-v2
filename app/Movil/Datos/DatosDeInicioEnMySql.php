<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Inicio\AsistenciaDelDia;
use App\Movil\Nucleo\Inicio\DatosDeInicio;
use App\Movil\Nucleo\Inicio\Falta;
use App\Movil\Nucleo\Inicio\TotalesDelDocente;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class DatosDeInicioEnMySql implements DatosDeInicio
{
    const CLASES_DEL_DOCENTE = 'docente_cursos dc
        JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id AND cg.deleted_at IS NULL
        JOIN ciclos c ON c.id = cg.ciclo_id
       WHERE dc.user_id = ? AND c.ciclo = ? AND dc.estado = 1 AND dc.deleted_at IS NULL';

    public function totalesDelDocente($docenteId, $ciclo)
    {
        // Con IN, los alumnos de una sección cuentan una vez aunque el docente dé varios cursos ahí
        $fila = DB::selectOne(
            'SELECT (SELECT COUNT(DISTINCT cg.id) FROM ' . self::CLASES_DEL_DOCENTE . ') AS grados,
                    (SELECT COUNT(*) FROM ' . self::CLASES_DEL_DOCENTE . ') AS cursos,
                    (SELECT COUNT(*) FROM ficha_inscripciones f
                      WHERE f.estado = 1 AND f.deleted_at IS NULL
                        AND f.ciclo_grado_id IN (SELECT cg.id FROM ' . self::CLASES_DEL_DOCENTE . ')) AS estudiantes,
                    (SELECT COUNT(*) FROM faltas WHERE user_id = ?) AS faltas',
            [$docenteId, $ciclo, $docenteId, $ciclo, $docenteId, $ciclo, $docenteId]
        );

        return new TotalesDelDocente($fila->grados, $fila->cursos, $fila->estudiantes, $fila->faltas);
    }

    public function faltas($inscripcionId)
    {
        $filas = DB::select(
            'SELECT fa.descripcion, fa.resolucion, fa.estado,
                    CONCAT_WS(" ", TRIM(reg.last_name), TRIM(reg.first_name)) AS registro,
                    CONCAT_WS(" ", TRIM(res.last_name), TRIM(res.first_name)) AS resolvio
               FROM faltas fa
               LEFT JOIN users reg ON reg.id = fa.user_id
               LEFT JOIN users res ON res.id = fa.usuario_resolvio
              WHERE fa.ficha_inscripcion_id = ?
              ORDER BY fa.id',
            [$inscripcionId]
        );

        return array_map(function ($fila) {
            return new Falta($fila->descripcion, $fila->resolucion, $fila->registro, $fila->resolvio, $fila->estado);
        }, $filas);
    }

    /** Estados de gaw: 1 entrada, 2 salida y 3 permiso. */
    public function asistencia($alumnoId, DateTimeInterface $dia)
    {
        $fila = DB::selectOne(
            'SELECT MIN(CASE WHEN a.estado = 1 THEN a.fechahora END) AS entrada,
                    MAX(CASE WHEN a.estado = 2 THEN a.fechahora END) AS salida
               FROM ficha_inscripciones f
               JOIN asistencias a ON a.ficha_inscripcion_id = f.id
              WHERE f.estudiante_id = ? AND f.deleted_at IS NULL AND a.fechahora BETWEEN ? AND ?',
            [$alumnoId, $dia->format('Y-m-d 00:00:00'), $dia->format('Y-m-d 23:59:59')]
        );

        return new AsistenciaDelDia($fila->entrada, $fila->salida);
    }
}
