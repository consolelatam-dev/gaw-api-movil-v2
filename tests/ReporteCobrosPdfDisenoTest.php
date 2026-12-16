<?php

class ReporteCobrosPdfDisenoTest extends TestCase
{
    public function testCadaReciboOcupaUnaSolaFila()
    {
        $html = $this->tabla([$this->recibo(), $this->recibo(['recibo' => '102'])]);

        $this->assertEquals(2, substr_count($html, '<tr'));
    }

    public function testLosMontosQuedanEnElMismoRenglonQueSuCargo()
    {
        $celdas = $this->celdas($this->tabla([$this->recibo()]));

        $this->assertEquals(['Enero', 'Febrero', 'Total'], $celdas[2]);
        $this->assertEquals(['1', '2'], $celdas[3]);
        $this->assertEquals(['Q 200.00', 'Q 150.00'], $celdas[4]);
        $this->assertEquals(['', 'Q 25.00'], $celdas[5]);
        $this->assertEquals(['Q 200.00', 'Q 325.00', 'Q 525.00'], $celdas[6]);
    }

    public function testUnCargoLargoSaleCompletoYReservaSusRenglonesEnLosMontos()
    {
        $recibo = $this->recibo();
        $recibo['cargos'][0]['cargo_completo'] = 'Resto de mensualidad julio1 fin de semana';

        $celdas = $this->celdas($this->tabla([$recibo]));

        $this->assertEquals(['Resto de mensualidad julio1', 'fin de semana', 'Febrero', 'Total'], $celdas[2]);
        $this->assertEquals(['1', '', '2'], $celdas[3]);
        $this->assertEquals(['Q 200.00', '', 'Q 150.00'], $celdas[4]);
        $this->assertEquals(['', '', 'Q 25.00'], $celdas[5]);
        $this->assertEquals(['Q 200.00', '', 'Q 325.00', 'Q 525.00'], $celdas[6]);
    }

    public function testElTotalGeneralVaEnLaMismaTablaQueElUltimoRecibo()
    {
        $html = view('layouts.reportes.recibos.pdf.tabla', [
            'recibos' => [$this->recibo()], 'inicio' => 0, 'total' => 'Q 900.00',
        ])->render();

        $this->assertEquals(1, substr_count($html, '<table'));
        $this->assertContains('page-break-inside: avoid', $html);
        $this->assertContains('Q 900.00', $html);
    }

    public function testLasTablasNoRepitenElEncabezadoDeColumnas()
    {
        $this->assertNotContains('<th', $this->tabla([$this->recibo()]));
    }

    public function testReciboAnuladoMuestraElTotalEnNegativo()
    {
        $celdas = $this->celdas($this->tabla([$this->recibo(['estado' => 0])]));

        $this->assertEquals('-Q 525.00', end($celdas[6]));
        $this->assertEquals(['ANULADO', 'Caja1'], $celdas[7]);
    }

    public function testReciboSinCargosNoMuestraTotal()
    {
        $celdas = $this->celdas($this->tabla([$this->recibo(['cargos' => []])]));

        $this->assertEquals([''], $celdas[2]);
        $this->assertEquals([''], $celdas[6]);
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
        $records = ['count_receipt' => 7, 'total' => 'Q 900.00', 'user_request' => 'Admin1', 'date_request' => '16-12-2026 10:00:00'];

        $html = view('layouts.reportes.recibos.pdf.encabezado', compact('records'))->render();

        $datos = ['Colegio Prueba', 'Zona 1', 'Directora Prueba', 'prueba@local.test', '5555', 'local.test',
            'assets/css/pdf/logo.png', 'generado desde Sistema Prueba', '7', 'Q 900.00', 'Admin1', '16-12-2026 10:00:00'];
        $faltan = array_filter($datos, function ($dato) use ($html) {
            return strpos($html, $dato) === false;
        });
        $this->assertEquals([], $faltan);
    }

    private function tabla($recibos)
    {
        return view('layouts.reportes.recibos.pdf.tabla', ['recibos' => $recibos, 'inicio' => 0])->render();
    }

    private function celdas($html)
    {
        preg_match('/<tr[^>]*>(.*?)<\/tr>/s', $html, $fila);
        preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $fila[1], $celdas);

        return array_map(function ($celda) {
            $sinUltimoSalto = preg_replace('/<br>\s*$/', '', $celda);
            return array_map(function ($renglon) {
                return trim(str_replace('&nbsp;', '', strip_tags($renglon)));
            }, explode('<br>', $sinUltimoSalto));
        }, $celdas[1]);
    }

    private function recibo($cambios = [])
    {
        return $cambios + [
            'recibo' => '101',
            'estudiante' => 'Alumno Prueba',
            'grado' => 'Primero A',
            'cajero' => 'Caja1',
            'fecha' => '16-12-2026 09:00:00',
            'estado' => 1,
            'total' => 'Q 525.00',
            'cargos' => [
                ['cargo_completo' => 'Enero', 'cantidad' => 1, 'monto' => 'Q 200.00', 'mora_aplicada' => 0, 'monto_mora' => 'Q 0.00', 'subtotal' => 'Q 200.00'],
                ['cargo_completo' => 'Febrero', 'cantidad' => 2, 'monto' => 'Q 150.00', 'mora_aplicada' => 1, 'monto_mora' => 'Q 25.00', 'subtotal' => 'Q 325.00'],
            ],
        ];
    }
}
