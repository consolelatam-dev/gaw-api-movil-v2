<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/LeerExcel.php';

class ReporteConsolidadoNotasTest extends TestCase
{
    use DatabaseTransactions, LeerExcel;

    const POR_PAGINA = 5;
    const NOTAS = ['nota1', 'nota3'];
    const SQL_PROMEDIO = '((coalesce(n.nota1, 0) + coalesce(n.nota3, 0)) / 2)';

    private $ciclo;
    private $nivel;

    public function setUp()
    {
        parent::setUp();
        $this->actingAs(User::where('role', 1)->first());
        $this->ciclo = DB::table('ciclos')->where('ciclo', 2026)->value('id');
        $this->nivel = DB::table('ciclo_grados as cg')->join('grados as g', 'g.id', '=', 'cg.grado_id')
            ->where('cg.ciclo_id', $this->ciclo)->groupBy('g.nivel')->orderByRaw('count(*)')->value('g.nivel');
    }

    public function testPantallaDeUnCicloTraeTodasSusSeccionesEnPaginasDeCinco()
    {
        $this->assertPantallaIgualAlOraculo(['ciclo' => $this->ciclo]);
    }

    public function testPantallaDeUnCicloYNivel()
    {
        $this->assertPantallaIgualAlOraculo(['ciclo' => $this->ciclo, 'nivel' => $this->nivel]);
    }

    public function testPantallaDeUnNivelEnTodosLosCiclos()
    {
        $this->assertPantallaIgualAlOraculo(['nivel' => $this->nivel]);
    }

    public function testPantallaDeTodosLosCiclosTraeLaPrimeraYLaUltimaPagina()
    {
        $esperado = $this->oraculo([]);
        $ultima = (int) ceil(count($esperado) / self::POR_PAGINA);

        $primera = $this->pantalla([], 1);
        $this->assertEquals($ultima, $primera['last_page']);
        $this->assertEquals(count($esperado), $primera['total']);
        $this->assertEquals(array_slice($esperado, 0, self::POR_PAGINA), $this->resumen($primera['data']));
        $this->assertEquals(array_slice($esperado, ($ultima - 1) * self::POR_PAGINA), $this->resumen($this->pantalla([], $ultima)['data']));
    }

    public function testPantallaDeUnGrado()
    {
        $grado = DB::table('ciclo_grados as cg')->join('ficha_inscripciones as fi', 'fi.ciclo_grado_id', '=', 'cg.id')
            ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
            ->where('cg.ciclo_id', $this->ciclo)->where('cg.estado', 1)->orderBy('cg.id', 'desc')->value('cg.id');

        $this->assertPantallaIgualAlOraculo(['ciclo' => $this->ciclo, 'grado' => $grado]);
    }

    public function testTodosLosCiclosConUnGradoNoTraeNada()
    {
        $grado = DB::table('ciclo_grados')->where('ciclo_id', $this->ciclo)->where('estado', 1)->orderBy('id')->value('id');

        $this->get('/reporte/reporteconsolidadonotas?' . $this->query(['grado' => $grado], 1));

        $this->seeJson(['result' => false, 'message' => 'No se encontro ningun registro']);
    }

    public function testLasSeccionesDeLaPaginaDosEmpiezanEnLaSexta()
    {
        $claves = array_keys($this->pantalla(['ciclo' => $this->ciclo], 2)['data']);

        $this->assertEquals([5, 6, 7, 8, 9], $claves);
    }

    public function testExcelDeUnCicloTraeTodasLasSecciones()
    {
        $this->get('/reporte/reporteexcelconsolidadonotas?' . $this->query(['ciclo' => $this->ciclo], 1));

        $this->assertEquals($this->oraculo(['ciclo' => $this->ciclo], true), $this->resumenExcel($this->filasDelExcel()));
    }

    public function testExcelTieneTituloEncabezadosYPromedio()
    {
        $this->get('/reporte/reporteexcelconsolidadonotas?' . $this->query(['ciclo' => $this->ciclo], 1));

        $filas = $this->filasDelExcel();
        $this->assertContains('Reporte consolidado', $filas[0][0]);
        $this->assertContains('2026', $filas[0][0]);
        $this->assertEquals(['No.', 'Estudiantes'], array_slice($filas[2], 0, 2));
        $this->assertEquals('Promedio', end($filas[2]));
        $seccion = $this->seccionesDelExcel($filas)[0];
        $this->assertContains('2026', $seccion['nombre']);
        $alumno = $seccion['estudiantes'][0];
        $notas = array_slice($alumno, 2, -1);
        $this->assertEquals(round(array_sum($notas) / count($seccion['cursos'])), end($alumno));
    }

    public function testPdfDeUnCicloCompletoSeGenera()
    {
        $secciones = 0;
        View::composer('layouts.reportes.notas.pdfconsolidado.seccion', function () use (&$secciones) {
            $secciones++;
        });

        $this->get('/reporte/reportepdfconsolidados?' . $this->query(['ciclo' => $this->ciclo], 1));

        $this->assertEquals(count($this->oraculo(['ciclo' => $this->ciclo])), $secciones);
        $this->assertResponseOk();
        $this->assertEquals('application/pdf', $this->response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $this->response->getContent());
    }

    /** @group lento */
    public function testExcelDeTodosLosCiclosTraeTodasLasSecciones()
    {
        $this->get('/reporte/reporteexcelconsolidadonotas?' . $this->query([], 1));

        $this->assertEquals($this->oraculo([], true), $this->resumenExcel($this->filasDelExcel()));
    }

    /** @group lento */
    public function testPdfDeTodosLosCiclosSeGenera()
    {
        $this->get('/reporte/reportepdfconsolidados?' . $this->query([], 1));

        $this->assertResponseOk();
        $this->assertStringStartsWith('%PDF', $this->response->getContent());
    }

    public function testCadaSeccionTraeNombreCursosYAlumnosOrdenados()
    {
        $seccion = array_values($this->pantalla(['ciclo' => $this->ciclo], 1)['data'])[0];

        $this->assertEquals(['nombre', 'cursos', 'estudiantes'], array_keys($seccion));
        $this->assertContains('2026', $seccion['nombre']);
        $this->assertEquals(['id', 'curso', 'docente'], array_keys($seccion['cursos'][0]));
        $nombres = array_column($seccion['estudiantes'], 'nombre');
        $ordenados = $nombres;
        sort($ordenados);
        $this->assertEquals($ordenados, $nombres);
        $this->assertEquals(['curso', 'docente', 'nota'], array_keys($seccion['estudiantes'][0]['notas'][0]));
    }

    private function assertPantallaIgualAlOraculo(array $filtros)
    {
        $esperado = $this->oraculo($filtros);
        $this->assertNotEmpty($esperado, 'El oráculo no encontró secciones: el test no prueba nada');
        $obtenido = [];
        $pagina = 1;
        do {
            $respuesta = $this->pantalla($filtros, $pagina);
            $obtenido = array_merge($obtenido, $this->resumen($respuesta['data']));
            $pagina++;
        } while ($pagina <= $respuesta['last_page']);

        $this->assertEquals($esperado, $obtenido);
    }

    private function pantalla(array $filtros, $pagina)
    {
        $this->get('/reporte/reporteconsolidadonotas?' . $this->query($filtros, $pagina));
        $this->assertResponseOk();
        $respuesta = json_decode($this->response->getContent(), true);
        $this->assertTrue($respuesta['result'], $respuesta['message']);

        return $respuesta['records'];
    }

    private function query(array $filtros, $pagina)
    {
        return http_build_query([
            'ciclo' => isset($filtros['ciclo']) ? Hashids::encode($filtros['ciclo']) : '0',
            'nivel' => isset($filtros['nivel']) ? $filtros['nivel'] : '0',
            'grado' => isset($filtros['grado']) ? Hashids::encode($filtros['grado']) : '0',
            'semestre' => 1,
            'notas' => self::NOTAS,
            'page' => $pagina,
        ]);
    }

    private function resumen($secciones)
    {
        $resumen = [];
        foreach ($secciones as $seccion) {
            $celdas = 0;
            $suma = 0;
            foreach ($seccion['estudiantes'] as $estudiante) {
                $celdas += count($estudiante['notas']);
                $suma += array_sum(array_column($estudiante['notas'], 'nota'));
            }
            $resumen[] = [count($seccion['estudiantes']), $celdas, round($suma, 2)];
        }

        return $resumen;
    }

    private function resumenExcel(array $filas)
    {
        return array_map(function ($seccion) {
            $notas = [];
            foreach ($seccion['estudiantes'] as $estudiante) {
                $notas = array_merge($notas, array_slice($estudiante, 2, -1));
            }
            return [count($seccion['estudiantes']), count($notas), round(array_sum($notas), 2)];
        }, $this->seccionesDelExcel($filas));
    }

    /** Un promedio menor a 60 se muestra como 59 aunque redondee a 60. */
    private function sqlRedondeado()
    {
        return 'if(' . self::SQL_PROMEDIO . ' < 60, least(round(' . self::SQL_PROMEDIO . '), 59), round(' . self::SQL_PROMEDIO . '))';
    }

    private function oraculo(array $filtros, $redondeado = false)
    {
        $consulta = DB::table('ciclo_grados as cg')
            ->join('grados as g', 'g.id', '=', 'cg.grado_id')
            ->join('ficha_inscripciones as fi', 'fi.ciclo_grado_id', '=', 'cg.id')
            ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
            ->join('docente_cursos as dc', 'dc.id', '=', 'n.docente_curso_id')
            ->whereNull('cg.deleted_at')->where('cg.estado', 1)
            ->whereNull('fi.deleted_at')->where('fi.estado', 1)
            ->whereNull('n.deleted_at')
            ->whereNull('dc.deleted_at')->where('dc.estado', 1)->where('dc.periodo', 1)
            ->groupBy('cg.id')->orderBy('cg.id')
            ->selectRaw('count(distinct fi.id) as alumnos, count(*) as celdas, sum(' . ($redondeado ? $this->sqlRedondeado() : self::SQL_PROMEDIO) . ') as suma');
        if (isset($filtros['grado'])) {
            $consulta->where('cg.id', $filtros['grado']);
        } elseif (isset($filtros['ciclo'])) {
            $consulta->where('cg.ciclo_id', $filtros['ciclo']);
        }
        if (isset($filtros['nivel']) && !isset($filtros['grado'])) {
            $consulta->whereNull('g.deleted_at')->where('g.nivel', $filtros['nivel']);
        }

        return array_map(function ($fila) {
            return [(int) $fila->alumnos, (int) $fila->celdas, round($fila->suma, 2)];
        }, $consulta->get()->all());
    }
}
