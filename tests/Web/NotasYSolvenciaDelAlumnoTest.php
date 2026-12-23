<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/**
 * W-15: el alumno ve sus notas y su solvencia en la web. Cuándo se bloquean y en qué ciclo abre son reglas de la app y se prueban
 * en NotasTest; aquí se comprueba que la web las usa, y lo que es solo de la web.
 */
class NotasYSolvenciaDelAlumnoTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    /** Reglas 9 y 10, y decisión A: una vacía no es 0, y el promedio no la cuenta. */
    public function testUnaVaciaNoEsCeroNiBajaElPromedio()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->conNotas($ficha, 'Lectura', [80, 70, 90, null]);
        $this->conNotas($ficha, 'Ciencias', [0, null, null, null]);
        $this->conNotas($ficha, 'Arte', [null, null, null, null]);
        $this->conNotas($ficha, 'Desactivado', [60, 60, 60, 60], ['estado' => 0]);

        $respuesta = $this->ver($ana);

        $this->assertSame([
            ['nombre' => 'Arte', 'notas' => [null, null, null, null], 'promedio' => null, 'con_nota' => 0, 'especial' => false],
            ['nombre' => 'Ciencias', 'notas' => [0, null, null, null], 'promedio' => 0, 'con_nota' => 1, 'especial' => false],
            ['nombre' => 'Lectura', 'notas' => [80, 70, 90, null], 'promedio' => 80, 'con_nota' => 3, 'especial' => false],
        ], $respuesta['cursos']);
        $this->assertSame([4, 'Tercero A', $this->anio()], [$respuesta['unidades'], $respuesta['grado'], $respuesta['ciclo']]);
    }

    /** Regla 10: con todas las unidades del grado puestas. */
    public function testUnGradoDeTresUnidadesNoMuestraLaCuarta()
    {
        list(, $ana, $ficha) = $this->familia('Ana', null, 3);
        $this->conNotas($ficha, 'Lectura', [80, 90, 100, 10]);

        $curso = $this->ver($ana)['cursos'][0];

        $this->assertSame([[80, 90, 100], 90, 3], [$curso['notas'], $curso['promedio'], $curso['con_nota']]);
    }

    /** W-08b: como en la boleta. La marca es "Suma al promedio" apagado y el nombre del curso. */
    public function testUnCursoEspecialTraeSusCuatroFasesSinPromedio()
    {
        list(, $ana, $ficha) = $this->familia('Ana', null, 3);
        $clase = $this->curso($ficha, 'Seminario');
        DB::table('cursos')->where('id', $this->cursoDe($clase))->update(['afecta_promedio' => 0]);
        $this->ponerNotas($ficha, $clase, [15, 15, 15, 55]);

        $this->assertSame(
            ['nombre' => 'Seminario', 'notas' => [15, 15, 15, 55], 'promedio' => null, 'con_nota' => 4, 'especial' => true],
            $this->ver($ana)['cursos'][0]
        );
    }

    /** Regla 11 */
    public function testElPromedioLlevaDecimalesSoloSiElColegioLosActivo()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->conNotas($ficha, 'Lectura', [80, 85, 85, null]);

        $this->assertSame(83, $this->ver($ana)['cursos'][0]['promedio']);
        $this->assertSame(83.33, $this->ver($ana, '', 'TRUE')['cursos'][0]['promedio']);
    }

    /** Reglas 2, 3 y 5: ya no importa el mes en curso, y bloqueadas no salen del servidor. */
    public function testUnCobroVencidoBloqueaYLasNotasNoViajan()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->conNotas($ficha, 'Lectura', [88, null, null, null]);
        $this->cobro($ficha, 'Este mes', $this->dia('today'));
        $this->assertFalse($this->ver($ana)['bloqueadas'], 'vence hoy');

        $this->cobro($ficha, 'Pagado', $this->dia('-1 day'), ['estado' => 1]);
        $this->cobro($ficha, 'Carné', $this->dia('-1 day'), [], null, 0);
        $respuesta = $this->ver($ana);

        $this->assertTrue($respuesta['bloqueadas']);
        $this->assertSame([], $respuesta['cursos']);
        $this->assertNotContains('88', $this->response->getContent());
    }

    /** Regla 4 */
    public function testUnAbonoVencidoNoBloquea()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->cobro($ficha, 'Uniforme', $this->dia('-1 day'), ['estado' => 4], null, 2);

        $respuesta = $this->ver($ana);

        $this->assertFalse($respuesta['bloqueadas']);
        $this->assertEquals(['Uniforme'], array_column($respuesta['solvencia']['vencidos'], 'nombre'));
    }

    /** Reglas 13 a 15 y decisión C: todos los del ciclo, con su fecha y sin montos. */
    public function testLaSolvenciaVaEnTresGruposYSinMontos()
    {
        list(, $ana, $ficha) = $this->familia();
        $siguiente = $this->inscribir($ana, $this->anio() + 1);
        $this->cobro($ficha, 'Seguro', null);
        $this->cobro($ficha, 'Marzo', '2099-03-05');
        $this->cobro($ficha, 'Febrero', '2099-02-05');
        $this->cobro($ficha, 'Enero', '2020-01-05');
        $this->cobro($ficha, 'Inscripción', '2019-12-05', ['estado' => 1]);
        $this->cobro($ficha, 'Sin monto', '2020-01-05', ['monto' => 0]);
        $this->cobro($siguiente, 'Del otro ciclo', '2020-01-05');

        $respuesta = $this->ver($ana);

        $this->assertSame([
            'vencidos' => [['nombre' => 'Colegiatura de enero', 'vence' => '05/01/2020']],
            'por_vencer' => [
                ['nombre' => 'Colegiatura de febrero', 'vence' => '05/02/2099'],
                ['nombre' => 'Colegiatura de marzo', 'vence' => '05/03/2099'],
                ['nombre' => 'Seguro', 'vence' => null],
            ],
            'pagados' => [['nombre' => 'Inscripción', 'vence' => '05/12/2019']],
        ], $respuesta['solvencia']);
        $this->assertNotContains('650', $this->response->getContent());
    }

    /** Decisión B: cualquier ciclo suyo, y cada uno con su propia deuda. */
    public function testSePuedeVerUnCicloViejoBloqueadoSoloPorSuDeuda()
    {
        list(, $ana, $ficha) = $this->familia();
        $vieja = $this->inscribir($ana, $this->anio() - 3);
        $this->conNotas($ficha, 'Lectura', [80, 80, 80, 80]);
        $this->conNotas($vieja, 'Historia', [90, 90, 90, 90]);

        $respuesta = $this->ver($ana);
        $this->assertEquals([$this->anio(), $this->anio() - 3], array_column($respuesta['ciclos'], 'ciclo'));
        $delViejo = '?ciclo=' . $respuesta['ciclos'][1]['id'];
        $this->assertEquals(['Historia'], array_column($this->ver($ana, $delViejo)['cursos'], 'nombre'));

        $this->cobro($vieja, 'Octubre', $this->dia('-900 days'));
        $this->assertTrue($this->ver($ana, $delViejo)['bloqueadas']);
        $this->assertFalse($this->ver($ana)['bloqueadas']);
    }

    /** Revisión 1, regla 3: con dos inscripciones en el ciclo, al elegirlo se ve la misma que al abrir: la que tiene notas. */
    public function testConDosInscripcionesEnElCicloSiempreSeVeLaQueTieneNotas()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->conNotas($ficha, 'Lectura', [80, 80, 80, 80]);
        $this->inscribir($ana, $this->anio());

        $alAbrir = $this->ver($ana);

        $this->assertEquals(['Lectura'], array_column($alAbrir['cursos'], 'nombre'));
        $this->assertSame($alAbrir, $this->ver($ana, '?ciclo=' . $alAbrir['ciclo_id']));
    }

    /** Regla 1: ni eligiendo un ciclo donde no está inscrito, ni entrando con otro rol. */
    public function testNoSeVeNadaAjeno()
    {
        list(, $ana) = $this->familia();
        list(, , $deLuis) = $this->familia('Luis', $this->anio() - 1);
        $ajeno = DB::table('ciclo_grados')->where('id', $this->seccionDe($deLuis))->value('ciclo_id');

        $this->pedirNotas($ana, "?ciclo=$ajeno");
        $this->comprobarError(422, 'datos_invalidos');
        foreach ([1, 2, 3, 6] as $rol) {
            $this->pedirNotas($this->crearPersona('Persona', $rol), "?alumno=$ana");
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    /** Reglas 7 y 8, y el graduado, que abre en su último ciclo. */
    public function testEnQueCicloAbre()
    {
        list(, $luis) = $this->familia('Luis', $this->anio() + 1);
        list(, $eva) = $this->familia('Eva', $this->anio() - 4);

        $this->assertEquals([$this->anio() + 1, []], [$this->ver($luis)['ciclo'], $this->ver($luis)['cursos']]);
        $this->assertEquals($this->anio() - 4, $this->ver($eva)['ciclo']);
    }

    /** Regla 18 */
    public function testSinInscripcionNoHayCiclos()
    {
        $this->assertSame(['ciclos' => []], $this->ver($this->crearPersona('Nuevo', 5)));
    }

    /** Regla 12 */
    public function testElSegundoSemestreEsSoloDeLosGradosSemestrales()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->conNotas($ficha, 'Lectura', [80, 80, 80, 80]);
        $this->conNotas($ficha, 'Física', [70, 70, 70, 70], ['periodo' => 2]);

        $this->assertEquals(['Lectura'], array_column($this->ver($ana, '?semestre=2')['cursos'], 'nombre'));

        $grado = DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->value('grado_id');
        DB::table('grados')->where('id', $grado)->update(['es_semestral' => 1]);
        $segundo = $this->ver($ana, '?semestre=2');
        $this->assertEquals([true, 2, ['Física']], [$segundo['semestral'], $segundo['semestre'], array_column($segundo['cursos'], 'nombre')]);
        $this->assertEquals(['Lectura'], array_column($this->ver($ana)['cursos'], 'nombre'));
    }

    /** Regla 19: si el panel viejo las mandara, el bloqueo se podría saltar. */
    public function testElPanelViejoYaNoMandaNotasNiCobros()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->conNotas($ficha, 'Lectura', [88, 88, 88, 88]);
        $this->cobro($ficha, 'Enero', $this->dia('-1 day'));

        $this->withSession(['PARAMETROS' => ['DECIMALES_REPORTE_NOTAS' => 'FALSE']]);
        $this->actingAs(User::find($ana))->get('ws/web/dashboard');

        $this->assertSame([], $this->cuerpo()['records']);
    }

    private function ver($alumno, $filtros = '', $decimales = 'FALSE')
    {
        $this->pedirNotas($alumno, $filtros, $decimales);
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function pedirNotas($quien, $filtros = '', $decimales = 'FALSE')
    {
        $this->withSession(['PARAMETROS' => ['DECIMALES_REPORTE_NOTAS' => $decimales]]);
        $this->actingAs(User::find($quien))->get('ws/web/notas-alumno' . $filtros);
    }

    private function conNotas($ficha, $curso, array $notas, array $cambios = [])
    {
        $this->ponerNotas($ficha, $this->curso($ficha, $curso, $cambios), $notas);
    }

    /** @param int $tipo 1 es colegiatura */
    private function cobro($ficha, $nombre, $vence, array $cambios = [], $mes = null, $tipo = 1)
    {
        $cargo = DB::table('cargos')->insertGetId([
            'descripcion' => $nombre, 'monto' => 650, 'mes_pago' => $mes ?: (int) date('n'), 'tipo_cargo' => $tipo,
        ]);
        $this->cobrar($ficha, $vence, $cambios + ['cargo_id' => $cargo]);
    }
}
