<?php

use App\Grados;
use App\Http\Controllers\CargosController;
use App\Http\Controllers\CicloGradoCargosController;
use App\Http\Requests\CargosRequestUpdate;
use App\Http\Requests\GradosRequestStore;
use App\Http\Requests\GradosRequestUpdate;

class NivelesGradoTest extends TestCase
{
    const NIVEL_MAGISTERIO_BILINGUE = 12;
    const NOMBRE_NIVEL = 'Magisterio Bilingüe Jornada Doble';

    public function setUp()
    {
        parent::setUp();
        session(['PARAMETROS' => collect(['NIVEL_12.ESTABLECIMIENTO' => 'INSTITUTO NEXIA'])]);
    }

    public function testElGradoMuestraElNombreDelNivelMagisterioBilingue()
    {
        $grado = new Grados();
        $grado->nivel = self::NIVEL_MAGISTERIO_BILINGUE;

        $nombre = $grado->descripcion_nivel;

        $this->assertEquals(self::NOMBRE_NIVEL, $nombre);
    }

    public function testLosPagosMuestranElNombreDelNivelMagisterioBilingue()
    {
        $controller = new CargosController();

        $nombre = $controller->ConvertirNiveles(self::NIVEL_MAGISTERIO_BILINGUE);

        $this->assertEquals(self::NOMBRE_NIVEL, $nombre);
    }

    public function testLosCargosPorGradoMuestranElNombreDelNivelMagisterioBilingue()
    {
        $controller = new CicloGradoCargosController();

        $nombre = $controller->ConvertirNiveles(self::NIVEL_MAGISTERIO_BILINGUE);

        $this->assertEquals(self::NOMBRE_NIVEL, $nombre);
    }

    public function testSePuedeCrearUnGradoDelNivelMagisterioBilingue()
    {
        $regla = (new GradosRequestStore())->rules()['nivel'];

        $validacion = Validator::make(['nivel' => self::NIVEL_MAGISTERIO_BILINGUE], ['nivel' => $regla]);

        $this->assertTrue($validacion->passes());
    }

    public function testSePuedeEditarUnGradoAlNivelMagisterioBilingue()
    {
        $regla = (new GradosRequestUpdate())->rules()['nivel'];

        $validacion = Validator::make(['nivel' => self::NIVEL_MAGISTERIO_BILINGUE], ['nivel' => $regla]);

        $this->assertTrue($validacion->passes());
    }

    public function testSePuedeEditarUnPagoAlNivelMagisterioBilingue()
    {
        $regla = (new CargosRequestUpdate())->rules()['nivel_aplica'];
        $datos = ['nivel_aplica' => self::NIVEL_MAGISTERIO_BILINGUE, 'es_cargo' => 1];

        $validacion = Validator::make($datos, ['nivel_aplica' => $regla]);

        $this->assertTrue($validacion->passes());
    }

    public function testUnNivelQueNoExisteSigueRechazado()
    {
        $regla = (new GradosRequestStore())->rules()['nivel'];

        $validacion = Validator::make(['nivel' => 13], ['nivel' => $regla]);

        $this->assertFalse($validacion->passes());
    }
}
