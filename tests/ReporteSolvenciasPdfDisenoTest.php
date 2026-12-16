<?php

use App\User;

class ReporteSolvenciasPdfDisenoTest extends TestCase
{
    public function setUp()
    {
        parent::setUp();
        $usuario = new User();
        $usuario->first_name = 'Secretaria';
        $usuario->last_name = 'Prueba';
        $this->actingAs($usuario);
        $this->withSession(['PARAMETROS' => ['ESTABLECIMIENTO' => 'Colegio Prueba']]);
    }

    public function testMuestraTodosLosDatosDeLaSolvencia()
    {
        $html = $this->solvencia();

        $datos = ['Colegio Prueba', 'Octubre', 'Alumno de Prueba', 'Grado de Prueba', 'C-0001', 'Secretaria Prueba', date('Y-m-d')];
        $faltan = array_filter($datos, function ($dato) use ($html) {
            return strpos($html, $dato) === false;
        });
        $this->assertEquals([], $faltan);
    }

    public function testSolventeSaleEnVerde()
    {
        $html = $this->solvencia(['esta_solvente' => true]);

        $this->assertContains('class="estado solvente">SOLVENTE<', $html);
    }

    public function testNoSolventeSaleEnRojo()
    {
        $html = $this->solvencia(['esta_solvente' => false]);

        $this->assertContains('class="estado no-solvente">NO SOLVENTE<', $html);
    }

    public function testSinElDatoDeSolvenciaSaleSolvente()
    {
        $html = $this->solvencia(['esta_solvente' => null]);

        $this->assertContains('>SOLVENTE<', $html);
    }

    public function testLaFranjaUsaElAzulElegido()
    {
        $html = view('layouts.gestion.solvencia.pdf.encabezado', ['escala' => 1])->render();

        $this->assertContains('.franja { background-color: #2f75b5; color: #ffffff;', $html);
    }

    private function solvencia($cambios = [])
    {
        return view('layouts.gestion.solvencia.pdf.solvencia', ['solvencia' => $cambios + [
            'nombre_mes_solvencia' => 'Octubre', 'nombre_estudiante' => 'Alumno de Prueba',
            'grado' => 'Grado de Prueba', 'carnet' => 'C-0001', 'esta_solvente' => true,
        ]])->render();
    }
}
