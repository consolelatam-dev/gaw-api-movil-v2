<?php

use App\User;
use Junity\Hashids\Facades\Hashids;

/**
 * Una sección con notas conocidas, para comparar boletas, consolidados y cuadro de honor con cuentas hechas a mano.
 * Un guion es una nota vacía (NULL en la base).
 *
 *            Lectura        Ciencias      Ajedrez (no promedia)  Seminario (va aparte)
 *   Ana      80 70 90 100   55 61 - -     20 20 20 20            75 - - -
 *   Beto     60 59 60 59    -  -  - -     100 100 100 100        -  - - -
 *   Carla    100 en todo, pero está retirada
 */
trait SeccionConNotas
{
    private $docente;
    private $fichas = [];
    private $clases = [];

    private function crearSeccionConNotas($unidades = 4)
    {
        list($docente, $lectura, , $ana) = $this->docenteConClase('Ana', $unidades);
        $this->docente = User::find($docente);
        $this->fichas = [
            'Ana' => $ana,
            'Beto' => $this->fichaDe($this->alumnoEn($ana, 'Beto')),
            'Carla' => $this->fichaDe($this->alumnoEn($ana, 'Carla')),
        ];
        DB::table('ficha_inscripciones')->where('id', $this->fichas['Carla'])->update(['estado' => 2]);
        $this->clases = ['Lectura' => $lectura];
        foreach (['Ciencias' => 1, 'Ajedrez' => 0, 'Seminario' => 0] as $nombre => $promedia) {
            $this->clases[$nombre] = $this->curso($ana, $nombre, ['user_id' => $docente]);
            DB::table('cursos')->where('id', $this->cursoDe($this->clases[$nombre]))->update(['afecta_promedio' => $promedia]);
        }

        $cien = [100, 100, 100, 100];
        $vacias = [null, null, null, null];
        $this->ponerFila('Ana', [[80, 70, 90, 100], [55, 61, null, null], [20, 20, 20, 20], [75, null, null, null]]);
        $this->ponerFila('Beto', [[60, 59, 60, 59], $vacias, $cien, $vacias]);
        $this->ponerFila('Carla', [$cien, $cien, $cien, $cien]);
    }

    /** Las notas van en el orden de $this->clases. */
    private function ponerFila($alumno, array $notasPorClase)
    {
        foreach (array_values($this->clases) as $i => $clase) {
            $this->ponerNotas($this->fichas[$alumno], $clase, $notasPorClase[$i]);
        }
    }

    private function filaDe($alumno, $clase)
    {
        return DB::table('notas')
            ->where(['ficha_inscripcion_id' => $this->fichas[$alumno], 'docente_curso_id' => $this->clases[$clase]])
            ->first();
    }

    /** Lo que hace hoy la pantalla con las vacías (B-13): las convierte en 0 en la base. */
    private function convertirVaciasEnCero()
    {
        foreach (['nota1', 'nota2', 'nota3', 'nota4'] as $columna) {
            DB::table('notas')->whereIn('ficha_inscripcion_id', $this->fichas)->whereNull($columna)->update([$columna => 0]);
        }
    }

    /** El bloqueo (FOR UPDATE) de la clase va antes de leer las notas de la clase y antes de escribir. */
    private function comprobarQueBloqueaPrimero(array $consultas)
    {
        $sql = array_column($consultas, 'query');
        $bloqueo = $this->primeraQueTiene($sql, '/docente_cursos.*for update/i');
        $this->assertNotNull($bloqueo, 'No bloqueó la clase');
        $lectura = $this->primeraQueTiene($sql, '/^select \* from .notas. where .notas.\..docente_curso_id./i');
        $this->assertNotNull($lectura, 'No leyó las notas');
        $this->assertLessThan($lectura, $bloqueo, 'Leyó las notas antes de bloquear');
        $this->assertLessThan($this->primeraQueTiene($sql, '/^update .notas./i'), $lectura);
    }

    private function primeraQueTiene(array $sql, $patron)
    {
        $encontradas = preg_grep($patron, $sql);

        return $encontradas ? key($encontradas) : null;
    }

    private function seccionCodificada()
    {
        return Hashids::encode($this->seccionDe($this->fichas['Ana']));
    }

    private function cicloCodificado()
    {
        return Hashids::encode(DB::table('ciclo_grados')->where('id', $this->seccionDe($this->fichas['Ana']))->value('ciclo_id'));
    }
}
