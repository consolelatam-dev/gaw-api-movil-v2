<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Facade;

require_once __DIR__ . '/ExportacionesFalsas.php';

class ReporteAsistenciasArchivosTest extends TestCase
{
    use DatabaseTransactions;

    const ESTUDIANTES = 1;
    const PERSONAL = 2;
    const FALTAN_FECHAS = 'Debe elegir la fecha de inicio y la fecha de fin.';

    public function setUp()
    {
        parent::setUp();
        $this->actingAs(User::where('role', 1)->first());
        $this->app->instance('excel', new ExcelFalso());
        Facade::clearResolvedInstance('excel');
        $this->app->instance('dompdf.wrapper', new PdfFalso());
    }

    public function testPdfDeEstudiantesMuestraCarnetYNombre()
    {
        $html = $this->vista('pdfreporte', self::ESTUDIANTES);

        $this->assertContains('C-0001', $html);
        $this->assertContains('Alumno de Prueba', $html);
    }

    public function testPdfDePersonalMuestraElNombreDelUsuario()
    {
        $html = $this->vista('pdfreporte', self::PERSONAL);

        $this->assertContains('C-0001', $html);
        $this->assertContains('Usuario de Prueba', $html);
    }

    public function testExcelDeEstudiantesMuestraCarnetYNombre()
    {
        $html = $this->vista('excelreporte', self::ESTUDIANTES);

        $this->assertContains('C-0001', $html);
        $this->assertContains('Alumno de Prueba', $html);
    }

    public function testExcelDePersonalMuestraElCarnetDeCadaUsuario()
    {
        $html = $this->vista('excelreporte', self::PERSONAL);

        $this->assertContains('C-0001', $html);
        $this->assertContains('Usuario de Prueba', $html);
        $this->assertNotContains('875454', $html);
    }

    public function testConsultarSinFechasAvisaQueFaltan()
    {
        foreach ([self::ESTUDIANTES, self::PERSONAL] as $tipo) {
            $this->get('/reporte/reporteasistencias?' . $this->sinFechas($tipo));

            $this->assertResponseOk();
            $this->seeJson(['result' => false, 'message' => self::FALTAN_FECHAS]);
        }
    }

    public function testExcelSinFechasNoFalla()
    {
        $this->get('/reporte/reporteexcelasistencias?' . $this->sinFechas(self::PERSONAL));

        $this->assertResponseOk();
    }

    public function testPdfSinFechasNoFalla()
    {
        $this->get('/reporte/reportepdfasistencias?' . $this->sinFechas(self::PERSONAL));

        $this->assertResponseOk();
    }

    private function vista($nombre, $tipo)
    {
        $fila = (object) [
            'carnet' => 'C-0001',
            'estudiante' => 'Alumno de Prueba',
            'usuario' => 'Usuario de Prueba',
            'grado' => 'Grado de Prueba',
            'estado' => 1,
            'fecha' => '10/01/2099 07:00:00',
        ];
        if ($tipo == self::PERSONAL) {
            unset($fila->estudiante);
        } else {
            unset($fila->usuario);
        }

        return view('layouts.reportes.asistencias.' . $nombre, ['asistencias' => [$fila], 'tipo_consulta' => $tipo])->render();
    }

    private function sinFechas($tipo)
    {
        return http_build_query(['tipo_consulta' => $tipo, 'fecha_inicio' => '', 'fecha_fin' => '', 'estado' => 1]);
    }
}
