<?php

class ReporteMatriculasPdfDisenoTest extends TestCase
{
    public function testCadaInscripcionOcupaUnaFilaConSusDatos()
    {
        $filas = $this->filas($this->tabla([$this->inscripcion(), $this->inscripcion(['estudiante' => 'Otra Alumna'])]));

        $this->assertCount(2, $filas);
        $this->assertEquals([
            ['1'], ['Alumno Prueba', '2099001'], ['14'], ['Encargada Prueba'], ['Primero A Basico 2099'], ['Activo', 'Secretaria Prueba'], ['No'],
        ], $filas[0]);
    }

    public function testLaNumeracionSigueEnLaTablaSiguiente()
    {
        $filas = $this->filas($this->tabla([$this->inscripcion(), $this->inscripcion()], 501));

        $this->assertEquals([['501'], ['502']], array_column($filas, 0));
    }

    public function testMuestraElNombreDeCadaEstado()
    {
        $inscripciones = array_map(function ($estado) {
            return $this->inscripcion(['estado' => $estado]);
        }, [1, 2, 3, 4, 9]);

        $estados = array_column(array_column($this->filas($this->tabla($inscripciones)), 5), 0);

        $this->assertEquals(['Activo', 'De baja', 'Expulsado', 'Cambio de grado', ''], $estados);
    }

    public function testMuestraSiEsBecado()
    {
        $filas = $this->filas($this->tabla([$this->inscripcion(['esbecado' => 1])]));

        $this->assertEquals(['Si'], $filas[0][6]);
    }

    public function testLasTablasNoRepitenElEncabezadoNiFuerzanHojaNueva()
    {
        $html = $this->tabla([$this->inscripcion()], 501);

        $this->assertNotContains('<th', $html);
        $this->assertNotContains('<pagebreak', $html);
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

        $html = view('layouts.reportes.inscripciones.pdf.encabezado', ['cantidad' => 1234])->render();

        $datos = ['Colegio Prueba', 'Zona 1', 'Directora Prueba', 'prueba@local.test', '5555', 'local.test',
            'assets/css/pdf/logo.png', 'Reporte de inscripciones generado desde Sistema Prueba', '1234', date('d - m - Y')];
        $faltan = array_filter($datos, function ($dato) use ($html) {
            return strpos($html, $dato) === false;
        });
        $this->assertEquals([], $faltan);
    }

    private function tabla($inscripciones, $desde = 1)
    {
        return view('layouts.reportes.inscripciones.pdf.tabla', compact('inscripciones', 'desde'))->render();
    }

    private function filas($html)
    {
        preg_match_all('/<tr[^>]*>(.*?)<\/tr>/s', $html, $filas);

        return array_map(function ($fila) {
            preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $fila, $celdas);
            return array_map(function ($celda) {
                return array_map('trim', array_map('strip_tags', explode('<br>', $celda)));
            }, $celdas[1]);
        }, $filas[1]);
    }

    private function inscripcion($cambios = [])
    {
        return $cambios + [
            'carnet' => '2099001',
            'esbecado' => 0,
            'estado' => 1,
            'estudiante' => 'Alumno Prueba',
            'edad_estudiante' => 14,
            'encargado' => 'Encargada Prueba',
            'grado' => 'Primero A Basico 2099',
            'inscribio' => 'Secretaria Prueba',
        ];
    }
}
