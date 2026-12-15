<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Facade;

require_once __DIR__.'/CicloDePrueba.php';
require_once __DIR__.'/ExportacionesFalsas.php';
require_once __DIR__.'/LeerExcel.php';

class ReporteExportacionesTest extends TestCase
{
    use DatabaseTransactions, CicloDePrueba, LeerExcel;

    const FICHAS_DEL_CICLO = 4;

    private $excel;
    private $datosPdf = [];
    private $seccion;

    public function setUp()
    {
        parent::setUp();
        $this->crearCicloDePrueba();
        $this->actingAs(User::where('role', 1)->first());
        $this->excel = new ExcelFalso();
        $this->app->instance('excel', $this->excel);
        Facade::clearResolvedInstance('excel');
        $this->app->instance('dompdf.wrapper', new PdfFalso());
        $this->seccion = $this->seccionConNotas();
    }

    public function testExcelDeMatriculasTraeLaPrimeraPagina()
    {
        $this->get('/reporte/reporteexcelinscripciones?'.$this->filtrosMatriculas(1));

        $this->assertCount(self::FICHAS_DEL_CICLO, $this->excel->datos['inscripciones']);
    }

    public function testExcelDeMatriculasNoDependeDeLaPagina()
    {
        $this->get('/reporte/reporteexcelinscripciones?'.$this->filtrosMatriculas(2));

        $this->assertCount(self::FICHAS_DEL_CICLO, $this->excel->datos['inscripciones']);
    }

    public function testPdfDeMatriculasTraeLaPrimeraPagina()
    {
        $this->capturarPdf('layouts.reportes.inscripciones.pdfreporte');

        $this->get('/reporte/reportepdfinscripciones?'.$this->filtrosMatriculas(1));

        $this->assertCount(self::FICHAS_DEL_CICLO, $this->datosPdf['inscripciones']);
    }

    public function testPdfDeMatriculasNoDependeDeLaPagina()
    {
        $this->capturarPdf('layouts.reportes.inscripciones.pdfreporte');

        $this->get('/reporte/reportepdfinscripciones?'.$this->filtrosMatriculas(2));

        $this->assertCount(self::FICHAS_DEL_CICLO, $this->datosPdf['inscripciones']);
    }

    public function testPdfDeTarjetasTraeLaPrimeraPagina()
    {
        $this->capturarPdf('layouts.reportes.notas.pdfreportenotasalumnosybimestres');

        $this->get('/reporte/reportepdfnotasalumnosxbimestres?'.$this->filtrosTarjetas(1));

        $this->assertCount($this->alumnosEnPantalla(), $this->datosPdf['arraynew']);
    }

    public function testPdfDeTarjetasNoDependeDeLaPagina()
    {
        $this->capturarPdf('layouts.reportes.notas.pdfreportenotasalumnosybimestres');

        $this->get('/reporte/reportepdfnotasalumnosxbimestres?'.$this->filtrosTarjetas(2));

        $this->assertCount($this->alumnosEnPantalla(), $this->datosPdf['arraynew']);
    }

    public function testPdfDeTarjetasOrdenadoPorCursoNoDependeDeLaPagina()
    {
        $this->capturarPdf('layouts.reportes.notas.pdfreportenotasalumnosybimestres');

        $this->get('/reporte/reportepdfnotasalumnosxbimestresweb?parametros='.urlencode(json_encode($this->parametrosWeb(2))));

        $this->assertCount($this->alumnosEnPantalla(), $this->datosPdf['arraynew']);
    }

    public function testExcelDelConsolidadoTraeLaPrimeraPagina()
    {
        $this->get('/reporte/reporteexcelconsolidadonotas?'.$this->filtrosConsolidado(1));

        $this->assertCount(1, $this->seccionesDelExcel($this->filasDelExcel()));
    }

    public function testExcelDelConsolidadoNoDependeDeLaPagina()
    {
        $this->get('/reporte/reporteexcelconsolidadonotas?'.$this->filtrosConsolidado(2));

        $this->assertCount(1, $this->seccionesDelExcel($this->filasDelExcel()));
    }

    public function testPdfDelConsolidadoNoDependeDeLaPagina()
    {
        $secciones = $this->contarSeccionesDelPdf();

        $this->get('/reporte/reportepdfconsolidados?'.$this->filtrosConsolidado(2));

        $this->assertEquals([1], $secciones());
    }

    public function testExcelDelConsolidadoOrdenadoPorCursoNoDependeDeLaPagina()
    {
        $parametros = $this->parametrosWeb(2) + ['notas' => ['nota1']];

        $this->get('/reporte/reporteexcelconsolidadonotasweb?parametros='.urlencode(json_encode($parametros)));

        $this->assertCount(1, $this->seccionesDelExcel($this->filasDelExcel()));
    }

    public function testPdfDelConsolidadoOrdenadoPorCursoNoDependeDeLaPagina()
    {
        $secciones = $this->contarSeccionesDelPdf();
        $parametros = $this->parametrosWeb(2) + ['notas' => ['nota1']];

        $this->get('/reporte/reportepdfconsolidadosweb?parametros='.urlencode(json_encode($parametros)));

        $this->assertEquals([1], $secciones());
    }

    private function contarSeccionesDelPdf()
    {
        $total = 0;
        View::composer('layouts.reportes.notas.pdfconsolidado.seccion', function () use (&$total) {
            $total++;
        });

        return function () use (&$total) {
            $this->assertResponseOk();
            return [$total];
        };
    }

    private function capturarPdf($vista)
    {
        View::composer($vista, function ($view) {
            $this->datosPdf = $view->getData();
        });
    }

    private function filtrosMatriculas($pagina)
    {
        return http_build_query(['ciclo' => Hashids::encode($this->ciclo), 'filtroreporte' => 2, 'ordenfiltro' => 1, 'page' => $pagina]);
    }

    private function filtrosTarjetas($pagina)
    {
        return http_build_query(['grado' => Hashids::encode($this->seccion->id), 'ficha' => 0, 'semestre' => 1, 'page' => $pagina]);
    }

    private function filtrosConsolidado($pagina)
    {
        return http_build_query([
            'ciclo' => Hashids::encode($this->seccion->ciclo_id),
            'grado' => Hashids::encode($this->seccion->id),
            'nivel' => 0, 'semestre' => 1, 'notas' => ['nota1'], 'page' => $pagina,
        ]);
    }

    private function parametrosWeb($pagina)
    {
        return [
            'ciclo' => Hashids::encode($this->seccion->ciclo_id),
            'grado' => Hashids::encode($this->seccion->id),
            'nivel' => 0, 'ficha' => 0, 'semestre' => 1, 'page' => $pagina, 'cursosOrdenados' => [],
        ];
    }

    private function alumnosEnPantalla()
    {
        $this->get('/reporte/reportenotasalumnosxbimestres?'.$this->filtrosTarjetas(1));
        $total = json_decode($this->response->getContent(), true)['records']['total'];
        $this->assertGreaterThan(0, $total);

        return $total;
    }

    private function seccionConNotas()
    {
        return DB::table('ciclo_grados as cg')
            ->join('ficha_inscripciones as fi', 'fi.ciclo_grado_id', '=', 'cg.id')
            ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
            ->where('cg.estado', 1)->where('fi.estado', 1)->whereNull('fi.deleted_at')
            ->groupBy('cg.id', 'cg.ciclo_id')
            ->havingRaw('count(distinct fi.id) <= 20')
            ->orderBy('cg.ciclo_id', 'desc')
            ->select('cg.id', 'cg.ciclo_id')
            ->first();
    }
}
