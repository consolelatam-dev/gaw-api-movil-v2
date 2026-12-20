<?php

use App\User;

class ReporteSolvenciasPdfTest extends TestCase
{
    const CARTA = [612, 792];
    const MEDIA_CARTA = [612, 396.85];
    const TEXTOS_LARGOS = [
        'nombre_estudiante' => 'Maximiliano Alessandro Hernández Villavicencio de la Santísima Trinidad',
        'grado' => 'Quinto Bachillerato en Ciencias y Letras con Orientación en Computación A Diversificado por madurez fin de semana',
    ];

    private $solvencias = [];

    public function setUp()
    {
        parent::setUp();
        $this->actingAs(User::where('role', 1)->first());
        View::composer('layouts.gestion.solvencia.pdf.solvencia', function ($vista) {
            $this->solvencias[] = $vista->getData()['solvencia']['carnet'];
        });
    }

    public function testMultipleSaleEnCartaConCuatroPorHoja()
    {
        $this->pedirPdf('MULTIPLE', 9);

        $this->assertPdf(3, self::CARTA);
        $this->assertCount(9, $this->solvencias);
    }

    public function testMultipleConHojaCompletaNoDejaUnaHojaVacia()
    {
        $this->pedirPdf('MULTIPLE', 4);

        $this->assertPdf(1, self::CARTA);
    }

    public function testMultipleConNombresLargosMantieneCuatroPorHoja()
    {
        $this->pedirPdf('MULTIPLE', 8, self::TEXTOS_LARGOS);

        $this->assertPdf(2, self::CARTA);
    }

    public function testIndividualConNombresLargosMantieneUnaPorHoja()
    {
        $this->pedirPdf('INDIVIDUAL', 2, self::TEXTOS_LARGOS);

        $this->assertPdf(2, self::MEDIA_CARTA);
    }

    public function testIndividualSaleEnMediaCartaConUnaPorHoja()
    {
        $this->pedirPdf('INDIVIDUAL', 3);

        $this->assertPdf(3, self::MEDIA_CARTA);
        $this->assertCount(3, $this->solvencias);
    }

    public function testSinFormatoConfiguradoUsaElIndividual()
    {
        $this->pedirPdf(null, 2);

        $this->assertPdf(2, self::MEDIA_CARTA);
    }

    public function testSinSolvenciasRespondeError()
    {
        $this->pedirPdf('MULTIPLE', 0);

        $this->assertResponseStatus(400);
        $this->seeJson(['error' => 'No hay datos para generar el PDF']);
    }

    private function pedirPdf($formato, $cantidad, $cambios = [])
    {
        $solvencias = array_map(function ($numero) use ($cambios) {
            return $cambios + [
                'nombre_mes_solvencia' => 'Octubre', 'nombre_estudiante' => 'Alumno de Prueba',
                'grado' => 'Grado de Prueba', 'carnet' => 'C-' . $numero, 'esta_solvente' => true,
            ];
        }, $cantidad > 0 ? range(1, $cantidad) : []);

        $this->withSession(['PARAMETROS' => ['ESTABLECIMIENTO' => 'Colegio Prueba', 'FORMATO_SOLVENCIA' => $formato]]);
        $this->post('/reporte/reportepdfsolvenciasestudiantes', ['solvencias' => json_encode($solvencias)]);
    }

    private function assertPdf($hojas, $medida)
    {
        $this->assertResponseOk();
        $pdf = $this->response->getContent();
        $this->assertTrue(strpos($pdf, '%PDF') === 0);
        $this->assertEquals($hojas, preg_match_all('/\/Type \/Page\b(?!s)/', $pdf));
        preg_match('/\/MediaBox \[0 0 (\S+) (\S+)\]/', $pdf, $encontrada);
        $this->assertEquals($medida, [(float) $encontrada[1], (float) $encontrada[2]]);
    }
}
