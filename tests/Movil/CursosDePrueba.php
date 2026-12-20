<?php

/** Lo que comparten las pruebas de cursos del alumno y del docente. Se usa junto con FamiliaDePrueba. */
trait CursosDePrueba
{
    private function fecha($texto)
    {
        return (new DateTimeImmutable($texto))->format(DATE_ATOM);
    }

    private function seccionDe($fichaId)
    {
        return DB::table('ficha_inscripciones')->where('id', $fichaId)->value('ciclo_grado_id');
    }

    private function cursoDe($docenteCursoId)
    {
        return DB::table('docente_cursos')->where('id', $docenteCursoId)->value('curso_id');
    }

    /** El alumno queda en un curso por su fila de notas, aunque esté vacía. */
    private function curso($fichaId, $nombre, array $cambios = [])
    {
        $docenteCurso = DB::table('docente_cursos')->insertGetId($cambios + [
            'ciclo_grado_id' => $this->seccionDe($fichaId), 'estado' => 1, 'periodo' => 1,
            'curso_id' => DB::table('cursos')->insertGetId(['nombre' => $nombre, 'afecta_promedio' => 1]),
        ]);
        DB::table('notas')->insert([
            'ficha_inscripcion_id' => $fichaId, 'docente_curso_id' => $docenteCurso, 'finalizar_ingreso_recuperaciones' => 0,
        ]);

        return $docenteCurso;
    }

    private function unidad($docenteCursoId, $nombre = 'Unidad 1', array $cambios = [])
    {
        return DB::table('course_units')->insertGetId($cambios + [
            'teacher_course_id' => $docenteCursoId, 'name' => $nombre, 'value' => 100, 'percentage' => 25, 'open' => 1,
        ]);
    }

    private function tema($unidadId, $titulo, array $cambios = [])
    {
        return DB::table('topics')->insertGetId($cambios + [
            'course_unit_id' => $unidadId, 'title' => $titulo, 'description' => 'Partes ', 'credits' => 30,
        ]);
    }

    private function tarea($temaId, $titulo, array $cambios = [])
    {
        return DB::table('tasks')->insertGetId($cambios + [
            'topic_id' => $temaId, 'title' => $titulo, 'description' => 'Leer ', 'value' => 10,
            'active_since' => '2026-12-01 08:00:00', 'active_until' => '2026-12-18 23:59:59', 'accept_delays' => 0,
        ]);
    }

    private function asignar($tareaId, $alumnoId, array $cambios = [])
    {
        DB::table('assigned_tasks')->insert($cambios + ['task_id' => $tareaId, 'user_id' => $alumnoId, 'status' => 0]);
    }
}
