<?php

use App\Reportes\ConsolidadoNotasExcel;

class ReporteConsolidadoExcelDisenoTest extends TestCase
{
    const CURSO_LARGO = 'Expresión Artística (educación Musical-artes Visuales-teatro-danza)';

    public function testCadaEstudianteTieneNumeroNotasYPromedio()
    {
        $hoja = $this->hoja([$this->seccion('Primero A', ['Arte', 'Física'], [[80, 90], [70, 60]])]);

        $this->assertEquals(['No.', 'Estudiantes', 'Arte', 'Física', 'Promedio'], $hoja['filas'][4]);
        $this->assertEquals(['1', 'Alumno 1', '80', '90', '85'], $hoja['filas'][5]);
        $this->assertEquals(['2', 'Alumno 2', '70', '60', '65'], $hoja['filas'][6]);
    }

    public function testLaNumeracionEmpiezaDeNuevoEnCadaSeccion()
    {
        $hoja = $this->hoja([
            $this->seccion('Primero A', ['Arte'], [[80], [70]]),
            $this->seccion('Primero B', ['Arte'], [[90]]),
        ]);

        $this->assertEquals('Primero B', $hoja['filas'][8][1]);
        $this->assertEquals(['1', 'Alumno 1', '90', '90'], $hoja['filas'][10]);
    }

    public function testElNombreDeCadaSeccionOcupaTodoElAnchoDeSuTabla()
    {
        $hoja = $this->hoja([
            $this->seccion('Primero A', ['Arte', 'Física'], [[80, 90], [70, 60]]),
            $this->seccion('Primero B', ['Arte'], [[90]]),
        ]);

        $this->assertEquals(['B3:E3', 'B8:D8'], $hoja['combinadas']);
    }

    public function testLasColumnasSeEnsanchanParaNoCortarNombresLargos()
    {
        $alumno = str_repeat('Nombre ', 8);
        $seccion = $this->seccion('Primero A', ['Arte', self::CURSO_LARGO], [[80, 90]]);
        $seccion['estudiantes'][0]['nombre'] = $alumno;

        $anchos = $this->hoja([$seccion])['anchos'];

        $this->assertGreaterThanOrEqual(mb_strlen($alumno), $anchos[2]);
        $this->assertGreaterThan($anchos[3], $anchos[4]);
        $this->assertGreaterThan(mb_strlen(self::CURSO_LARGO) / 2, $anchos[4]);
    }

    public function testSinSeccionesSoloSaleElTitulo()
    {
        $hoja = $this->hoja([]);

        $this->assertEquals([1 => ['Título']], $hoja['filas']);
        $this->assertEquals([], $hoja['combinadas']);
    }

    private function seccion($nombre, array $cursos, array $notasPorEstudiante)
    {
        $estudiantes = [];
        foreach ($notasPorEstudiante as $i => $notas) {
            $estudiantes[] = ['nombre' => 'Alumno ' . ($i + 1), 'notas' => array_map(function ($nota) {
                return ['nota' => $nota];
            }, $notas)];
        }

        return ['nombre' => $nombre, 'estudiantes' => $estudiantes, 'cursos' => array_map(function ($curso) {
            return ['curso' => $curso];
        }, $cursos)];
    }

    /** Se lee el XML del .xlsx porque el lector de OpenSpout no devuelve anchos ni celdas combinadas. */
    private function hoja(array $secciones)
    {
        $archivo = tempnam(sys_get_temp_dir(), 'diseno');
        (new ConsolidadoNotasExcel(false))->escribir($archivo, $secciones, 'Título');
        $xml = simplexml_load_string(file_get_contents('zip://' . $archivo . '#xl/worksheets/sheet1.xml'));
        unlink($archivo);

        $hoja = ['filas' => [], 'combinadas' => [], 'anchos' => []];
        foreach ($xml->sheetData->row as $fila) {
            foreach ($fila->c as $celda) {
                $hoja['filas'][(int) $fila['r']][] = (string) ($celda->is->t ?: $celda->v);
            }
        }
        foreach ($xml->xpath('//*[local-name()="mergeCell"]') as $combinada) {
            $hoja['combinadas'][] = (string) $combinada['ref'];
        }
        foreach ($xml->xpath('//*[local-name()="col"]') as $columna) {
            $hoja['anchos'][(int) $columna['min']] = (float) $columna['width'];
        }

        return $hoja;
    }
}
