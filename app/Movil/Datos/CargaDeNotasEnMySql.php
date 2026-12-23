<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Docencia\AlumnoConNotas;
use App\Movil\Nucleo\Docencia\CargaDeNotas;
use App\Movil\Nucleo\Docencia\ClaseConNotas;
use App\Movil\Nucleo\Notas\CursoEspecial;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class CargaDeNotasEnMySql implements CargaDeNotas
{
    public function transaccion(callable $trabajo)
    {
        return DB::transaction($trabajo);
    }

    /**
     * Una sola consulta: la clase, si es suya, con sus alumnos y notas. FOR UPDATE bloquea las filas leídas hasta el
     * final de la transacción, también la de docente_cursos: otro guardado en esta clase espera a que este termine.
     * Una clase suya sin alumnos activos responde como si no existiera: no hay a quién ponerle nota.
     */
    public function claseBloqueada($docenteId, $ciclo, $claseId)
    {
        $filas = DB::select(
            'SELECT dc.id AS clase, c.ciclo, cu.nombre AS curso, cu.afecta_promedio, g.nombre AS grado, s.letra,
                    g.cantidad_ingreso_notas AS unidades, ' . DocenciaEnMySql::COLUMNAS_DE_NOTAS . '
               FROM ' . DocenciaEnMySql::CURSOS . '
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
               JOIN cursos cu ON cu.id = dc.curso_id
               ' . DocenciaEnMySql::INSCRITOS_CON_NOTAS . '
              WHERE dc.id = ? AND ' . DocenciaEnMySql::ES_SUYO . ' AND c.ciclo = ?
              ' . DocenciaEnMySql::ORDEN_DE_ALUMNOS . '
              FOR UPDATE',
            [$claseId, $docenteId, $ciclo]
        );
        if (!$filas) {
            return null;
        }
        $primera = $filas[0];
        $clase = new ClaseConNotas(
            $primera->clase, $primera->ciclo, $primera->curso, trim($primera->grado) . ' ' . $primera->letra, $primera->unidades,
            CursoEspecial::es($primera->curso, $primera->afecta_promedio)
        );
        $clase->alumnos = DocenciaEnMySql::alumnosConNotas($filas, $clase->unidades);

        return $clase;
    }

    /**
     * Un solo INSERT para todas: la fila que ya existe choca con su id y se actualiza (ON DUPLICATE KEY UPDATE);
     * la que no existe (id null) se crea. Solo cambia la columna de esa unidad y updated_at.
     */
    public function guardar(ClaseConNotas $clase, $unidad, array $cambios, DateTimeInterface $ahora)
    {
        $columna = $this->columna($unidad);
        $momento = $ahora->format('Y-m-d H:i:s');
        $valores = [];
        $datos = [];
        foreach ($cambios as list($deAlumno, $nota)) {
            /** @var AlumnoConNotas $deAlumno */
            $valores[] = '(?, ?, ?, ?, ?, ?)';
            array_push($datos, $deAlumno->notaId, $deAlumno->fichaId, $clase->id, $nota, $momento, $momento);
        }

        DB::insert(
            "INSERT INTO notas (id, ficha_inscripcion_id, docente_curso_id, $columna, created_at, updated_at)
             VALUES " . implode(', ', $valores) . "
             ON DUPLICATE KEY UPDATE $columna = VALUES($columna), updated_at = VALUES(updated_at)",
            $datos
        );
    }

    /** El nombre de la columna va dentro del SQL: por eso solo puede salir de esta lista. */
    private function columna($unidad)
    {
        $columnas = [1 => 'nota1', 2 => 'nota2', 3 => 'nota3', 4 => 'nota4'];
        if (!isset($columnas[$unidad])) {
            throw new \InvalidArgumentException("No existe la unidad $unidad");
        }

        return $columnas[$unidad];
    }
}
