<?php

use App\Establecimiento\ParametrosPorNivel;

class ParametrosPorNivelTest extends TestCase
{
    const NIVEL_NEXIA = 12;
    const OTRO_NIVEL = 3;

    private function parametros()
    {
        return collect([
            'ESTABLECIMIENTO' => 'LICEO SIGLO 21',
            'LOGO' => 'assets/css/pdf/siglo21.jpg',
            'DIRECCION' => '1ra. Calle',
            'NIVEL_12.ESTABLECIMIENTO' => 'INSTITUTO NEXIA',
            'NIVEL_12.LOGO' => 'assets/css/pdf/nexia.png',
        ]);
    }

    public function testElNivelConParametrosPropiosUsaSuNombreYLogo()
    {
        $resultado = ParametrosPorNivel::aplicar($this->parametros(), self::NIVEL_NEXIA);

        $this->assertEquals('INSTITUTO NEXIA', $resultado['ESTABLECIMIENTO']);
        $this->assertEquals('assets/css/pdf/nexia.png', $resultado['LOGO']);
    }

    public function testLoQueElNivelNoDefineSeTomaDelEstablecimientoGeneral()
    {
        $resultado = ParametrosPorNivel::aplicar($this->parametros(), self::NIVEL_NEXIA);

        $this->assertEquals('1ra. Calle', $resultado['DIRECCION']);
    }

    public function testOtroNivelSigueConLosDatosGenerales()
    {
        $resultado = ParametrosPorNivel::aplicar($this->parametros(), self::OTRO_NIVEL);

        $this->assertEquals('LICEO SIGLO 21', $resultado['ESTABLECIMIENTO']);
        $this->assertEquals('assets/css/pdf/siglo21.jpg', $resultado['LOGO']);
    }

    public function testNoModificaLosParametrosOriginales()
    {
        $parametros = $this->parametros();

        ParametrosPorNivel::aplicar($parametros, self::NIVEL_NEXIA);

        $this->assertEquals('LICEO SIGLO 21', $parametros['ESTABLECIMIENTO']);
    }

    public function testSinParametrosDevuelveUnaListaVacia()
    {
        $resultado = ParametrosPorNivel::aplicar(null, self::NIVEL_NEXIA);

        $this->assertCount(0, $resultado);
    }
}
