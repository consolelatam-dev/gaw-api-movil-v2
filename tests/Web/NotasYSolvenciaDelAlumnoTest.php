<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/**
 * Pruebas de caracterización (W-15): cómo ve HOY el alumno sus notas y su solvencia en la web. Las marcadas "Defecto" cambian
 * en esta rebanada.
 */
class NotasYSolvenciaDelAlumnoTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    /** Defecto B-07: solo cuenta haber pagado la colegiatura del mes en curso. */
    public function testDefectoSoloVeSusNotasQuienPagoElMes()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->assertFalse($this->panel($ana)['solvente'], 'al día, pero sin colegiatura este mes');

        $this->cobro($ficha, 'Marzo', $this->dia('-90 days'), [], 3);
        $this->cobro($ficha, 'Este mes', $this->dia('today'), ['estado' => 1]);
        $this->assertTrue($this->panel($ana)['solvente'], 'debe un mes viejo, pero pagó este');
    }

    /** Defecto: el bloqueo lo aplica el navegador. */
    public function testDefectoBloqueadasViajanIgual()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->conNotas($ficha, 'Lectura', [88, null, null, null]);

        $panel = $this->panel($ana);

        $this->assertFalse($panel['solvente']);
        $this->assertEquals([88, 0, 0, 0], $this->unidades($panel['notas'][0]));
    }

    /** Defecto: no dice si un cobro ya venció. */
    public function testDefectoLosCobrosSoloTraenPagadoONo()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->cobro($ficha, 'Febrero', $this->dia('+30 days'), [], 2);
        $this->cobro($ficha, 'Enero', $this->dia('-1 day'), ['estado' => 1], 1);

        $this->assertEquals([
            ['estado' => 1, 'descripcion' => 'Enero', 'mes_pago' => 1, 'tipo_cargo' => 1],
            ['estado' => 0, 'descripcion' => 'Febrero', 'mes_pago' => 2, 'tipo_cargo' => 1],
        ], $this->panel($ana)['cargos']);
    }

    public function testSeEligeElCicloYElSemestre()
    {
        list(, $ana, $ficha) = $this->familia();
        $vieja = $this->inscribir($ana, $this->anio() - 3);
        $this->conNotas($ficha, 'Lectura', [80, 80, 80, 80]);
        $this->conNotas($ficha, 'Segundo semestre', [70, 70, 70, 70], ['periodo' => 2]);
        $this->conNotas($ficha, 'Desactivado', [60, 60, 60, 60], ['estado' => 0]);
        $this->conNotas($vieja, 'Historia', [90, 90, 90, 90]);

        $this->assertEquals(['Lectura'], array_column($this->panel($ana)['notas'], 'curso'));
        $this->assertEquals(['Segundo semestre'], array_column($this->panel($ana, '?semestre=2')['notas'], 'curso'));
        $ciclo = DB::table('ciclos')->where('ciclo', $this->anio() - 3)->value('id');
        $this->assertEquals(['Historia'], array_column($this->panel($ana, "?ciclo=$ciclo")['notas'], 'curso'));
    }

    /** Defecto B-10: sin inscripción este año, el panel llega vacío. */
    public function testDefectoElInscritoSoloEnElAnioSiguienteNoVeNada()
    {
        $this->familia();
        list(, $luis) = $this->familia('Luis', $this->anio() + 1);

        $this->assertEmpty($this->panel($luis));
    }

    private function unidades(array $nota)
    {
        return [$nota['nota1'], $nota['nota2'], $nota['nota3'], $nota['nota4']];
    }

    private function panel($alumno, $filtros = '')
    {
        $this->withSession(['PARAMETROS' => ['DECIMALES_REPORTE_NOTAS' => 'FALSE']]);
        $this->actingAs(User::find($alumno))->get('ws/web/dashboard' . $filtros);
        $this->assertTrue($this->cuerpo()['result'], $this->cuerpo()['message']);

        return $this->cuerpo()['records'];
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
