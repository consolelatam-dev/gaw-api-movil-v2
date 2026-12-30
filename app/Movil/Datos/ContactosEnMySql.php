<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\Contacto;
use App\Movil\Nucleo\Chat\Contactos;
use Illuminate\Support\Facades\DB;

class ContactosEnMySql implements Contactos
{
    use ArmaNombre;

    /**
     * Parte de las notas, como Cursos: el curso que le sale al alumno. Sin segundo semestre (periodo 2), que la app del
     * docente no muestra. Con dos inscripciones activas en el año vale la más nueva, la misma que elige Cursos.
     */
    const PAREJAS = 'SELECT dc.id AS clase_id, cu.nombre AS curso, ch.id AS chat_id,
            al.id AS alumno_id, al.first_name AS alumno_nombres, al.last_name AS alumno_apellidos,
            d.id AS docente_id, d.first_name AS docente_nombres, d.last_name AS docente_apellidos
        FROM ' . NotasEnMySql::DE_CURSOS_ACTIVOS . ' AND dc.periodo = 1
        JOIN cursos cu ON cu.id = dc.curso_id
        JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id AND cg.deleted_at IS NULL
        JOIN ciclos c ON c.id = cg.ciclo_id
        JOIN ficha_inscripciones f ON f.id = n.ficha_inscripcion_id AND f.estado = 1 AND f.deleted_at IS NULL
        JOIN users al ON al.id = f.estudiante_id AND al.deleted_at IS NULL
        JOIN users d ON d.id = dc.user_id AND d.deleted_at IS NULL
        LEFT JOIN chat_conversaciones ch
            ON ch.docente_curso_id = dc.id AND ch.alumno_id = al.id AND ch.docente_id = d.id
        WHERE n.deleted_at IS NULL AND c.ciclo = ?
          AND NOT EXISTS (
            SELECT 1 FROM ficha_inscripciones f2
              JOIN ciclo_grados cg2 ON cg2.id = f2.ciclo_grado_id
             WHERE f2.estudiante_id = f.estudiante_id AND f2.id > f.id AND cg2.ciclo_id = cg.ciclo_id
               AND f2.estado = 1 AND f2.deleted_at IS NULL)';

    public function delAlumno($alumnoId, $ciclo)
    {
        return $this->contactos('AND f.estudiante_id = ? ORDER BY cu.nombre, dc.id', [$ciclo, $alumnoId]);
    }

    public function deClase($claseId, $ciclo)
    {
        return $this->contactos(
            'AND dc.id = ? ORDER BY TRIM(al.first_name), TRIM(al.last_name), al.id', [$ciclo, $claseId]
        );
    }

    public function buscar($claseId, $alumnoId, $ciclo)
    {
        $contactos = $this->contactos('AND dc.id = ? AND f.estudiante_id = ?', [$ciclo, $claseId, $alumnoId]);

        return $contactos ? $contactos[0] : null;
    }

    private function contactos($condicion, array $valores)
    {
        $contactos = [];
        foreach (DB::select(self::PAREJAS . ' ' . $condicion, $valores) as $fila) {
            // Con la llave, una fila de notas repetida no repite el contacto
            $contactos["$fila->clase_id-$fila->alumno_id"] = new Contacto(
                $fila->clase_id, $fila->curso,
                $fila->alumno_id, $this->nombre($fila->alumno_nombres, $fila->alumno_apellidos),
                $fila->docente_id, $this->nombre($fila->docente_nombres, $fila->docente_apellidos),
                $fila->chat_id
            );
        }

        return array_values($contactos);
    }

    public function chatsAbiertos(array $chatIds, $ciclo)
    {
        if (!$chatIds) {
            return [];
        }
        $marcas = implode(', ', array_fill(0, count($chatIds), '?'));

        return array_column($this->contactos("AND ch.id IN ($marcas)", array_merge([$ciclo], $chatIds)), 'chatId');
    }
}
