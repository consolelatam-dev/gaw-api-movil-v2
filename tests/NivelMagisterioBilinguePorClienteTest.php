<?php

use App\Http\Requests\CargosRequestStore;
use App\Http\Requests\CargosRequestUpdate;
use App\Http\Requests\GradosRequestStore;
use App\Http\Requests\GradosRequestUpdate;

/**
 * El nivel 12 solo existe para el cliente que lo tiene configurado (NIVEL_12.ESTABLECIMIENTO).
 */
class NivelMagisterioBilinguePorClienteTest extends TestCase
{
    const OPCION_NIVEL_12 = '<option value="12">Magisterio';

    /** Parámetros que las vistas leen siempre, en cualquier cliente. */
    private function iniciarCliente(array $propios)
    {
        session(['PARAMETROS' => collect(array_merge([
            'REPORTES_NOTAS_ORDENADOS_POR_CURSOS' => 'FALSE',
        ], $propios))]);
    }

    private function clienteConNivel12()
    {
        $this->iniciarCliente(['NIVEL_12.ESTABLECIMIENTO' => 'INSTITUTO NEXIA']);
    }

    private function clienteSinNivel12()
    {
        $this->iniciarCliente([]);
    }

    public function vistasConNiveles()
    {
        return [
            ['layouts.catalogos.cargos.add'],
            ['layouts.catalogos.cargos.edit'],
            ['layouts.catalogos.grados.add'],
            ['layouts.catalogos.grados.edit'],
            ['layouts.graficas.cuadrodehonor.index'],
            ['layouts.reportes.asistencias.index'],
            ['layouts.reportes.inscripciones.index'],
            ['layouts.reportes.notas.tabnotas'],
            ['layouts.reportes.notas.tabconsolidados'],
        ];
    }

    /** @dataProvider vistasConNiveles */
    public function testLaListaMuestraElNivel12SiElClienteLoTiene($vista)
    {
        $this->clienteConNivel12();

        $this->assertContains(self::OPCION_NIVEL_12, view($vista)->render());
    }

    /** @dataProvider vistasConNiveles */
    public function testLaListaOcultaElNivel12SiElClienteNoLoTiene($vista)
    {
        $this->clienteSinNivel12();

        $html = view($vista)->render();

        $this->assertNotContains(self::OPCION_NIVEL_12, $html);
        $this->assertContains('<option value="11">', $html);
    }

    public function testLosReportesDePagosRecibenSoloLosNivelesDelCliente()
    {
        $this->clienteSinNivel12();
        $this->assertContains('gradeLevels.slice(0, 11)', view('script')->render());

        $this->clienteConNivel12();
        $this->assertContains('gradeLevels.slice(0, 12)', view('script')->render());
    }

    public function reglasDeNivel()
    {
        return [
            'crear grado' => [GradosRequestStore::class, 'nivel', ['nivel' => 12]],
            'editar grado' => [GradosRequestUpdate::class, 'nivel', ['nivel' => 12]],
            'crear pago' => [CargosRequestStore::class, 'nivel_aplica.*', ['nivel_aplica' => [5, 12]]],
            'editar pago' => [CargosRequestUpdate::class, 'nivel_aplica', ['nivel_aplica' => 12]],
        ];
    }

    private function esValido($request, $campo, $datos)
    {
        return Validator::make($datos, [$campo => (new $request())->rules()[$campo]])->passes();
    }

    /** @dataProvider reglasDeNivel */
    public function testSePuedeGuardarElNivel12SiElClienteLoTiene($request, $campo, $datos)
    {
        $this->clienteConNivel12();

        $this->assertTrue($this->esValido($request, $campo, $datos));
    }

    /** @dataProvider reglasDeNivel */
    public function testNoSePuedeGuardarElNivel12SiElClienteNoLoTiene($request, $campo, $datos)
    {
        $this->clienteSinNivel12();

        $this->assertFalse($this->esValido($request, $campo, $datos));
    }
}
