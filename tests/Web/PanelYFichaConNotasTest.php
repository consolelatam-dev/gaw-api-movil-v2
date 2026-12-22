<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';
require_once __DIR__ . '/SeccionConNotas.php';

/**
 * Pruebas de caracterización (W-07): qué notas muestran HOY el panel del alumno y del encargado, y la ficha de inscripción.
 * Junto con ReportesDeNotasTest, son todas las pantallas de la web que leen las notas de unidad.
 */
class PanelYFichaConNotasTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use SeccionConNotas;
    use UsuariosDePrueba;

    const LAS_DE_ANA = [
        'Lectura' => [80, 70, 90, 100], 'Ciencias' => [55, 61, 0, 0], 'Ajedrez' => [20, 20, 20, 20], 'Seminario' => [75, 0, 0, 0],
    ];

    /** Una nota vacía se muestra como 0. Corregirlo es de la W-15. */
    public function testElPanelDelAlumnoMuestraLasVaciasComoCero()
    {
        $this->crearSeccionConNotas();

        $panel = $this->panelDelAlumno('Ana');

        $this->assertEquals(self::LAS_DE_ANA, $this->notasPorCurso($panel['notas']));
        $this->assertEquals(4, $panel['cantidad_ingreso_notas']);
    }

    public function testElPanelDelEncargadoMuestraLoMismo()
    {
        $this->crearSeccionConNotas();

        $this->assertEquals(self::LAS_DE_ANA, $this->notasPorCurso($this->panelDelEncargado('Ana')['notas']));
    }

    public function testLaFichaDeInscripcionMuestraLasVaciasComoCero()
    {
        $this->crearSeccionConNotas();

        $ficha = $this->fichaDeInscripcion('Ana');

        $this->assertEquals(self::LAS_DE_ANA, $this->notasPorCurso($ficha['notas']));
        $this->assertEquals(4, $ficha['cantidad_ingreso_notas']);
    }

    /**
     * Lo mismo que en los reportes: cuando la web deje de guardar ceros, estas pantallas no tienen que notarlo.
     *
     * @dataProvider unidades
     */
    public function testUnaVaciaYUnCeroSeVenIgual($unidades)
    {
        $this->crearSeccionConNotas($unidades);
        $this->assertNull($this->filaDe('Beto', 'Ciencias')->nota1);
        $conVacias = $this->todasLasPantallas();

        $this->convertirVaciasEnCero();
        $this->assertSame(0, $this->filaDe('Beto', 'Ciencias')->nota1);

        $this->assertSame($conVacias, $this->todasLasPantallas());
    }

    public function unidades()
    {
        return ['grado de 4 unidades' => [4], 'grado de 3 unidades' => [3]];
    }

    private function todasLasPantallas()
    {
        $pantallas = [];
        foreach (['Ana', 'Beto'] as $alumno) {
            $pantallas[$alumno] = [
                'panel del alumno' => $this->panelDelAlumno($alumno),
                'panel del encargado' => $this->panelDelEncargado($alumno),
                'ficha' => $this->fichaDeInscripcion($alumno),
            ];
        }

        return $pantallas;
    }

    private function panelDelAlumno($alumno)
    {
        $this->actingAs(App\User::find($this->alumnoDe($alumno)));

        return $this->registros('ws/web/dashboard');
    }

    private function panelDelEncargado($alumno)
    {
        $this->comoRol(6);

        return $this->registros('ws/web/dashboard?idestudiante=' . $this->alumnoDe($alumno));
    }

    private function fichaDeInscripcion($alumno)
    {
        $this->comoRol(1);

        return $this->registros('ws/web/getinscripcionyhistorialrecibos/' . Hashids::encode($this->fichas[$alumno]))['nota'];
    }

    private function alumnoDe($alumno)
    {
        return DB::table('ficha_inscripciones')->where('id', $this->fichas[$alumno])->value('estudiante_id');
    }

    private function notasPorCurso(array $notas)
    {
        $porCurso = [];
        foreach ($notas as $nota) {
            $porCurso[$nota['curso']] = [$nota['nota1'], $nota['nota2'], $nota['nota3'], $nota['nota4']];
        }

        return $porCurso;
    }

    private function registros($ruta)
    {
        $this->withSession(['PARAMETROS' => ['DECIMALES_REPORTE_NOTAS' => 'FALSE']]);
        $this->get($ruta);
        $respuesta = $this->cuerpo();
        $this->assertTrue($respuesta['result'], $respuesta['message']);

        return $respuesta['records'];
    }
}
