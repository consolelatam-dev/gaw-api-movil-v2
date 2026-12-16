<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ReporteCobrosPdfTest extends TestCase
{
    use DatabaseTransactions;

    private $recibos = [];
    private $cargos = [];

    public function setUp()
    {
        parent::setUp();
        $this->actingAs(User::where('role', 1)->first());
        View::composer('layouts.reportes.recibos.pdf.tabla', function ($vista) {
            $this->recibos = array_merge($this->recibos, array_column($vista->getData()['recibos'], 'recibo'));
            foreach ($vista->getData()['recibos'] as $recibo) {
                $this->cargos = array_merge($this->cargos, array_column($recibo['cargos'], 'cargo_completo'));
            }
        });
    }

    public function testPdfDeUnMesCompletoSeGeneraConTodosLosRecibos()
    {
        $esperados = DB::table('recibos')->whereNull('deleted_at')
            ->whereBetween('created_at', ['2026-11-01 00:00:00', '2026-11-30 23:59:59'])
            ->orderBy('created_at')->pluck('no_recibo')->all();
        $this->assertGreaterThan(500, count($esperados), 'Pocos recibos: el test no prueba un mes grande');

        $this->pedirPdf('01-11-2026', '30-11-2026');

        $this->assertPdf();
        $this->assertEquals($esperados, $this->recibos);
    }

    public function testLosCargosSalenConElNombreCompleto()
    {
        $this->pedirPdf('03-11-2026', '03-11-2026');

        $this->assertContains('Resto de mensualidad julio1 fin de semana', $this->cargos);
    }

    public function testPdfSinRecibosSeGeneraVacio()
    {
        $this->pedirPdf('01-01-2099', '31-01-2099');

        $this->assertPdf();
        $this->assertEquals([], $this->recibos);
    }

    private function pedirPdf($inicio, $fin)
    {
        $ruta = app('url')->action('ReportesCobrosController@cobrosExportPdf', [], false);
        $this->get($ruta . '?' . http_build_query(['start_date' => $inicio, 'end_date' => $fin, 'order' => 'ASC']));
    }

    private function assertPdf()
    {
        $this->assertResponseOk();
        $this->assertStringStartsWith('%PDF', $this->response->getContent());
    }
}
