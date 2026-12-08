<?php

use App\Establecimiento\TalonarioRecibos;
use App\Recibos;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class NumeracionRecibosTest extends TestCase
{
    use DatabaseTransactions;

    const DOCUMENTO_RECIBO = 1;
    const TALONARIO_PRUEBA = 'TALONARIO_TEST';
    const NIVEL_NEXIA = 12;
    const NIVEL_DIVERSIFICADO = 5;

    public function testElPrimerReciboDeUnTalonarioNuevoEsElUno()
    {
        $numero = Recibos::getDocumentNumber(self::DOCUMENTO_RECIBO, self::TALONARIO_PRUEBA);

        $this->assertEquals(1, $numero);
    }

    public function testElTalonarioSigueSuPropiaNumeracion()
    {
        $this->crearRecibo(1, self::TALONARIO_PRUEBA);

        $numero = Recibos::getDocumentNumber(self::DOCUMENTO_RECIBO, self::TALONARIO_PRUEBA);

        $this->assertEquals(2, $numero);
    }

    public function testLosRecibosDelTalonarioNoMuevenLaNumeracionGeneral()
    {
        session(['PARAMETROS' => collect(['NIVEL_12.TALONARIO_RECIBOS' => self::TALONARIO_PRUEBA])]);
        $siguienteGeneral = Recibos::getDocumentNumber(self::DOCUMENTO_RECIBO);
        $this->crearRecibo($siguienteGeneral + 500, self::TALONARIO_PRUEBA);

        $numero = Recibos::getDocumentNumber(self::DOCUMENTO_RECIBO);

        $this->assertEquals($siguienteGeneral, $numero);
    }

    public function testElNivelConTalonarioPropioLoUsa()
    {
        $parametros = ['NIVEL_12.TALONARIO_RECIBOS' => self::TALONARIO_PRUEBA];

        $talonario = TalonarioRecibos::delNivel($parametros, self::NIVEL_NEXIA);

        $this->assertEquals(self::TALONARIO_PRUEBA, $talonario);
    }

    public function testElNivelSinTalonarioUsaLaNumeracionGeneral()
    {
        $parametros = ['NIVEL_12.TALONARIO_RECIBOS' => self::TALONARIO_PRUEBA];

        $talonario = TalonarioRecibos::delNivel($parametros, self::NIVEL_DIVERSIFICADO);

        $this->assertNull($talonario);
    }

    public function testUnTalonarioVacioUsaLaNumeracionGeneral()
    {
        $parametros = ['NIVEL_12.TALONARIO_RECIBOS' => ''];

        $talonario = TalonarioRecibos::delNivel($parametros, self::NIVEL_NEXIA);

        $this->assertNull($talonario);
    }

    public function testSinTalonariosConfiguradosLaNumeracionNoUsaLaColumna()
    {
        session(['PARAMETROS' => collect(['ESTABLECIMIENTO' => 'OTRO COLEGIO'])]);
        DB::enableQueryLog();

        Recibos::getDocumentNumber(self::DOCUMENTO_RECIBO);

        $this->assertNotContains('talonario', DB::getQueryLog()[0]['query']);
    }

    public function testElReciboSinTalonarioNoGuardaLaColumna()
    {
        $this->assertEquals([], TalonarioRecibos::columna(null));
    }

    public function testElReciboConTalonarioLoGuarda()
    {
        $this->assertEquals(['talonario' => 'NEXIA'], TalonarioRecibos::columna('NEXIA'));
    }

    private function crearRecibo($numero, $talonario)
    {
        $existente = Recibos::first();

        Recibos::create([
            'ficha_inscripcion_id' => $existente->ficha_inscripcion_id,
            'caja_sesion_id' => $existente->caja_sesion_id,
            'id_documento' => self::DOCUMENTO_RECIBO,
            'no_recibo' => $numero,
            'talonario' => $talonario,
        ]);
    }
}
