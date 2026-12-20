<?php

use App\Reportes\BoletaDeNotas;

class ReporteBoletasPdfDisenoTest extends TestCase
{
    const PARAMETROS = [
        'ESTABLECIMIENTO' => 'Colegio Prueba', 'DIRECCION' => 'Zona 1', 'TELEFONO' => '5555', 'LOGO' => 'assets/css/pdf/logo.png',
        'PIE_PAGINA' => 'Sistema Prueba', 'DECIMALES_REPORTE_NOTAS' => 'FALSE', 'NOTAS_PROMEDIO' => 'TRUE',
        'NOTAS_RECUPERACION' => 'FALSE', 'NOTAS_OBSERVACIONES' => 'FALSE', 'NOTAS_FIRMA_SELLO' => 'FALSE',
        'CONFIGURACION_BOLETA_NOTA' => [
            'colorprimario' => '#111111', 'colorsecundario' => '#222222', 'colornotagano' => '#333333', 'colornotaperdio' => '#444444',
        ],
    ];

    public function testMuestraLosDatosDelColegioYDelEstudiante()
    {
        $html = $this->boleta([[80, 80, 80, 80]]);

        $datos = ['Colegio Prueba', 'Zona 1', '5555', 'assets/css/pdf/logo.png', 'images/boy.png', '>7<', 'Alumno de Prueba', 'C-0001',
            'Grado de Prueba', 'BOLETA DE CALIFICACIONES', 'Permisos:', 'Inasistencias:', 'Faltas:'];
        $faltan = array_filter($datos, function ($dato) use ($html) {
            return strpos($html, $dato) === false;
        });
        $this->assertEquals([], $faltan);
    }

    public function testElTituloDiceElAnioDelCicloYNoElDeHoy()
    {
        $html = $this->boleta([[80, 80, 80, 80]]);

        $this->assertContains('BOLETA DE CALIFICACIONES 2019<', $html);
    }

    public function testCadaCursoMuestraSusNotasYSuPromedioYAbajoElDeCadaBimestre()
    {
        $html = $this->boleta([[80, 70, 60, 50], [90, 90, 90, 90]]);

        $this->assertEquals([
            ['1', 'Curso 1', '80', '70', '60', '50', '65'],
            ['2', 'Curso 2', '90', '90', '90', '90', '90'],
            ['Promedio', '85', '80', '75', '70', ''],
        ], $this->filas($html));
        $this->assertContains('Promedio considerado: 80<', $html);
    }

    public function testConTresBimestresNoMuestraElCuarto()
    {
        $html = $this->boleta([[80, 70, 60, 0]], [], 3);

        $this->assertEquals([['1', 'Curso 1', '80', '70', '60', '70'], ['Promedio', '80', '70', '60', '']], $this->filas($html));
    }

    public function testConRecuperacionTodasLasFilasTienenLasMismasColumnas()
    {
        $html = $this->boleta([[80, 70, 60, 50]], ['NOTAS_RECUPERACION' => 'TRUE']);

        $this->assertEquals([['1', 'Curso 1', '80', '70', '60', '50', '65', '61'], ['Promedio', '80', '70', '60', '50', '', '']], $this->filas($html));
    }

    public function testSinPromedioNoMuestraNingunPromedio()
    {
        $html = $this->boleta([[80, 70, 60, 50]], ['NOTAS_PROMEDIO' => 'FALSE']);

        $this->assertEquals([['1', 'Curso 1', '80', '70', '60', '50']], $this->filas($html));
        $this->assertNotContains('Promedio', $html);
    }

    public function testMarcaComoReprobadasLasNotasMenoresASesenta()
    {
        $html = $this->boleta([[59, 60, 100, 0]], ['NOTAS_PROMEDIO' => 'FALSE']);

        preg_match_all('/class="nota (\w+)">(\d+)</', $html, $notas);
        $this->assertEquals(['59', '60', '100', '0'], $notas[2]);
        $this->assertEquals(['reprobada', 'aprobada', 'aprobada', 'reprobada'], $notas[1]);
    }

    public function testSeminarioSaleEnLaTablaDeFases()
    {
        $fase = $this->nota('Seminario', [55, 65, 75, 85]);

        $html = $this->boleta([[80, 80, 80, 80]], [], 4, ['notas_especiales' => [$fase]]);

        $this->assertContains('>Fases<', $html);
        $this->assertEquals(['1', 'Seminario', '55', '65', '75', '85'], $this->filas($html)[2]);
    }

    public function testConMuchosCursosLasFilasVanMasJuntas()
    {
        $pocos = $this->boleta(array_fill(0, 14, [80, 80, 80, 80]));
        $muchos = $this->boleta(array_fill(0, 15, [80, 80, 80, 80]));

        $this->assertNotContains('cuadro-compacto', $pocos);
        $this->assertContains('cuadro-compacto', $muchos);
    }

    public function testObservacionesYFirmaSalenSoloSiEstanActivas()
    {
        $sin = $this->boleta([[80, 80, 80, 80]]);
        $con = $this->boleta([[80, 80, 80, 80]], ['NOTAS_OBSERVACIONES' => 'TRUE', 'NOTAS_FIRMA_SELLO' => 'TRUE']);

        $this->assertNotRegExp('/Observaciones|Firma y sello/', $sin);
        $this->assertRegExp('/Observaciones.*Firma y sello/s', $con);
    }

    public function testLosGradosSemestralesMuestranElSemestre()
    {
        $html = $this->boleta([[80, 80, 80, 80]], [], 4, [
            'grado' => ['nombre' => 'Grado', 'ciclo' => 2019, 'es_semestral' => 1, 'semestre' => 2, 'cantidad_ingreso_notas' => 4],
        ]);

        $this->assertContains('SEMESTRE 2', $html);
    }

    public function testLosColoresSalenDeLosParametros()
    {
        $this->withSession(['PARAMETROS' => self::PARAMETROS]);

        $html = view('layouts.reportes.notas.pdfboletas.encabezado')->render();

        $this->assertContains('.colorprimario { background-color: #111111; }', $html);
        $this->assertContains('.colorsecundario { background-color: #222222; }', $html);
        $this->assertContains('.aprobada { color: #333333; }', $html);
        $this->assertContains('.reprobada { color: #444444; }', $html);
    }

    public function testConDecimalesRedondeaADos()
    {
        $boleta = new BoletaDeNotas($this->estudiante([[78.256, 70, 70, 70]], 4), true);

        $this->assertEquals([78.26, 70, 70, 70], $boleta->cursos()[0]['notas']);
        $this->assertEquals(72.07, $boleta->cursos()[0]['promedio']);
        $this->assertEquals(72.75, $boleta->promedioConsiderado());
    }

    public function testSinCursosQueAfectenElPromedioNoDivideEntreCero()
    {
        $boleta = new BoletaDeNotas($this->estudiante([], 4), false);

        $this->assertEquals([0, 0, 0, 0], $boleta->promediosPorBimestre());
        $this->assertEquals(0, $boleta->promedioConsiderado());
    }

    private function boleta(array $notas, $parametros = [], $bimestres = 4, $cambios = [])
    {
        session(['PARAMETROS' => $parametros + self::PARAMETROS]);

        return view('layouts.reportes.notas.pdfboletas.boleta', [
            'numero' => 7, 'estudiante' => $cambios + $this->estudiante($notas, $bimestres),
        ])->render();
    }

    private function estudiante(array $notas, $bimestres)
    {
        $cursos = array_map(function ($i) use ($notas) {
            return $this->nota('Curso ' . ($i + 1), $notas[$i]);
        }, array_keys($notas));

        return [
            'nombre' => 'Alumno de Prueba', 'carnet' => 'C-0001', 'foto' => 'images/boy.png', 'notas' => $cursos, 'notas_especiales' => [],
            'grado' => [
                'nombre' => 'Grado de Prueba', 'ciclo' => 2019, 'es_semestral' => 0, 'semestre' => 1, 'cantidad_ingreso_notas' => $bimestres,
            ],
        ];
    }

    private function nota($curso, array $notas)
    {
        return ['curso' => $curso, 'recuperacion' => 61] + array_combine(['nota1', 'nota2', 'nota3', 'nota4'], $notas);
    }

    private function filas($html)
    {
        preg_match_all('/<tbody>(.*?)<\/tbody>/s', $html, $cuerpos);
        preg_match_all('/<tr>(.*?)<\/tr>/s', implode('', $cuerpos[1]), $filas);

        return array_map(function ($fila) {
            preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $fila, $celdas);
            return array_map('trim', $celdas[1]);
        }, $filas[1]);
    }
}
