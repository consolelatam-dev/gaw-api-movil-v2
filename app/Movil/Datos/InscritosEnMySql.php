<?php

namespace App\Movil\Datos;

use App\Grados;
use App\Movil\Nucleo\Activacion\Familia;
use App\Movil\Nucleo\Activacion\Inscritos;
use App\Movil\Nucleo\Activacion\Persona;
use App\Movil\Nucleo\Activacion\Seccion;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class InscritosEnMySql implements Inscritos
{
    const ALUMNO = 5;
    const ENCARGADO = 6;

    const SECCIONES = 'SELECT cg.id, g.nombre, s.letra, g.nivel, c.ciclo
        FROM ciclo_grados cg
        JOIN grados g ON g.id = cg.grado_id
        JOIN secciones s ON s.id = cg.seccion_id
        JOIN ciclos c ON c.id = cg.ciclo_id
       WHERE cg.deleted_at IS NULL';

    /** Para los selectores de la pantalla. No es una regla: por eso no está en la interfaz. */
    /** El ciclo de ese año y el siguiente, si ya existen. Los anteriores no: sus secciones ya terminaron. */
    public function ciclos($anio)
    {
        return DB::select(
            'SELECT id, ciclo FROM ciclos
              WHERE activo = 1 AND deleted_at IS NULL AND ciclo IN (?, ?)
              ORDER BY ciclo',
            [$anio, $anio + 1]
        );
    }

    /** @return Seccion[] */
    public function secciones($cicloId)
    {
        return array_map([$this, 'comoSeccion'], DB::select(
            self::SECCIONES . ' AND cg.estado = 1 AND cg.ciclo_id = ? ORDER BY g.nivel, g.id, s.letra',
            [$cicloId]
        ));
    }

    public function seccion($seccionId)
    {
        $fila = DB::selectOne(self::SECCIONES . ' AND cg.id = ?', [$seccionId]);

        return $fila ? $this->comoSeccion($fila) : null;
    }

    public function familias($seccionId)
    {
        $filas = DB::select(
            'SELECT a.id, a.first_name, a.last_name, ca.vence_en, ca.usado_en,
                    e.id AS e_id, e.first_name AS e_first_name, e.last_name AS e_last_name,
                    ce.vence_en AS e_vence_en, ce.usado_en AS e_usado_en
               FROM ficha_inscripciones f
               JOIN users a ON a.id = f.estudiante_id AND a.role = ? AND a.deleted_at IS NULL
               LEFT JOIN codigos_activacion ca ON ca.user_id = a.id
               LEFT JOIN user_parents p ON p.user_id = a.id AND p.es_encargado = 1 AND p.deleted_at IS NULL
               LEFT JOIN users e ON e.id = p.parent_id AND e.role = ? AND e.deleted_at IS NULL
               LEFT JOIN codigos_activacion ce ON ce.user_id = e.id
              WHERE f.ciclo_grado_id = ? AND f.estado = 1 AND f.deleted_at IS NULL
              ORDER BY a.last_name, a.first_name, a.id, e.last_name, e.id',
            [self::ALUMNO, self::ENCARGADO, $seccionId]
        );

        // Sale una fila por encargado: se juntan las del mismo alumno
        $alumnos = $encargados = [];
        foreach ($filas as $fila) {
            $alumnos[$fila->id] = $this->comoPersona($fila);
            if ($fila->e_id) {
                $encargados[$fila->id][$fila->e_id] = $this->comoPersona($fila, 'e_');
            }
        }

        return array_map(function (Persona $alumno) use ($encargados) {
            return new Familia($alumno, array_values($encargados[$alumno->id] ?? []));
        }, array_values($alumnos));
    }

    public function buscar($texto, $limite)
    {
        $condicion = '';
        $valores = [];
        foreach (preg_split('/\s+/u', trim($texto), -1, PREG_SPLIT_NO_EMPTY) as $palabra) {
            $condicion .= " AND CONCAT_WS(' ', u.first_name, u.last_name, u.carnet) LIKE ?";
            $valores[] = '%' . addcslashes($palabra, '%_\\') . '%';
        }
        $valores[] = $limite;

        return $this->personas("$condicion ORDER BY u.last_name, u.first_name, u.id LIMIT ?", $valores);
    }

    public function persona($usuarioId)
    {
        return $this->personas(' AND u.id = ?', [$usuarioId])[0] ?? null;
    }

    private function personas($condicion, array $valores)
    {
        $filas = DB::select(
            'SELECT u.id, u.first_name, u.last_name, u.carnet, u.role, c.vence_en, c.usado_en
               FROM users u
               LEFT JOIN codigos_activacion c ON c.user_id = u.id
              WHERE u.role IN (' . self::ALUMNO . ', ' . self::ENCARGADO . ") AND u.deleted_at IS NULL $condicion",
            $valores
        );
        if (!$filas) {
            return [];
        }

        $ids = array_column($filas, 'id');
        $secciones = $this->ultimaSeccionDe($ids);
        $hijos = $this->hijosDe($ids);

        return array_map(function ($fila) use ($secciones, $hijos) {
            if ((int) $fila->role === self::ENCARGADO) {
                $suyos = $hijos[$fila->id] ?? [];
                $niveles = array_unique(array_column($suyos, 'nivel'));
                $nivel = count($niveles) === 1 ? $niveles[0] : null;

                return $this->comoPersona($fila, '', self::encargadoDe(array_column($suyos, 'nombre')), $nivel);
            }
            $seccion = $secciones[$fila->id] ?? null;
            $detalle = $seccion ? "Alumno, $seccion->nombre $seccion->ciclo" : 'Alumno sin inscripción activa';

            return $this->comoPersona($fila, '', $detalle, $seccion ? $seccion->nivel : null);
        }, $filas);
    }

    public static function encargadoDe(array $nombres)
    {
        if (!$nombres) {
            return 'Encargado sin alumnos asociados';
        }
        $ultimo = array_pop($nombres);

        return 'Encargado de ' . ($nombres ? implode(', ', $nombres) . ' y ' : '') . $ultimo;
    }

    /** @return Seccion[] la clave es el id del alumno */
    private function ultimaSeccionDe(array $ids)
    {
        $filas = DB::select(
            'SELECT f.estudiante_id, cg.id, g.nombre, s.letra, g.nivel, c.ciclo
               FROM ficha_inscripciones f
               JOIN ciclo_grados cg ON cg.id = f.ciclo_grado_id
               JOIN grados g ON g.id = cg.grado_id
               JOIN secciones s ON s.id = cg.seccion_id
               JOIN ciclos c ON c.id = cg.ciclo_id
              WHERE f.estado = 1 AND f.deleted_at IS NULL AND f.estudiante_id IN (' . $this->signos($ids) . ')
              ORDER BY c.ciclo, f.id',
            $ids
        );
        $secciones = [];
        foreach ($filas as $fila) {
            $secciones[$fila->estudiante_id] = $this->comoSeccion($fila);
        }

        return $secciones;
    }

    /** @return array la clave es el id del encargado; cada hijo lleva nombre y nivel */
    private function hijosDe(array $ids)
    {
        $filas = DB::select(
            'SELECT p.parent_id, a.id, a.first_name, a.last_name
               FROM user_parents p
               JOIN users a ON a.id = p.user_id AND a.deleted_at IS NULL
              WHERE p.es_encargado = 1 AND p.deleted_at IS NULL AND p.parent_id IN (' . $this->signos($ids) . ')
              ORDER BY a.first_name, a.id',
            $ids
        );
        $secciones = $filas ? $this->ultimaSeccionDe(array_column($filas, 'id')) : [];
        $hijos = [];
        foreach ($filas as $fila) {
            $hijos[$fila->parent_id][] = [
                'nombre' => trim($fila->first_name) . ' ' . trim($fila->last_name),
                'nivel' => isset($secciones[$fila->id]) ? $secciones[$fila->id]->nivel : null,
            ];
        }

        return $hijos;
    }

    private function signos(array $valores)
    {
        return implode(', ', array_fill(0, count($valores), '?'));
    }

    private function comoSeccion($fila)
    {
        $nivel = (new Grados(['nivel' => $fila->nivel]))->descripcion_nivel;

        return new Seccion($fila->id, trim("$fila->nombre $fila->letra $nivel"), $fila->nivel, $fila->ciclo);
    }

    private function comoPersona($fila, $prefijo = '', $detalle = '', $nivel = null)
    {
        return new Persona(
            $fila->{$prefijo . 'id'},
            $fila->{$prefijo . 'first_name'},
            $fila->{$prefijo . 'last_name'},
            $this->fecha($fila->{$prefijo . 'vence_en'}),
            $this->fecha($fila->{$prefijo . 'usado_en'}),
            $detalle,
            $nivel
        );
    }

    private function fecha($texto)
    {
        return $texto ? new DateTimeImmutable($texto) : null;
    }
}
