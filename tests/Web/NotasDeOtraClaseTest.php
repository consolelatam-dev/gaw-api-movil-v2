<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/**
 * Pruebas de caracterización: qué puede hacer HOY un docente con las notas de una clase, propia o ajena.
 * Las que dicen "Defecto" fijan algo que está mal: cambian en la W-05.
 */
class NotasDeOtraClaseTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    public function testElDocenteCargaFinalizaYRecuperaEnSuClase()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();

        $this->comprobarQuePuedeTodo(User::find($mario), $clase, $ficha);
    }

    public function testAdministracionCargaFinalizaYRecuperaEnCualquierClase()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();

        $this->comprobarQuePuedeTodo($this->usuario(1), $clase, $ficha);
    }

    public function testElDocenteCargaEnSuClaseDeSegundoSemestre()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        DB::table('docente_cursos')->where('id', $clase)->update(['periodo' => 2]);

        $this->assertTrue($this->cargar(User::find($mario), $clase, $this->notaDe($ficha, $clase), 80));
    }

    public function testOtroDocenteDeOtraMateriaNoCargaNiFinaliza()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);
        $otro = $this->usuario(3);

        $this->assertFalse($this->cargar($otro, $clase, $nota, 80));
        $this->assertFalse($this->finalizar($otro, $clase, $nota));
        $this->assertNull($this->fila($nota)->nota1);
    }

    public function testDefectoS09QuienDaLaMismaMateriaCargaYFinalizaEnOtraClase()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);
        $otro = $this->docenteDeLaMismaMateria($clase, $ficha);

        $this->assertTrue($this->cargar($otro, $clase, $nota, 80));
        $this->assertTrue($this->finalizar($otro, $clase, $nota));
        $this->assertEquals(80, $this->fila($nota)->nota1);
        $this->assertEquals(1, $this->fila($nota)->finalizar_ingreso_bimestres);
    }

    public function testDefectoS09ConSuClaseSeCargaYFinalizaUnaNotaDeOtra()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);
        $otro = $this->usuario(3);
        $suya = $this->curso($ficha, 'Ciencias', ['user_id' => $otro->id]);

        $this->assertTrue($this->cargar($otro, $suya, $nota, 15));
        $this->assertTrue($this->finalizar($otro, $suya, $nota));
        $this->assertEquals(15, $this->fila($nota)->nota1);
        $this->assertEquals(1, $this->fila($nota)->finalizar_ingreso_bimestres);
    }

    public function testDefectoS19CualquierDocentePoneYCierraUnaRecuperacionAjena()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);

        $this->assertTrue($this->recuperar($this->usuario(3), $nota, 95));
        $this->assertEquals(95, $this->fila($nota)->nota_recuperacion);
        $this->assertEquals(1, $this->fila($nota)->finalizar_ingreso_recuperaciones);
    }

    public function testDefectoS19CualquierDocenteCierraUnaRecuperacionAjenaPorSuNumero()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);

        $this->actingAs($this->usuario(3))->get("ws/web/finalizarrecuperacion/$nota");

        $this->assertTrue($this->cuerpo()['result']);
        $this->assertEquals(1, $this->fila($nota)->finalizar_ingreso_recuperaciones);
    }

    public function testDefectoS19CualquierDocenteVeQuienPerdioEnOtraClase()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $this->reprobar($this->notaDe($ficha, $clase));

        $this->actingAs($this->usuario(3))->get('ws/web/students-reproach-course/' . Hashids::encode($clase));

        $registro = $this->cuerpo()['records'];
        $this->assertCount(1, array_merge($registro['recuperacion'], $registro['perdieron']));
        $this->assertFalse($registro['manage']);
    }

    public function testDefectoS19CualquierDocenteVeLosCursosPerdidosDeUnAlumnoAjeno()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $this->reprobar($this->notaDe($ficha, $clase));

        $this->actingAs($this->usuario(3))->get('ws/web/courses-reproach-student/' . Hashids::encode($ficha));

        $this->assertEquals([['curso' => 'Lectura']], $this->cuerpo()['records']);
    }

    private function comprobarQuePuedeTodo(User $usuario, $clase, $ficha)
    {
        $nota = $this->notaDe($ficha, $clase);

        $this->assertTrue($this->cargar($usuario, $clase, $nota, 40));
        $this->assertTrue($this->finalizar($usuario, $clase, $nota));
        $this->assertTrue($this->recuperar($usuario, $nota, 70));

        $fila = $this->fila($nota);
        $this->assertEquals([40, 1, 70, 1], [
            $fila->nota1, $fila->finalizar_ingreso_bimestres, $fila->nota_recuperacion, $fila->finalizar_ingreso_recuperaciones,
        ]);
    }

    /** Da la misma materia que la clase, en una sección de otro año. */
    private function docenteDeLaMismaMateria($clase, $ficha)
    {
        $otro = $this->usuario(3);
        DB::table('docente_cursos')->insert([
            'ciclo_grado_id' => $this->seccion($this->anio() - 1, 4), 'curso_id' => $this->cursoDe($clase),
            'user_id' => $otro->id, 'estado' => 1, 'periodo' => 1,
        ]);

        return $otro;
    }

    private function notaDe($ficha, $clase)
    {
        return DB::table('notas')->where(['ficha_inscripcion_id' => $ficha, 'docente_curso_id' => $clase])->value('id');
    }

    private function fila($nota)
    {
        return DB::table('notas')->where('id', $nota)->first();
    }

    private function reprobar($nota)
    {
        DB::table('notas')->where('id', $nota)->update(['resultado' => 0, 'finalizar_ingreso_bimestres' => 1]);
    }

    private function cargar(User $usuario, $clase, $nota, $valor)
    {
        return $this->mandar($usuario, 'asignarnotas', [
            'docente_curso_id' => Hashids::encode($clase), 'nota' => 1,
            'notas' => json_encode([['idnota' => Hashids::encode($nota), 'nota' => $valor]]),
        ]);
    }

    private function finalizar(User $usuario, $clase, $nota)
    {
        return $this->mandar($usuario, 'finalizaringresonotasbimestres', [
            'docente_curso_id' => Hashids::encode($clase),
            'notas' => json_encode([['idnota' => Hashids::encode($nota)]]),
        ]);
    }

    private function recuperar(User $usuario, $nota, $valor)
    {
        return $this->mandar($usuario, 'asignar-notas-recuperaciones', [
            'notas' => json_encode([['idnota' => Hashids::encode($nota), 'nota' => $valor]]),
        ]);
    }

    private function mandar(User $usuario, $ruta, array $datos)
    {
        $this->actingAs($usuario)->post("ws/web/$ruta", $datos);

        return $this->cuerpo()['result'];
    }
}
