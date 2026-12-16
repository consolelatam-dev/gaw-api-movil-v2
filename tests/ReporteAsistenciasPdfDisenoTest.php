<?php

class ReporteAsistenciasPdfDisenoTest extends TestCase
{
    const ESTUDIANTES = 1;
    const PERSONAL = 2;

    public function testCadaAsistenciaDeEstudianteOcupaUnaFilaConSusDatos()
    {
        $filas = $this->filas($this->tabla(self::ESTUDIANTES, [$this->asistencia()]));

        $this->assertEquals(['1 C-0001 Alumno de Prueba Grado de Prueba Entrada 10/01/2099 07:00:00'], $filas);
    }

    public function testCadaAsistenciaDePersonalOcupaUnaFilaSinGrado()
    {
        $filas = $this->filas($this->tabla(self::PERSONAL, [$this->asistencia()]));

        $this->assertEquals(['1 C-0001 Usuario de Prueba Entrada 10/01/2099 07:00:00'], $filas);
    }

    public function testLaNumeracionSigueEnLaTablaSiguiente()
    {
        $filas = $this->filas($this->tabla(self::PERSONAL, [$this->asistencia(), $this->asistencia()], 501));

        $this->assertStringStartsWith('501 ', $filas[0]);
        $this->assertStringStartsWith('502 ', $filas[1]);
    }

    public function testMuestraElNombreDeCadaTipo()
    {
        $asistencias = array_map(function ($estado) {
            return $this->asistencia(['estado' => $estado]);
        }, [1, 2, 3]);

        $filas = $this->filas($this->tabla(self::PERSONAL, $asistencias));

        $this->assertContains(' Entrada ', $filas[0]);
        $this->assertContains(' Salida ', $filas[1]);
        $this->assertContains(' Permiso ', $filas[2]);
    }

    public function testLasTablasNoRepitenElEncabezadoNiFuerzanHojaNueva()
    {
        $html = $this->tabla(self::ESTUDIANTES, [$this->asistencia()], 501);

        $this->assertNotContains('<th', $html);
        $this->assertNotContains('<pagebreak', $html);
    }

    public function testLaColumnaGradoSoloSaleEnEstudiantes()
    {
        $this->assertContains('>Grado<', $this->encabezado(self::ESTUDIANTES));
        $this->assertNotContains('>Grado<', $this->encabezado(self::PERSONAL));
    }

    public function testEncabezadoMuestraElColegioYElResumen()
    {
        $this->withSession([
            'PARAMETROS' => [
                'ESTABLECIMIENTO' => 'Colegio Prueba', 'DIRECCION' => 'Zona 1', 'NOMBRE' => 'Directora Prueba',
                'CORREO' => 'prueba@local.test', 'TELEFONO' => '5555', 'PAGINA' => 'local.test',
            ],
            'datosestablecimiento' => ['logo' => 'assets/css/pdf/logo.png', 'piepagina' => 'Sistema Prueba'],
        ]);

        $html = $this->encabezado(self::ESTUDIANTES);

        $datos = ['Colegio Prueba', 'Zona 1', 'Directora Prueba', 'prueba@local.test', '5555', 'local.test',
            'assets/css/pdf/logo.png', 'Reporte de asistencias generado desde Sistema Prueba', 'Estudiantes',
            '1234', 'PERÍODO', '01/01/2099 al 31/01/2099', 'GENERADO', date('d/m/Y')];
        $faltan = array_filter($datos, function ($dato) use ($html) {
            return strpos($html, $dato) === false;
        });
        $this->assertEquals([], $faltan);
    }

    private function encabezado($tipo_consulta)
    {
        return view('layouts.reportes.asistencias.pdf.encabezado', [
            'tipo_consulta' => $tipo_consulta, 'cantidad' => 1234, 'periodo' => '01/01/2099 al 31/01/2099',
        ])->render();
    }

    private function tabla($tipo_consulta, $asistencias, $desde = 1)
    {
        return view('layouts.reportes.asistencias.pdf.tabla', compact('tipo_consulta', 'asistencias', 'desde'))->render();
    }

    private function filas($html)
    {
        preg_match_all('/<tr[^>]*>(.*?)<\/tr>/s', $html, $filas);

        return array_map(function ($fila) {
            return trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', $fila))));
        }, $filas[1]);
    }

    private function asistencia($cambios = [])
    {
        return (object) ($cambios + [
            'carnet' => 'C-0001',
            'estudiante' => 'Alumno de Prueba',
            'usuario' => 'Usuario de Prueba',
            'grado' => 'Grado de Prueba',
            'estado' => 1,
            'fecha' => '10/01/2099 07:00:00',
        ]);
    }
}
