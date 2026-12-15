<?php

use App\Reportes\ConsolidadoNotasExcel;
use App\Reportes\NotaDeReporte;

class ConsolidadoNotasColoresTest extends TestCase
{
    const ROJO = 'd26a5c';
    const VERDE = '46c37b';

    public function testEnElExcelSesentaApruebaYCincuentaYNueveNo()
    {
        $colores = $this->coloresDelExcel($this->seccion([59, 60, 61]));

        $this->assertEquals([self::ROJO, self::VERDE, self::VERDE, self::VERDE], $colores);
    }

    public function testEnElPdfSesentaApruebaYCincuentaYNueveNo()
    {
        $colores = $this->coloresDelPdf($this->seccion([59, 60, 61]));

        $this->assertEquals([self::ROJO, self::VERDE, self::VERDE, self::VERDE], $colores);
    }

    public function testUnPromedioMenorASesentaSaleEnRojo()
    {
        $seccion = $this->seccion([50, 60]);

        $this->assertEquals([self::ROJO, self::VERDE, self::ROJO], $this->coloresDelExcel($seccion));
        $this->assertEquals([self::ROJO, self::VERDE, self::ROJO], $this->coloresDelPdf($seccion));
    }

    /** @dataProvider notasQueSeMuestran */
    public function testUnaNotaMenorASesentaNuncaSeMuestraComoSesenta($nota, $conDecimales, $esperada)
    {
        $this->assertEquals($esperada, NotaDeReporte::mostrar($nota, $conDecimales));
    }

    public function notasQueSeMuestran()
    {
        return [
            'redondea para arriba' => [75.75, false, 76],
            'redondea para abajo' => [75.25, false, 75],
            'sesenta exacto' => [60, false, 60],
            '59.75 no llega a 60' => [59.75, false, 59],
            '59.50 no llega a 60' => [59.5, false, 59],
            '59.25' => [59.25, false, 59],
            'con decimales' => [59.75, true, 59.75],
            'con decimales, tercios' => [220 / 3, true, 73.33],
            'con decimales, casi 60' => [59.998, true, 59.99],
        ];
    }

    public function testCincuentaYNueveSetentaYCincoSaleEnRojoEnExcelYPdf()
    {
        $seccion = $this->seccion([59.75, 75.75]);

        $this->assertEquals([self::ROJO, self::VERDE, self::VERDE], $this->coloresDelExcel($seccion));
        $this->assertEquals([self::ROJO, self::VERDE, self::VERDE], $this->coloresDelPdf($seccion));
        $this->assertContains('>59</td>', $this->htmlDelPdf($seccion));
        $this->assertNotContains('>60</td>', $this->htmlDelPdf($seccion));
    }

    private function seccion(array $notas)
    {
        $cursos = [];
        $celdas = [];
        foreach ($notas as $indice => $nota) {
            $cursos[] = ['id' => $indice, 'curso' => 'Curso ' . $indice, 'docente' => 'S/A'];
            $celdas[] = ['curso' => 'Curso ' . $indice, 'docente' => 'S/A', 'nota' => $nota];
        }

        return ['nombre' => 'Sección de prueba', 'cursos' => $cursos, 'estudiantes' => [['nombre' => 'Alumno', 'notas' => $celdas]]];
    }

    private function coloresDelPdf(array $seccion)
    {
        preg_match_all('/style="color: #(\w{6})"/', $this->htmlDelPdf($seccion), $encontrados);

        return $encontrados[1];
    }

    private function htmlDelPdf(array $seccion)
    {
        session(['PARAMETROS' => ['DECIMALES_REPORTE_NOTAS' => 'FALSE']]);

        return view('layouts.reportes.notas.pdfconsolidado.seccion', ['grado' => $seccion, 'columnamasgrande' => count($seccion['cursos'])])->render();
    }

    /** El lector de OpenSpout no devuelve colores: se leen del XML que hay dentro del .xlsx. */
    private function coloresDelExcel(array $seccion)
    {
        $archivo = tempnam(sys_get_temp_dir(), 'colores');
        (new ConsolidadoNotasExcel(false))->escribir($archivo, [$seccion], 'Título');
        $zip = new ZipArchive();
        $zip->open($archivo);
        $estilos = simplexml_load_string($zip->getFromName('xl/styles.xml'));
        $hoja = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
        $zip->close();
        unlink($archivo);

        $filas = $hoja->sheetData->row;
        $colores = [];
        foreach ($filas[count($filas) - 1]->c as $celda) {
            $relleno = (int) $estilos->cellXfs->xf[(int) $celda['s']]['fillId'];
            $color = (string) $estilos->fills->fill[$relleno]->patternFill->fgColor['rgb'];
            if ($color !== '') {
                $colores[] = strtolower(substr($color, -6));
            }
        }

        return $colores;
    }
}
