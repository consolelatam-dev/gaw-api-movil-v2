<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Cursos\Curso;
use App\Movil\Nucleo\Cursos\Unidad;
use App\Movil\Nucleo\Docencia\AlumnoConNotas;
use App\Movil\Nucleo\Docencia\ClaseConNotas;
use App\Movil\Nucleo\Docencia\Docencia;
use App\Movil\Nucleo\Docencia\EntregaDeAlumno;
use App\Movil\Nucleo\Docencia\Grado;
use App\Movil\Nucleo\Docencia\ResumenDeUnidad;
use App\Movil\Nucleo\Docencia\TareaConResumen;
use App\Movil\Nucleo\Notas\CursoEspecial;
use App\Movil\Nucleo\Notas\NotasPorUnidad;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class DocenciaEnMySql implements Docencia
{
    use ArmaTemas;

    /** Los cursos activos, con su año. El periodo 2 es solo de grados semestrales, que hoy no hay. */
    const CURSOS = 'docente_cursos dc
        JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id AND cg.deleted_at IS NULL
        JOIN ciclos c ON c.id = cg.ciclo_id';
    const ES_SUYO = 'dc.user_id = ? AND dc.estado = 1 AND dc.periodo = 1 AND dc.deleted_at IS NULL';

    /** Los alumnos activos en la sección del curso. Con IN, quien tenga dos inscripciones cuenta una vez. */
    const ALUMNO_ACTIVO = 'a.user_id IN (
        SELECT f.estudiante_id FROM ficha_inscripciones f
         WHERE f.ciclo_grado_id = dc.ciclo_grado_id AND f.estado = 1 AND f.deleted_at IS NULL)';

    /**
     * Las notas de la clase empiezan por las inscripciones y no por las notas: así no salen los retirados,
     * y quien no tenga fila sale con guiones. Lo usan ver (B-24) y cargar (B-25), para que hablen de los mismos alumnos.
     */
    const COLUMNAS_DE_NOTAS = 'al.id, al.first_name, al.last_name, f.id AS ficha_id,
        n.id AS nota_id, n.nota1, n.nota2, n.nota3, n.nota4, n.finalizar_ingreso_bimestres AS cerrada';
    const INSCRITOS_CON_NOTAS = 'JOIN ficha_inscripciones f
            ON f.ciclo_grado_id = dc.ciclo_grado_id AND f.estado = 1 AND f.deleted_at IS NULL
        JOIN users al ON al.id = f.estudiante_id
        LEFT JOIN notas n ON n.ficha_inscripcion_id = f.id AND n.docente_curso_id = dc.id AND n.deleted_at IS NULL';
    const ORDEN_DE_ALUMNOS = 'ORDER BY TRIM(al.first_name), TRIM(al.last_name), al.id, n.id IS NOT NULL, f.id';

    public function primerCiclo($docenteId, $desdeCiclo, $hastaCiclo)
    {
        $filas = DB::select(
            'SELECT MIN(c.ciclo) AS ciclo FROM ' . self::CURSOS . '
              WHERE ' . self::ES_SUYO . ' AND c.ciclo BETWEEN ? AND ?',
            [$docenteId, $desdeCiclo, $hastaCiclo]
        );

        return $filas[0]->ciclo === null ? null : (int) $filas[0]->ciclo;
    }

    /** Cada fila es una unidad. Un curso sin unidades trae una sola fila, con la unidad en null. */
    public function grados($docenteId, $ciclo)
    {
        $filas = DB::select(
            'SELECT cg.id AS seccion_id, g.nombre AS grado, s.letra, dc.id AS grupo, cu.id, cu.nombre,
                    u.id AS unidad_id, u.name AS unidad
               FROM ' . self::CURSOS . '
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
               JOIN cursos cu ON cu.id = dc.curso_id
               LEFT JOIN course_units u ON ' . CursosEnMySql::UNIDAD_ABIERTA . '
              WHERE ' . self::ES_SUYO . ' AND c.ciclo = ?
              ORDER BY g.nivel, g.id, s.letra, cg.id, cu.nombre, dc.id, u.id',
            [$docenteId, $ciclo]
        );

        $grados = [];
        foreach ($filas as $fila) {
            if (!isset($grados[$fila->seccion_id])) {
                $grados[$fila->seccion_id] = new Grado($fila->seccion_id, trim($fila->grado) . ' ' . $fila->letra);
            }
            $cursos = &$grados[$fila->seccion_id]->cursos;
            if (!isset($cursos[$fila->grupo])) {
                $cursos[$fila->grupo] = new Curso($fila->id, $fila->nombre);
                $cursos[$fila->grupo]->clase = (int) $fila->grupo;
            }
            if ($fila->unidad_id !== null) {
                $cursos[$fila->grupo]->unidades[] = new Unidad($fila->unidad_id, $fila->unidad);
            }
        }

        return array_values($grados);
    }

    /** La base deja asignar dos veces la misma tarea: se cuentan parejas de tarea y alumno, no filas. */
    public function resumenDeUnidades($docenteId, $ciclo, DateTimeInterface $ahora)
    {
        $filas = DB::select(
            'SELECT u.id, MAX(k.active_since <= ?) AS empezo,
                    COUNT(DISTINCT a.task_id, a.user_id) AS entregaron,
                    COUNT(DISTINCT IF(a.status = 3, a.task_id, NULL), a.user_id) AS calificadas
               FROM ' . self::CURSOS . '
               JOIN course_units u ON ' . CursosEnMySql::UNIDAD_ABIERTA . '
               JOIN topics t ON t.course_unit_id = u.id AND t.deleted_at IS NULL
               JOIN tasks k ON k.topic_id = t.id AND k.deleted_at IS NULL
               LEFT JOIN assigned_tasks a ON a.task_id = k.id AND a.status IN (2, 3) AND ' . self::ALUMNO_ACTIVO . '
              WHERE ' . self::ES_SUYO . ' AND c.ciclo = ?
              GROUP BY u.id',
            [$ahora->format('Y-m-d H:i:s'), $docenteId, $ciclo]
        );

        $resumenes = [];
        foreach ($filas as $fila) {
            $resumenes[$fila->id] = new ResumenDeUnidad($fila->entregaron - $fila->calificadas, $fila->empezo);
        }

        return $resumenes;
    }

    public function tieneUnidad($docenteId, $ciclo, $unidadId)
    {
        return (bool) DB::select(
            'SELECT 1 FROM ' . self::CURSOS . '
               JOIN course_units u ON ' . CursosEnMySql::UNIDAD_ABIERTA . '
              WHERE u.id = ? AND ' . self::ES_SUYO . ' AND c.ciclo = ?
              LIMIT 1',
            [$unidadId, $docenteId, $ciclo]
        );
    }

    public function tieneTarea($docenteId, $ciclo, $tareaId)
    {
        return $this->unidadDeTarea($docenteId, $ciclo, $tareaId) !== null;
    }

    public function unidadDeTema($docenteId, $ciclo, $temaId)
    {
        return $this->unidadDonde('t.id = ?', $temaId, $docenteId, $ciclo);
    }

    public function unidadDeTarea($docenteId, $ciclo, $tareaId)
    {
        return $this->unidadDonde('k.id = ?', $tareaId, $docenteId, $ciclo, 'JOIN tasks k ON k.topic_id = t.id AND k.deleted_at IS NULL');
    }

    private function unidadDonde($condicion, $id, $docenteId, $ciclo, $union = '')
    {
        $filas = DB::select(
            'SELECT u.id FROM ' . self::CURSOS . '
               JOIN course_units u ON ' . CursosEnMySql::UNIDAD_ABIERTA . '
               JOIN topics t ON t.course_unit_id = u.id AND t.deleted_at IS NULL
               ' . $union . '
              WHERE ' . $condicion . ' AND ' . self::ES_SUYO . ' AND c.ciclo = ?
              LIMIT 1',
            [$id, $docenteId, $ciclo]
        );

        return $filas ? (int) $filas[0]->id : null;
    }

    public function temas($unidadId)
    {
        $filas = DB::select(
            'SELECT t.id AS tema_id, t.title AS tema, t.description AS tema_descripcion, t.credits,
                    k.id, k.title, k.description, k.value, k.active_since, k.active_until, k.accept_delays,
                    COUNT(DISTINCT a.user_id) AS asignados,
                    COUNT(DISTINCT IF(a.status IN (2, 3), a.user_id, NULL)) AS entregaron,
                    COUNT(DISTINCT IF(a.status = 3, a.user_id, NULL)) AS calificadas
               FROM topics t
               JOIN course_units u ON u.id = t.course_unit_id
               JOIN docente_cursos dc ON dc.id = u.teacher_course_id
               LEFT JOIN tasks k ON k.topic_id = t.id AND k.deleted_at IS NULL
               LEFT JOIN assigned_tasks a ON a.task_id = k.id AND ' . self::ALUMNO_ACTIVO . '
              WHERE t.course_unit_id = ? AND t.deleted_at IS NULL
              GROUP BY t.id, k.id
              ORDER BY t.id, k.id',
            [$unidadId]
        );

        return $this->armarTemas($filas, function ($fila) {
            return new TareaConResumen($this->armarTarea($fila), $fila->asignados, $fila->entregaron, $fila->calificadas);
        });
    }

    public function entregas($tareaId)
    {
        $filas = DB::select(
            'SELECT al.id, al.first_name, al.last_name, a.status, a.score, a.delivered_at, a.path
               FROM tasks k
               JOIN topics t ON t.id = k.topic_id
               JOIN course_units u ON u.id = t.course_unit_id
               JOIN docente_cursos dc ON dc.id = u.teacher_course_id
               JOIN assigned_tasks a ON a.task_id = k.id AND ' . self::ALUMNO_ACTIVO . '
               JOIN users al ON al.id = a.user_id
              WHERE k.id = ?
              ORDER BY TRIM(al.first_name), TRIM(al.last_name), al.id, a.status',
            [$tareaId]
        );

        $entregas = [];
        foreach ($filas as $fila) {
            // La base deja asignar dos veces la misma tarea. Queda la más avanzada, que es la última
            $alumno = new Alumno($fila->id, $fila->first_name, $fila->last_name);
            $entregas[$fila->id] = new EntregaDeAlumno($alumno, $this->armarEntrega($fila));
        }

        return array_values($entregas);
    }

    public function clase($docenteId, $ciclo, $claseId)
    {
        $filas = DB::select(
            'SELECT dc.id, c.ciclo, cu.nombre AS curso, cu.afecta_promedio, g.nombre AS grado, s.letra, g.cantidad_ingreso_notas AS unidades
               FROM ' . self::CURSOS . '
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
               JOIN cursos cu ON cu.id = dc.curso_id
              WHERE dc.id = ? AND ' . self::ES_SUYO . ' AND c.ciclo = ?',
            [$claseId, $docenteId, $ciclo]
        );
        if (!$filas) {
            return null;
        }
        $fila = $filas[0];

        return new ClaseConNotas(
            $fila->id, $fila->ciclo, $fila->curso, trim($fila->grado) . ' ' . $fila->letra, $fila->unidades,
            CursoEspecial::es($fila->curso, $fila->afecta_promedio)
        );
    }

    public function notasDeClase(ClaseConNotas $clase)
    {
        $filas = DB::select(
            'SELECT ' . self::COLUMNAS_DE_NOTAS . '
               FROM docente_cursos dc
               ' . self::INSCRITOS_CON_NOTAS . '
              WHERE dc.id = ?
              ' . self::ORDEN_DE_ALUMNOS,
            [$clase->id]
        );

        return self::alumnosConNotas($filas, $clase->unidades);
    }

    /** Con dos inscripciones activas en la sección, queda la última que tiene fila de notas (por ORDEN_DE_ALUMNOS). */
    public static function alumnosConNotas(array $filas, $unidades)
    {
        $alumnos = [];
        foreach ($filas as $fila) {
            $notas = array_slice([$fila->nota1, $fila->nota2, $fila->nota3, $fila->nota4], 0, $unidades);
            $alumno = new Alumno($fila->id, $fila->first_name, $fila->last_name);
            $alumnos[$fila->id] = new AlumnoConNotas(
                $alumno, new NotasPorUnidad($notas), $fila->ficha_id, $fila->nota_id, $fila->cerrada
            );
        }

        return array_values($alumnos);
    }
}
