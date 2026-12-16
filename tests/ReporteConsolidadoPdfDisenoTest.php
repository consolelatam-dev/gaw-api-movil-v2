<?php

use App\Reportes\ColumnasDeCursos;

class ReporteConsolidadoPdfDisenoTest extends TestCase
{
    public function testCadaEstudianteOcupaUnaFilaConSusNotasYSuPromedio()
    {
        $filas = $this->filas($this->seccion([[80, 90], [70, 60]]));

        $this->assertEquals([['1', 'Alumno 1', '80', '90', '85'], ['2', 'Alumno 2', '70', '60', '65']], $filas);
    }

    public function testSoloResaltaLasNotasReprobadas()
    {
        $html = $this->seccion([[59, 60, 100]]);

        preg_match_all('/<td class="nota reprobada">(?:<b>)?(\d+)</', $html, $reprobadas);
        preg_match_all('/<td class="nota">(?:<b>)?(\d+)</', $html, $aprobadas);
        $this->assertEquals(['59'], $reprobadas[1]);
        $this->assertEquals(['60', '100', '73'], $aprobadas[1]);
    }

    public function testElEncabezadoDeLaTablaTieneLaSeccionYSusCursos()
    {
        preg_match('/<thead>(.*)<\/thead>/s', $this->seccion([[80, 90]]), $encabezado);

        preg_match_all('/<th[^>]*>(.*?)<\/th>/s', $encabezado[1], $columnas);
        $this->assertEquals(['Sección de prueba', 'No.', 'Estudiante', 'Curso 1', 'Curso 2', 'Promedio'], $columnas[1]);
    }

    public function testConPocosCursosUsaLaLetraNormalYMasAnchoParaLasPalabrasLargas()
    {
        $medidas = (new ColumnasDeCursos())->medir(['Arte', 'Comunicación y Lenguaje', 'Arte', 'Promedio']);

        $this->assertEquals(ColumnasDeCursos::PUNTOS, $medidas['letra']);
        $this->assertGreaterThan($medidas['anchos'][0], $medidas['anchos'][1]);
        $this->assertEquals($medidas['anchos'][0], $medidas['anchos'][2]);
        $this->assertEquals(100, 3 + $medidas['estudiante'] + array_sum($medidas['anchos']), '', 0.01);
    }

    public function testConMuchosCursosAchicaLaLetraYNoSePasaDeLaHoja()
    {
        $medidas = (new ColumnasDeCursos())->medir(array_fill(0, 20, 'Comunicación Y Lenguaje'));

        $this->assertLessThan(ColumnasDeCursos::PUNTOS, $medidas['letra']);
        $this->assertEquals(100, 3 + $medidas['estudiante'] + array_sum($medidas['anchos']), '', 0.01);
    }

    /** Con 20 cursos, la columna de "Arte" quedaba tan angosta que 100 salía partido en "10" y "0". */
    public function testUnCursoDeNombreCortoTieneLugarParaLaNotaMasAncha()
    {
        $nombres = array_merge(array_fill(0, 19, 'Comunicación Y Lenguaje'), ['Arte']);

        $medidas = (new ColumnasDeCursos('100'))->medir($nombres);

        $milimetros = end($medidas['anchos']) * ColumnasDeCursos::ANCHO_HOJA / 100;
        $this->assertGreaterThan(5.5, $milimetros);
    }

    public function testEncabezadoMuestraLosDatosDelColegioYElResumen()
    {
        $this->withSession([
            'PARAMETROS' => [
                'ESTABLECIMIENTO' => 'Colegio Prueba', 'DIRECCION' => 'Zona 1', 'NOMBRE' => 'Directora Prueba',
                'CORREO' => 'prueba@local.test', 'TELEFONO' => '5555', 'PAGINA' => 'local.test',
            ],
            'datosestablecimiento' => ['logo' => 'assets/css/pdf/logo.png', 'piepagina' => 'Sistema Prueba'],
        ]);

        $html = view('layouts.reportes.notas.pdfconsolidado.encabezado', [
            'nombrereporte' => 'Promedio final 2099', 'secciones' => 48, 'estudiantes' => 1072,
        ])->render();

        $datos = ['Colegio Prueba', 'Zona 1', 'Directora Prueba', 'prueba@local.test', '5555', 'local.test', 'assets/css/pdf/logo.png',
            'Promedio final 2099', 'Reporte consolidado generado desde Sistema Prueba', '>48<', '>1072<'];
        $faltan = array_filter($datos, function ($dato) use ($html) {
            return strpos($html, $dato) === false;
        });
        $this->assertEquals([], $faltan);
    }

    private function seccion(array $notasPorEstudiante)
    {
        session(['PARAMETROS' => ['DECIMALES_REPORTE_NOTAS' => 'FALSE']]);
        $cursos = [];
        foreach ($notasPorEstudiante[0] as $i => $nota) {
            $cursos[] = ['id' => $i, 'curso' => 'Curso ' . ($i + 1), 'docente' => 'S/A'];
        }
        $estudiantes = [];
        foreach ($notasPorEstudiante as $i => $notas) {
            $celdas = array_map(function ($nota) {
                return ['curso' => 'Curso', 'docente' => 'S/A', 'nota' => $nota];
            }, $notas);
            $estudiantes[] = ['nombre' => 'Alumno ' . ($i + 1), 'notas' => $celdas];
        }
        $grado = ['nombre' => 'Sección de prueba', 'cursos' => $cursos, 'estudiantes' => $estudiantes];

        $medidas = ['letra' => 6.5, 'estudiante' => 19, 'anchos' => array_fill(0, count($cursos) + 1, 10)];

        return view('layouts.reportes.notas.pdfconsolidado.seccion', compact('grado', 'medidas'))->render();
    }

    private function filas($html)
    {
        preg_match('/<tbody>(.*)<\/tbody>/s', $html, $cuerpo);
        preg_match_all('/<tr[^>]*>(.*?)<\/tr>/s', $cuerpo[1], $filas);

        return array_map(function ($fila) {
            preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $fila, $celdas);
            return array_map('trim', array_map('strip_tags', $celdas[1]));
        }, $filas[1]);
    }
}
