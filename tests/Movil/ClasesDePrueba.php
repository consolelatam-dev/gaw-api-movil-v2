<?php

trait ClasesDePrueba
{
    /** @return array [id del docente, id de la clase, id del alumno, id de su inscripción] */
    private function docenteConClase($alumno = 'Ana', $unidades = 4)
    {
        $docente = $this->crearPersona('Mario', 3);
        list(, $alumnoId, $ficha) = $this->familia($alumno, null, $unidades);

        return [$docente, $this->curso($ficha, 'Lectura', ['user_id' => $docente]), $alumnoId, $ficha];
    }

    private function alumnoEn($fichaId, $nombre)
    {
        $id = $this->crearPersona($nombre, 5);
        DB::table('ficha_inscripciones')->insert([
            'estudiante_id' => $id, 'user_id' => $id, 'ciclo_grado_id' => $this->seccionDe($fichaId), 'estado' => 1,
        ]);

        return $id;
    }

    private function fichaDe($alumnoId)
    {
        return DB::table('ficha_inscripciones')->where('estudiante_id', $alumnoId)->value('id');
    }

    private function ponerNotas($fichaId, $claseId, array $notas)
    {
        $columnas = [];
        foreach (array_values($notas) as $i => $nota) {
            $columnas['nota' . ($i + 1)] = $nota;
        }
        $donde = ['ficha_inscripcion_id' => $fichaId, 'docente_curso_id' => $claseId, 'deleted_at' => null];
        if (DB::table('notas')->where($donde)->exists()) {
            DB::table('notas')->where($donde)->update($columnas);
        } else {
            DB::table('notas')->insert($columnas + $donde + ['finalizar_ingreso_recuperaciones' => 0]);
        }
    }
}
