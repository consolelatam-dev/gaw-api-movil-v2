<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Planificacion\DatosDeTarea;
use App\Movil\Nucleo\Planificacion\DatosDeTema;
use App\Movil\Nucleo\Planificacion\Planificacion;
use App\Movil\Nucleo\Planificacion\TareaGuardada;
use App\Movil\Nucleo\Planificacion\TemaPlaneado;
use App\Movil\Nucleo\Planificacion\UnidadPlaneada;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Support\Facades\DB;

class PlanificacionEnMySql implements Planificacion
{
    /** Los alumnos activos en la sección de la tarea k. Con DISTINCT, quien tenga dos inscripciones sale una vez. */
    const ALUMNOS_DE_LA_TAREA = 'FROM tasks k
        JOIN topics t ON t.id = k.topic_id
        JOIN course_units u ON u.id = t.course_unit_id
        JOIN docente_cursos dc ON dc.id = u.teacher_course_id
        JOIN ficha_inscripciones f ON f.ciclo_grado_id = dc.ciclo_grado_id AND f.estado = 1 AND f.deleted_at IS NULL
        JOIN users al ON al.id = f.estudiante_id
       WHERE k.id = ?';
    const ASIGNAR_A_LA_SECCION = 'INSERT INTO assigned_tasks (task_id, user_id, status, created_at, updated_at)
      SELECT DISTINCT k.id, f.estudiante_id, 0, ?, ? ' . self::ALUMNOS_DE_LA_TAREA;

    public function transaccion(callable $trabajo)
    {
        return DB::transaction($trabajo);
    }

    public function bloquearUnidad($unidadId)
    {
        $unidad = DB::select('SELECT id, value FROM course_units WHERE id = ? FOR UPDATE', [$unidadId])[0];
        $filas = DB::select(
            'SELECT t.id, t.title, t.credits, k.id AS tarea_id, k.value
               FROM topics t
               LEFT JOIN tasks k ON k.topic_id = t.id AND k.deleted_at IS NULL
              WHERE t.course_unit_id = ? AND t.deleted_at IS NULL',
            [$unidadId]
        );

        $temas = [];
        foreach ($filas as $fila) {
            if (!isset($temas[$fila->id])) {
                $temas[$fila->id] = new TemaPlaneado($fila->id, $fila->title, $fila->credits);
            }
            if ($fila->tarea_id !== null) {
                $temas[$fila->id]->tareas[$fila->tarea_id] = (int) round($fila->value * 100);
            }
        }

        return new UnidadPlaneada($unidad->id, $unidad->value, $temas);
    }

    public function tarea($tareaId)
    {
        $fila = DB::select(
            'SELECT k.id, k.topic_id, k.active_until, MAX(a.score) AS nota
               FROM tasks k
               LEFT JOIN assigned_tasks a ON a.task_id = k.id
              WHERE k.id = ?
              GROUP BY k.id',
            [$tareaId]
        )[0];

        return new TareaGuardada($fila->id, $fila->topic_id, new DateTimeImmutable($fila->active_until), $fila->nota);
    }

    public function crearTema($unidadId, DatosDeTema $datos)
    {
        return (int) DB::table('topics')->insertGetId($this->filaDeTema($datos) + [
            'course_unit_id' => $unidadId, 'created_at' => $this->ahora(),
        ]);
    }

    public function cambiarTema($temaId, DatosDeTema $datos)
    {
        DB::table('topics')->where('id', $temaId)->update($this->filaDeTema($datos));
    }

    public function crearTarea($temaId, DatosDeTarea $datos)
    {
        $tareaId = (int) DB::table('tasks')->insertGetId($this->filaDeTarea($temaId, $datos) + ['created_at' => $this->ahora()]);
        DB::insert(self::ASIGNAR_A_LA_SECCION, [$this->ahora(), $this->ahora(), $tareaId]);

        return $tareaId;
    }

    public function cambiarTarea($tareaId, $temaId, DatosDeTarea $datos)
    {
        DB::table('tasks')->where('id', $tareaId)->update($this->filaDeTarea($temaId, $datos));
    }

    public function alumnosDeTarea($tareaId)
    {
        $filas = DB::select(
            'SELECT DISTINCT al.id, al.first_name, al.last_name ' . self::ALUMNOS_DE_LA_TAREA . '
              ORDER BY TRIM(al.first_name), TRIM(al.last_name), al.id',
            [$tareaId]
        );

        return array_map(function ($fila) {
            return new Alumno($fila->id, $fila->first_name, $fila->last_name);
        }, $filas);
    }

    public function idsConLaTarea($tareaId)
    {
        return array_map('intval', DB::table('assigned_tasks')->where('task_id', $tareaId)->pluck('user_id')->all());
    }

    public function asignarATodos($tareaId)
    {
        DB::transaction(function () use ($tareaId) {
            // Como en asignar(): dos pedidos a la vez no la asignan dos veces
            DB::select('SELECT id FROM tasks WHERE id = ? FOR UPDATE', [$tareaId]);
            DB::insert(
                self::ASIGNAR_A_LA_SECCION . ' AND NOT EXISTS (SELECT 1 FROM assigned_tasks a WHERE a.task_id = k.id AND a.user_id = f.estudiante_id)',
                [$this->ahora(), $this->ahora(), $tareaId]
            );
        });
    }

    /** Bloquea la tarea: dos pedidos iguales a la vez no la asignan dos veces. */
    public function asignar($tareaId, $alumnoId)
    {
        DB::transaction(function () use ($tareaId, $alumnoId) {
            DB::select('SELECT id FROM tasks WHERE id = ? FOR UPDATE', [$tareaId]);
            $yaLaTiene = DB::table('assigned_tasks')->where('task_id', $tareaId)->where('user_id', $alumnoId)->exists();
            if (!$yaLaTiene) {
                DB::table('assigned_tasks')->insert([
                    'task_id' => $tareaId, 'user_id' => $alumnoId, 'status' => 0,
                    'created_at' => $this->ahora(), 'updated_at' => $this->ahora(),
                ]);
            }
        });
    }

    private function filaDeTema(DatosDeTema $datos)
    {
        return [
            'title' => $datos->titulo, 'description' => $datos->descripcion, 'credits' => $datos->puntos,
            'updated_at' => $this->ahora(),
        ];
    }

    private function filaDeTarea($temaId, DatosDeTarea $datos)
    {
        return [
            'topic_id' => $temaId,
            'title' => $datos->titulo,
            'description' => $datos->instrucciones,
            'value' => $datos->centesimas / 100,
            'active_since' => $this->local($datos->abre),
            'active_until' => $this->local($datos->vence),
            'accept_delays' => $datos->aceptaAtrasos ? 1 : 0,
            'updated_at' => $this->ahora(),
        ];
    }

    /**
     * Regla 35: la hora la pone PHP, en la zona del colegio, como la guarda la web.
     * NOW() de MySQL puede estar en otra zona: en local va 6 horas adelantado.
     */
    private function local(DateTimeInterface $fecha)
    {
        return DateTimeImmutable::createFromFormat('U', $fecha->getTimestamp())
            ->setTimezone(new DateTimeZone(date_default_timezone_get()))
            ->format('Y-m-d H:i:s');
    }

    private function ahora()
    {
        return date('Y-m-d H:i:s');
    }
}
