<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/**
 * "Esta clase es mía" (W-05): el docente toca notas solo en sus clases, y administración en todas.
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

    public function testDarLaMismaMateriaNoAlcanzaParaCargarNiFinalizar()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);
        $otro = $this->docenteDeLaMismaMateria($clase, $ficha);

        $this->assertFalse($this->cargar($otro, $clase, $nota, 80));
        $this->assertResponseStatus(403);
        $this->assertFalse($this->finalizar($otro, $clase, $nota));
        $this->assertResponseStatus(403);
        $this->comprobarIntacta($nota);
    }

    public function testSiCambiaElDocenteEntraElNuevoYNoElAnterior()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);
        $nuevo = $this->usuario(3);
        DB::table('docente_cursos')->where('id', $clase)->update(['user_id' => $nuevo->id]);

        $this->assertFalse($this->cargar(User::find($mario), $clase, $nota, 80));
        $this->comprobarIntacta($nota);
        $this->comprobarQuePuedeTodo($nuevo, $clase, $ficha);
    }

    public function testConUnaNotaDeOtraClaseNoSeGuardaNinguna()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $ajena = $this->notaDe($ficha, $clase);
        $otro = $this->usuario(3);
        $suya = $this->curso($ficha, 'Ciencias', ['user_id' => $otro->id]);
        $propia = $this->notaDe($ficha, $suya);

        foreach ([$otro, $this->usuario(1)] as $usuario) {
            $this->assertFalse($this->cargar($usuario, $suya, [$propia, $ajena], 15));
            $this->assertResponseStatus(403);
            $this->assertFalse($this->finalizar($usuario, $suya, [$propia, $ajena]));
            $this->assertResponseStatus(403);
        }
        $this->comprobarIntacta($propia);
        $this->comprobarIntacta($ajena);
    }

    public function testConUnaRecuperacionAjenaNoSeGuardaNinguna()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $ajena = $this->notaDe($ficha, $clase);
        $otro = $this->usuario(3);
        $suya = $this->curso($ficha, 'Ciencias', ['user_id' => $otro->id]);
        $propia = $this->notaDe($ficha, $suya);

        $this->permitirPerderUnCurso();
        // Con las dos perdidas tendría dos cursos: la ajena queda sin reprobar
        $this->reprobar($propia);

        $this->assertFalse($this->recuperar($otro, $suya, [$propia, $ajena], 95));
        $this->assertResponseStatus(403);
        foreach ([$propia, $ajena] as $nota) {
            $this->assertNull($this->fila($nota)->nota_recuperacion);
        }
        $this->assertTrue($this->recuperar($otro, $suya, $propia, 95));
    }

    public function testOtroDocenteNoCierraLaRecuperacion()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $nota = $this->notaDe($ficha, $clase);
        $this->reprobar($nota);

        $this->assertFalse($this->cerrar($this->docenteDeLaMismaMateria($clase, $ficha), $clase));

        $this->assertResponseStatus(403);
        $this->assertEmpty($this->fila($nota)->finalizar_ingreso_recuperaciones);
    }

    public function testNoSeGuardaUnaNotaSinIdOInventada()
    {
        list($mario, $clase) = $this->docenteConClase();

        foreach (['[{"nota":50}]', '[{"idnota":"inventada","nota":50}]', '["x"]'] as $notas) {
            $this->assertFalse($this->mandar(User::find($mario), 'asignar-notas-recuperaciones', [
                'docente_curso_id' => Hashids::encode($clase), 'notas' => $notas,
            ]));
            $this->assertResponseStatus(403);
            $this->assertFalse($this->mandar(User::find($mario), 'asignarnotas', [
                'docente_curso_id' => Hashids::encode($clase), 'nota' => 1, 'notas' => $notas,
            ]));
            $this->assertResponseStatus(403);
        }
    }

    public function testUnaClaseQueNoExiste()
    {
        $this->actingAs($this->usuario(3))->get('ws/web/consultarnotasxcurso/inventada');
        $this->assertResponseStatus(403);
        $this->actingAs($this->usuario(1))->get('ws/web/consultarnotasxcurso/inventada');
        $this->assertResponseStatus(404);
    }

    public function testSoloElDocenteDeLaClaseVeQuienPerdio()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        $this->reprobar($this->notaDe($ficha, $clase));
        $ruta = 'ws/web/students-reproach-course/' . Hashids::encode($clase);

        $this->actingAs($this->docenteDeLaMismaMateria($clase, $ficha))->get($ruta);
        $this->assertResponseStatus(403);

        foreach ([User::find($mario), $this->usuario(1)] as $usuario) {
            $this->actingAs($usuario)->get($ruta);
            $registro = $this->cuerpo()['records'];
            $this->assertCount(1, array_merge($registro['recuperacion'], $registro['perdieron']));
        }
    }

    public function testVeTodosLosCursosPerdidosSoloQuienLeDaClase()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        $ajeno = $this->usuario(3);
        $this->reprobar($this->notaDe($ficha, $clase));
        $this->reprobar($this->notaDe($ficha, $this->curso($ficha, 'Ciencias')));
        $ruta = 'ws/web/courses-reproach-student/' . Hashids::encode($ficha);

        $this->actingAs($ajeno)->get($ruta);
        $this->assertResponseStatus(403);

        foreach ([User::find($mario), $this->usuario(1)] as $usuario) {
            $this->actingAs($usuario)->get($ruta);
            $this->assertEquals([['curso' => 'Lectura'], ['curso' => 'Ciencias']], $this->cuerpo()['records']);
        }
    }

    public function testLasDosRutasSinUsoYaNoExisten()
    {
        foreach (['finalizarrecuperacion', 'formatoexcelnotas'] as $ruta) {
            $this->comoRol(3)->get("ws/web/$ruta/1");
            $this->assertResponseStatus(404);
        }
    }

    private function comprobarIntacta($nota)
    {
        $fila = $this->fila($nota);
        $this->assertNull($fila->nota1);
        $this->assertNull($fila->nota_recuperacion);
        $this->assertEmpty($fila->finalizar_ingreso_bimestres);
        $this->assertEmpty($fila->finalizar_ingreso_recuperaciones);
    }

    private function comprobarQuePuedeTodo(User $usuario, $clase, $ficha)
    {
        $this->permitirPerderUnCurso();
        $nota = $this->notaDe($ficha, $clase);
        // W-08: solo se finaliza una clase completa
        $this->ponerNotas($ficha, $clase, [null, 40, 40, 40]);

        $this->assertTrue($this->cargar($usuario, $clase, $nota, 40));
        $this->assertTrue($this->finalizar($usuario, $clase, $nota));
        $this->assertTrue($this->recuperar($usuario, $clase, $nota, 70));
        $this->assertTrue($this->cerrar($usuario, $clase));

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

    /** W-10: sin derecho a recuperación no se guarda. */
    private function permitirPerderUnCurso()
    {
        DB::table('grados')->update(['min_cursos_perder' => 1]);
    }

    private function reprobar($nota)
    {
        DB::table('notas')->where('id', $nota)->update(['resultado' => 0, 'finalizar_ingreso_bimestres' => 1]);
    }

    private function cargar(User $usuario, $clase, $nota, $valor)
    {
        return $this->mandar($usuario, 'asignarnotas', [
            'docente_curso_id' => Hashids::encode($clase), 'nota' => 1,
            'notas' => $this->enJson($nota, $valor),
        ]);
    }

    private function finalizar(User $usuario, $clase, $nota)
    {
        return $this->mandar($usuario, 'finalizaringresonotasbimestres', [
            'docente_curso_id' => Hashids::encode($clase),
            'notas' => $this->enJson($nota),
        ]);
    }

    private function cerrar(User $usuario, $clase)
    {
        $abiertas = DB::table('notas')->where(['docente_curso_id' => $clase, 'resultado' => 0, 'finalizar_ingreso_bimestres' => 1])->pluck('id')->all();

        return $this->mandar($usuario, 'cerrar-recuperaciones', [
            'docente_curso_id' => Hashids::encode($clase), 'notas' => $this->enJson($abiertas),
        ]);
    }

    private function recuperar(User $usuario, $clase, $nota, $valor)
    {
        return $this->mandar($usuario, 'asignar-notas-recuperaciones', [
            'docente_curso_id' => Hashids::encode($clase),
            'notas' => $this->enJson($nota, $valor),
        ]);
    }

    /** @param int|int[] $notas */
    private function enJson($notas, $valor = null)
    {
        return json_encode(array_map(function ($nota) use ($valor) {
            return ['idnota' => Hashids::encode($nota), 'nota' => $valor];
        }, (array) $notas));
    }

    private function mandar(User $usuario, $ruta, array $datos)
    {
        $this->actingAs($usuario)->post("ws/web/$ruta", $datos);

        return $this->cuerpo()['result'];
    }
}
