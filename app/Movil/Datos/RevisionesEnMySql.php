<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\Revision\AlumnoEncontrado;
use App\Movil\Nucleo\Chat\Revision\ConversacionRevisable;
use App\Movil\Nucleo\Chat\Revision\Revision;
use App\Movil\Nucleo\Chat\Revision\Revisiones;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class RevisionesEnMySql implements Revisiones
{
    use ArmaNombre;

    const ALUMNO = 5;
    const COLUMNAS = 'SELECT r.id, r.conversacion_id, r.revisada_por, r.motivo, r.revisada_en, a.first_name, a.last_name
                        FROM chat_revisiones r
                        LEFT JOIN users a ON a.id = r.revisada_por';

    public function buscarAlumnos($texto, $cuantos)
    {
        $condicion = '';
        $valores = [];
        foreach (preg_split('/\s+/u', $texto, -1, PREG_SPLIT_NO_EMPTY) as $palabra) {
            $condicion .= " AND CONCAT_WS(' ', u.first_name, u.last_name, u.carnet) LIKE ?";
            $valores[] = '%' . addcslashes($palabra, '%_\\') . '%';
        }

        return array_map(function ($fila) {
            return new AlumnoEncontrado(
                $fila->id, $this->nombre($fila->first_name, $fila->last_name), $fila->carnet, $fila->deleted_at,
                $fila->conversaciones
            );
        }, DB::select(
            'SELECT u.id, u.first_name, u.last_name, u.carnet, u.deleted_at,
                    (SELECT COUNT(*)
                       FROM chat_conversaciones ch
                       JOIN chat_participantes p ON p.conversacion_id = ch.id AND p.user_id = ch.alumno_id
                      WHERE ch.alumno_id = u.id AND p.ultimo_id > 0) AS conversaciones
               FROM users u
              WHERE u.role = ' . self::ALUMNO . $condicion . '
              ORDER BY u.last_name, u.first_name, u.id
              LIMIT ' . (int) $cuantos,
            $valores
        ));
    }

    public function deAlumno($alumnoId)
    {
        $filas = DB::select(
            'SELECT ch.id, cu.nombre AS curso, g.nombre AS grado, s.letra, c.ciclo, d.first_name, d.last_name,
                    ultimo.enviado_en,
                    (SELECT COUNT(*) FROM chat_mensajes m WHERE m.conversacion_id = ch.id) AS mensajes
               FROM chat_conversaciones ch
               JOIN chat_participantes p ON p.conversacion_id = ch.id AND p.user_id = ch.alumno_id
               JOIN chat_mensajes ultimo ON ultimo.id = p.ultimo_id
               JOIN users d ON d.id = ch.docente_id
               JOIN docente_cursos dc ON dc.id = ch.docente_curso_id
               JOIN cursos cu ON cu.id = dc.curso_id
               JOIN ciclo_grados cg ON cg.id = dc.ciclo_grado_id
               JOIN ciclos c ON c.id = cg.ciclo_id
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
              WHERE ch.alumno_id = ?
              ORDER BY p.ultimo_id DESC',
            [$alumnoId]
        );
        $revisiones = $this->porConversacion($alumnoId);

        return array_map(function ($fila) use ($revisiones) {
            return new ConversacionRevisable(
                $fila->id, $fila->curso, trim($fila->grado) . ' ' . $fila->letra, $fila->ciclo,
                $this->nombre($fila->first_name, $fila->last_name), $fila->mensajes,
                new DateTimeImmutable($fila->enviado_en), $revisiones[$fila->id] ?? []
            );
        }, $filas);
    }

    public function guardar($conversacionId, $administradorId, $motivo, DateTimeInterface $ahora)
    {
        return DB::table('chat_revisiones')->insertGetId([
            'conversacion_id' => $conversacionId, 'revisada_por' => $administradorId, 'motivo' => $motivo,
            'revisada_en' => $ahora->format('Y-m-d H:i:s'),
        ]);
    }

    public function buscar($id)
    {
        $fila = DB::selectOne(self::COLUMNAS . ' WHERE r.id = ?', [$id]);

        return $fila ? $this->revision($fila) : null;
    }

    /** @return array [id de la conversación => Revision[]] */
    private function porConversacion($alumnoId)
    {
        $revisiones = [];
        $filas = DB::select(
            self::COLUMNAS . ' JOIN chat_conversaciones ch ON ch.id = r.conversacion_id
              WHERE ch.alumno_id = ? ORDER BY r.id DESC',
            [$alumnoId]
        );
        foreach ($filas as $fila) {
            $revisiones[$fila->conversacion_id][] = $this->revision($fila);
        }

        return $revisiones;
    }

    private function revision($fila)
    {
        return new Revision(
            $fila->id, $fila->conversacion_id, $fila->revisada_por,
            $fila->revisada_por === null ? null : $this->nombre($fila->first_name, $fila->last_name),
            $fila->motivo, new DateTimeImmutable($fila->revisada_en)
        );
    }
}
