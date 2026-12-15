<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ReporteMatriculasPdfTest extends TestCase
{
    use DatabaseTransactions;

    private $numeros = [];

    public function setUp()
    {
        parent::setUp();
        $this->actingAs(User::where('role', 1)->first());
        View::composer('layouts.reportes.inscripciones.pdf.tabla', function ($vista) {
            $datos = $vista->getData();
            foreach (array_values($datos['inscripciones']) as $i => $fila) {
                $this->numeros[] = $datos['desde'] + $i;
            }
        });
    }

    public function testPdfDeUnCicloCompletoSeGeneraConTodasLasFichas()
    {
        $ciclo = DB::table('ciclos')->where('ciclo', 2026)->value('id');

        $this->get('/reporte/reportepdfinscripciones?' . $this->filtros(['ciclo' => Hashids::encode($ciclo)]));

        $this->assertPdfConFilas($this->fichasDelCiclo($ciclo));
    }

    public function testPdfSinFichasSeGeneraVacio()
    {
        $ciclo = DB::table('ciclos')->insertGetId(['ciclo' => 2099, 'activo' => 0]);

        $this->get('/reporte/reportepdfinscripciones?' . $this->filtros(['ciclo' => Hashids::encode($ciclo)]));

        $this->assertPdfConFilas(0);
    }

    /** @group lento */
    public function testPdfDeTodosLosCiclosSeGeneraConTodasLasFichas()
    {
        $this->get('/reporte/reportepdfinscripciones?' . $this->filtros([]));

        $this->assertPdfConFilas(DB::table('ficha_inscripciones')->whereNull('deleted_at')->count());
    }

    private function assertPdfConFilas($total)
    {
        $this->assertResponseOk();
        $this->assertStringStartsWith('%PDF', $this->response->getContent());
        $this->assertEquals($total > 0 ? range(1, $total) : [], $this->numeros);
    }

    private function fichasDelCiclo($ciclo)
    {
        return DB::table('ficha_inscripciones as fi')
            ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
            ->whereNull('fi.deleted_at')->whereNull('cg.deleted_at')
            ->where('cg.ciclo_id', $ciclo)->count();
    }

    private function filtros(array $filtros)
    {
        return http_build_query($filtros + ['filtroreporte' => 1, 'ordenfiltro' => 1]);
    }
}
