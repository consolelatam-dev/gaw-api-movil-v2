<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Un curso va en el semestre 1 o en el 2: con otro valor no sale en ninguna pestaña ni en la boleta. */
class SemestreDeCursoTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    public function testCambiaAlPrimeroYAlSegundo()
    {
        $clase = $this->clase();

        foreach ([2, 1] as $semestre) {
            $this->assertTrue($this->cambiar($clase, $semestre)['result']);
            $this->assertEquals($semestre, $this->periodo($clase));
        }
    }

    public function testNoCambiaAUnSemestreQueNoExiste()
    {
        $clase = $this->clase();

        foreach ([0, '', '1.5', 3, -1, 'dos', '2x', null, [2]] as $semestre) {
            $this->comprobarRechazo($this->cambiar($clase, $semestre));
            $this->assertEquals(1, $this->periodo($clase));
        }
    }

    public function testAsignaEnElSemestreElegidoYSinElegirEnElPrimero()
    {
        $seccion = $this->seccion($this->anio(), 4);
        list($fisica, $quimica, $musica) = [$this->materia('Física'), $this->materia('Química'), $this->materia('Música')];

        // Un grado que no es semestral no manda el semestre
        $respuesta = $this->asignarCursos($seccion, [[$fisica, 1], [$quimica, '2'], [$musica]]);

        $this->assertTrue($respuesta['result']);
        $this->assertEquals([$fisica => 1, $quimica => 2, $musica => 1], $this->asignados($seccion));
    }

    public function testConUnSemestreQueNoExisteNoAsignaNinguno()
    {
        $seccion = $this->seccion($this->anio(), 4);
        list($fisica, $quimica) = [$this->materia('Física'), $this->materia('Química')];

        foreach ([0, '', '1.5', 3, 'dos', [2]] as $semestre) {
            $this->comprobarRechazo($this->asignarCursos($seccion, [[$fisica, 1], [$quimica, $semestre]]));
            $this->assertEquals([], $this->asignados($seccion));
        }
    }

    private function comprobarRechazo(array $respuesta)
    {
        $this->assertFalse($respuesta['result']);
        $this->assertEquals('El semestre debe ser 1 o 2.', $respuesta['message']);
    }

    private function clase()
    {
        list(, , $ficha) = $this->familia();

        return $this->curso($ficha, 'Lectura');
    }

    private function materia($nombre)
    {
        return DB::table('cursos')->insertGetId(['nombre' => $nombre, 'afecta_promedio' => 1]);
    }

    private function periodo($clase)
    {
        return DB::table('docente_cursos')->where('id', $clase)->value('periodo');
    }

    private function asignados($seccion)
    {
        return DB::table('docente_cursos')->where('ciclo_grado_id', $seccion)->pluck('periodo', 'curso_id')->all();
    }

    private function cambiar($clase, $semestre)
    {
        $this->comoRol(1)->put('crud/docentecursos/' . Hashids::encode($clase), ['semestre' => $semestre]);

        return $this->cuerpo();
    }

    /** @param array $cursos cada uno [id del curso, semestre], o solo [id del curso] */
    private function asignarCursos($seccion, array $cursos)
    {
        $lista = array_map(function ($curso) {
            $fila = ['id' => Hashids::encode($curso[0])];

            return count($curso) > 1 ? $fila + ['semestre' => $curso[1]] : $fila;
        }, $cursos);
        $this->comoRol(1)->post('crud/docentecursos', ['idgrado' => Hashids::encode($seccion), 'cursos' => json_encode($lista)]);

        return $this->cuerpo();
    }
}
