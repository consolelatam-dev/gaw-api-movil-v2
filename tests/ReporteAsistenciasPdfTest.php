<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ReporteAsistenciasPdfTest extends TestCase
{
    use DatabaseTransactions;

    const ASISTENCIAS_DE_UN_GRADO_EN_UN_ANIO = 2500;

    private $numeros = [];
    private $periodo;
    private $ficha;

    public function setUp()
    {
        parent::setUp();
        $this->actingAs(User::where('role', 1)->first());
        $this->ficha = DB::table('ficha_inscripciones')->whereNull('deleted_at')->orderBy('id')->first();
        View::composer('layouts.reportes.asistencias.pdf.tabla', function ($vista) {
            $datos = $vista->getData();
            foreach (array_values($datos['asistencias']) as $i => $fila) {
                $this->numeros[] = $datos['desde'] + $i;
            }
        });
        View::composer('layouts.reportes.asistencias.pdf.encabezado', function ($vista) {
            $this->periodo = $vista->getData()['periodo'];
        });
    }

    public function testPdfDeUnGradoTodoElAnioSeGeneraCompleto()
    {
        $this->crearAsistencias(self::ASISTENCIAS_DE_UN_GRADO_EN_UN_ANIO);

        $this->pedirPdf('01/01/2099', '31/12/2099');

        $this->assertPdfConFilas(self::ASISTENCIAS_DE_UN_GRADO_EN_UN_ANIO);
        $this->assertEquals('01/01/2099 al 31/12/2099', $this->periodo);
    }

    public function testPeriodoDeUnSoloDiaMuestraUnaFecha()
    {
        $this->pedirPdf('10/01/2099', '10/01/2099');

        $this->assertPdfConFilas(0);
        $this->assertEquals('10/01/2099', $this->periodo);
    }

    public function testPdfSinFechasSeGeneraVacio()
    {
        $this->pedirPdf('', '');

        $this->assertPdfConFilas(0);
        $this->assertEquals('Sin fechas', $this->periodo);
    }

    private function crearAsistencias($cantidad)
    {
        $fila = ['ficha_inscripcion_id' => $this->ficha->id, 'estado' => 1, 'fechahora' => '2099-03-10 07:00:00'];
        foreach (array_chunk(array_fill(0, $cantidad, $fila), 500) as $filas) {
            DB::table('asistencias')->insert($filas);
        }
    }

    private function pedirPdf($inicio, $fin)
    {
        $this->get('/reporte/reportepdfasistencias?' . http_build_query([
            'tipo_consulta' => 1, 'estado' => 1, 'ficha' => Hashids::encode($this->ficha->id),
            'fecha_inicio' => $inicio, 'fecha_fin' => $fin,
        ]));
    }

    private function assertPdfConFilas($total)
    {
        $this->assertResponseOk();
        $this->assertStringStartsWith('%PDF', $this->response->getContent());
        $this->assertEquals($total > 0 ? range(1, $total) : [], $this->numeros);
    }
}
