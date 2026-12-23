<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Notas\CursoConNotas;
use App\Movil\Nucleo\Notas\CursoEspecial;
use App\Movil\Nucleo\Notas\Inscripcion;
use App\Movil\Nucleo\Notas\Notas;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class NotasEnMySql implements Notas
{
    /** Los cursos que el colegio tiene activos. */
    const DE_CURSOS_ACTIVOS = 'notas n
        JOIN docente_cursos dc ON dc.id = n.docente_curso_id AND dc.estado = 1 AND dc.deleted_at IS NULL';

    public function inscripciones($alumnoId, DateTimeInterface $hoy)
    {
        // Vencido es lo mismo que en la pantalla de cobranza: pendiente y con la fecha límite ya pasada
        $filas = DB::select(
            'SELECT f.id, c.ciclo, g.nombre, s.letra, g.cantidad_ingreso_notas AS unidades,
                    c.id AS ciclo_id, g.es_semestral,
                    EXISTS (SELECT 1 FROM ' . self::DE_CURSOS_ACTIVOS . '
                             WHERE n.ficha_inscripcion_id = f.id AND n.deleted_at IS NULL AND dc.periodo = 1
                               AND COALESCE(n.nota1, n.nota2, n.nota3, n.nota4) IS NOT NULL) AS tiene_notas,
                    EXISTS (SELECT 1 FROM ficha_inscripcion_cargos fc
                             WHERE fc.ficha_inscripcion_id = f.id AND fc.deleted_at IS NULL
                               AND fc.estado = 0 AND fc.monto > 0 AND fc.fecha_limite_pago < ?) AS bloqueada
               FROM ficha_inscripciones f
               JOIN ciclo_grados cg ON cg.id = f.ciclo_grado_id
               JOIN ciclos c ON c.id = cg.ciclo_id
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
              WHERE f.estudiante_id = ? AND f.estado = 1 AND f.deleted_at IS NULL
              ORDER BY c.ciclo DESC, f.id DESC',
            [$hoy->format('Y-m-d'), $alumnoId]
        );

        return array_map(function ($fila) {
            return new Inscripcion(
                $fila->id,
                $fila->ciclo,
                trim(trim($fila->nombre) . ' ' . $fila->letra),
                $fila->unidades,
                $fila->tiene_notas,
                $fila->bloqueada,
                $fila->ciclo_id,
                $fila->es_semestral
            );
        }, $filas);
    }

    public function cursos(Inscripcion $inscripcion, $semestre = 1)
    {
        $filas = DB::select(
            'SELECT cu.nombre, cu.afecta_promedio, n.nota1, n.nota2, n.nota3, n.nota4
               FROM ' . self::DE_CURSOS_ACTIVOS . '
               JOIN cursos cu ON cu.id = dc.curso_id
              WHERE n.ficha_inscripcion_id = ? AND n.deleted_at IS NULL AND dc.periodo = ?
              ORDER BY cu.nombre, n.id',
            [$inscripcion->id, $semestre]
        );

        return array_map(function ($fila) use ($inscripcion) {
            $notas = [$fila->nota1, $fila->nota2, $fila->nota3, $fila->nota4];

            $especial = CursoEspecial::es($fila->nombre, $fila->afecta_promedio);
            $unidades = CursoEspecial::unidades($especial, $inscripcion->unidades);

            return new CursoConNotas($fila->nombre, array_slice($notas, 0, $unidades), $especial);
        }, $filas);
    }
}
