<?php

use App\User;

/**
 * Arma un ciclo 2099 con 2 grados de niveles distintos y 4 fichas, dentro de la
 * transacción del test. Lo usan los tests de Matrículas y de exportaciones.
 */
trait CicloDePrueba
{
    private $ciclo;
    private $grado;
    private $otroGrado;
    private $ficha;

    private function crearCicloDePrueba()
    {
        $this->ciclo = DB::table('ciclos')->insertGetId(['ciclo' => 2099, 'activo' => 0]);
        $grado = $this->gradoConNivel('<>', 0);
        $this->grado = $this->copiarGrado($grado);
        $this->otroGrado = $this->copiarGrado($this->gradoConNivel('<>', $grado->nivel));
        $inscriptor = DB::table('ficha_inscripciones')->groupBy('user_id')->orderByRaw('count(*)')->value('user_id');
        $alumnos = DB::table('ficha_inscripciones')->groupBy('estudiante_id')->orderByRaw('count(*)')->take(4)->pluck('estudiante_id');
        $this->ficha = $this->crearFicha($this->grado, $alumnos[0], $inscriptor, '2099-01-10 08:00:00', 1, 0);
        $this->crearFicha($this->grado, $alumnos[1], $inscriptor, '2099-01-11 08:00:00', 2, 1);
        $this->crearFicha($this->grado, $alumnos[2], User::where('role', 1)->value('id'), '2099-01-10 09:00:00', 1, 1);
        $this->crearFicha($this->otroGrado, $alumnos[3], $inscriptor, '2099-01-10 10:00:00', 2, 0);
    }

    private function gradoConNivel($operador, $nivel)
    {
        return DB::table('ciclo_grados as cg')
            ->join('grados as g', 'g.id', '=', 'cg.grado_id')
            ->whereNull('cg.deleted_at')
            ->where('g.nivel', $operador, $nivel)
            ->orderBy('cg.id', 'desc')
            ->select('cg.grado_id', 'cg.seccion_id', 'g.nivel')
            ->first();
    }

    private function nivelDe($cicloGrado)
    {
        return DB::table('ciclo_grados as cg')->join('grados as g', 'g.id', '=', 'cg.grado_id')->where('cg.id', $cicloGrado)->value('g.nivel');
    }

    private function copiarGrado($grado)
    {
        return DB::table('ciclo_grados')->insertGetId([
            'ciclo_id' => $this->ciclo,
            'grado_id' => $grado->grado_id,
            'seccion_id' => $grado->seccion_id,
        ]);
    }

    private function crearFicha($grado, $alumno, $inscriptor, $fecha, $estado, $becado)
    {
        $id = DB::table('ficha_inscripciones')->insertGetId([
            'ciclo_grado_id' => $grado,
            'estudiante_id' => $alumno,
            'user_id' => $inscriptor,
            'estado' => $estado,
            'es_becado' => $becado,
            'created_at' => $fecha,
        ]);

        return DB::table('ficha_inscripciones')->find($id);
    }
}
