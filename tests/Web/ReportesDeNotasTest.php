<?php

use App\Reportes\BoletaDeNotas;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../LeerExcel.php';
require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';
require_once __DIR__ . '/SeccionConNotas.php';

/**
 * Pruebas de caracterización (W-06): qué sale HOY en boletas, consolidados y cuadro de honor con las mismas notas.
 * Son la red de la etapa de notas: si una falla al cambiar cómo se guardan, se corrige el código y no la prueba.
 * Las que dicen "Defecto" fijan algo que está mal, para notar si cambia sin querer.
 */
class ReportesDeNotasTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as comprobarBase;
    }
    use LeerExcel;
    use SeccionConNotas;
    use UsuariosDePrueba;

    const PARAMETROS = [
        'ESTABLECIMIENTO' => 'Colegio Prueba', 'DIRECCION' => 'Zona 1', 'TELEFONO' => '5555', 'LOGO' => 'assets/css/pdf/logo.png',
        'NOMBRE' => 'Directora', 'CORREO' => 'prueba@local.test', 'PAGINA' => 'local.test',
        'PIE_PAGINA' => 'Sistema Prueba', 'DECIMALES_REPORTE_NOTAS' => 'FALSE', 'NOTAS_PROMEDIO' => 'TRUE',
        'NOTAS_RECUPERACION' => 'TRUE', 'NOTAS_OBSERVACIONES' => 'FALSE', 'NOTAS_FIRMA_SELLO' => 'FALSE',
        'CONFIGURACION_BOLETA_NOTA' => [
            'colorprimario' => '#111111', 'colorsecundario' => '#222222', 'colornotagano' => '#333333', 'colornotaperdio' => '#444444',
        ],
    ];
    const TODAS = ['nota1', 'nota2', 'nota3', 'nota4'];

    private $boletas = [];

    protected function setUp()
    {
        $this->comprobarBase();
        $this->actingAs($this->usuario(1));
        $this->withSession(['PARAMETROS' => self::PARAMETROS, 'datosestablecimiento' => ['piepagina' => 'Sistema Prueba']]);
        View::composer('layouts.reportes.notas.pdfboletas.boleta', function ($vista) {
            $this->boletas[] = $vista->getData()['estudiante'];
        });
    }

    public function testBoletaConNotasVacias()
    {
        $this->crearSeccionConNotas();

        list($ana) = $this->pedirBoletas();

        $this->assertEquals([
            ['curso' => 'Lectura', 'notas' => [80, 70, 90, 100], 'promedio' => 85, 'recuperacion' => 0],
            // La vacía cuenta como 0: (55 + 61 + 0 + 0) / 4
            ['curso' => 'Ciencias', 'notas' => [55, 61, 0, 0], 'promedio' => 29, 'recuperacion' => 0],
        ], $ana->cursos());
        $this->assertEquals([['curso' => 'Seminario', 'notas' => [75, 0, 0, 0]]], $ana->fases());
        $this->assertEquals([68, 66, 45, 50], $ana->promediosPorBimestre());
        // Solo las tres primeras unidades: (68 + 66 + 45) / 3
        $this->assertEquals(60, $ana->promedioConsiderado());
    }

    public function testLaBoletaRedondeaUnPromedioDe59YMedioA60()
    {
        $this->crearSeccionConNotas();

        list(, $beto) = $this->pedirBoletas();

        $this->assertEquals(60, $beto->cursos()[0]['promedio']);
        $this->assertEquals([30, 30, 30, 30], $beto->promediosPorBimestre());
        $this->assertEquals(30, $beto->promedioConsiderado());
    }

    public function testLosRetiradosNoTienenBoletaNiSalenEnElConsolidado()
    {
        $this->crearSeccionConNotas();

        $this->pedirBoletas();

        $this->assertEquals(['Pérez Ana', 'Pérez Beto'], array_column($this->boletas, 'nombre'));
        $this->assertEquals(['Pérez Ana', 'Pérez Beto'], array_column($this->consolidado(self::TODAS)['estudiantes'], 'nombre'));
    }

    public function testBoletaDeUnGradoDeTresUnidades()
    {
        $this->crearSeccionConNotas(3);

        list($ana) = $this->pedirBoletas();

        $this->assertEquals([80, 70, 90], $ana->cursos()[0]['notas']);
        $this->assertEquals(80, $ana->cursos()[0]['promedio']);
        $this->assertEquals([68, 66, 45], $ana->promediosPorBimestre());
        $this->assertEquals(60, $ana->promedioConsiderado());
    }

    public function testLaBoletaMuestraLaNotaDeRecuperacion()
    {
        $this->crearSeccionConNotas();
        DB::table('notas')->where('id', $this->filaDe('Ana', 'Ciencias')->id)->update(['nota_recuperacion' => 72]);

        list($ana) = $this->pedirBoletas();

        $this->assertEquals([0, 72], array_column($ana->cursos(), 'recuperacion'));
    }

    /** Todos los cursos cuentan igual, también los que no afectan el promedio. */
    public function testConsolidadoDeTodasLasUnidadesYDeUna()
    {
        $this->crearSeccionConNotas();

        $this->assertEquals([[85, 29, 20, 18.75], [59.5, 0, 100, 0]], $this->notasDelConsolidado(self::TODAS));
        $this->assertEquals([[80, 55, 20, 75], [60, 0, 100, 0]], $this->notasDelConsolidado(['nota1']));
        $this->assertEquals([[75, 58, 20, 37.5], [59.5, 0, 100, 0]], $this->notasDelConsolidado(['nota1', 'nota2']));
    }

    /** El mismo 59.5 es 60 en la boleta y 59 en el consolidado. */
    public function testElConsolidadoEnExcelBajaA59LoQueNoLlegaA60()
    {
        $this->crearSeccionConNotas();

        $this->get('reporte/reporteexcelconsolidadonotas?' . $this->filtros(['notas' => self::TODAS]));
        $alumnos = $this->seccionesDelExcel($this->filasDelExcel())[0]['estudiantes'];

        $this->assertEquals([85, 29, 20, 19, 38], array_slice($alumnos[0], 2));
        $this->assertEquals([59, 0, 100, 0, 40], array_slice($alumnos[1], 2));
    }

    /** Defecto: cuenta a la retirada, y solo mira las tres primeras unidades. */
    public function testCuadroDeHonor()
    {
        $this->crearSeccionConNotas();

        $alumnos = $this->cuadroDeHonor()[0]['alumnos'];

        $this->assertEquals(['Pérez Carla', 'Pérez Ana', 'Pérez Beto'], array_column($alumnos, 'nombre'));
        $this->assertEquals([100, 40.92, 39.92], array_column($alumnos, 'promedio'));
    }

    /**
     * La prueba que sostiene la W-07: cuando la pantalla deje de guardar ceros, la base va a tener vacías
     * donde hoy hay 0, y ningún reporte tiene que notarlo.
     *
     * @dataProvider unidades
     */
    public function testUnaVaciaYUnCeroDanLosMismosReportes($unidades)
    {
        $this->crearSeccionConNotas($unidades);
        $this->assertNull($this->filaDe('Beto', 'Ciencias')->nota1);
        $conVacias = $this->todosLosReportes();

        $this->convertirVaciasEnCero();
        $this->assertSame(0, $this->filaDe('Beto', 'Ciencias')->nota1);

        $this->assertEquals($conVacias, $this->todosLosReportes());
    }

    public function unidades()
    {
        return ['grado de 4 unidades' => [4], 'grado de 3 unidades' => [3]];
    }

    private function todosLosReportes()
    {
        $this->pedirBoletas();
        $paginas = array_map(function ($estudiante) {
            return view('layouts.reportes.notas.pdfboletas.boleta', ['estudiante' => $estudiante, 'numero' => 1])->render();
        }, $this->boletas);
        $this->get('reporte/reporteexcelconsolidadonotas?' . $this->filtros(['notas' => self::TODAS]));
        $excel = $this->filasDelExcel();

        return [
            'boletas en PDF' => $paginas,
            'boletas en pantalla' => $this->registros('reporte/reportenotasalumnosxbimestres?' . $this->filtros())['data'],
            'consolidado en Excel' => $excel,
            'consolidado en pantalla' => $this->consolidado(self::TODAS),
            'consolidado de una unidad' => $this->consolidado(['nota3']),
            'cuadro de honor' => $this->cuadroDeHonor(),
        ];
    }

    /** @return BoletaDeNotas[] las que se imprimieron, en orden */
    private function pedirBoletas()
    {
        $this->boletas = [];
        $this->get('reporte/reportepdfnotasalumnosxbimestres?' . $this->filtros());
        $this->assertResponseOk();
        $this->assertStringStartsWith('%PDF', $this->response->getContent());

        return array_map(function ($estudiante) {
            return new BoletaDeNotas($estudiante, false);
        }, $this->boletas);
    }

    private function consolidado(array $notas)
    {
        $secciones = array_values($this->registros('reporte/reporteconsolidadonotas?' . $this->filtros(['notas' => $notas]))['data']);
        $this->assertCount(1, $secciones);

        return $secciones[0];
    }

    private function notasDelConsolidado(array $notas)
    {
        return array_map(function ($alumno) {
            return array_column($alumno['notas'], 'nota');
        }, $this->consolidado($notas)['estudiantes']);
    }

    private function cuadroDeHonor()
    {
        return $this->registros('graficas/graficacuadrodehonor?' . $this->filtros());
    }

    private function filtros(array $mas = [])
    {
        return http_build_query($mas + [
            'ciclo' => $this->cicloCodificado(), 'nivel' => 0, 'grado' => $this->seccionCodificada(), 'ficha' => 0, 'semestre' => 1, 'page' => 1,
        ]);
    }

    private function registros($ruta)
    {
        $this->get($ruta);
        $respuesta = $this->cuerpo();
        $this->assertTrue($respuesta['result'], $respuesta['message']);

        return $respuesta['records'];
    }
}
