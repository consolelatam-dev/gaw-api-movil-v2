<?php

use App\CicloGrados;
use App\Ciclos;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CicloGradosOrdenTest extends TestCase
{
    use DatabaseTransactions;

    const PRIMERO_BASICO = 7;
    const SEGUNDO_BASICO = 8;
    const NIVEL_BASICO = 3;
    const SECCION_A = 1;
    const SECCION_B = 2;

    private $ciclo;

    public function setUp()
    {
        parent::setUp();

        $this->ciclo = Ciclos::create(['ciclo' => 2099]);
        $this->crearGrado(self::SEGUNDO_BASICO, self::SECCION_A);
        $this->crearGrado(self::PRIMERO_BASICO, self::SECCION_B);
        $this->crearGrado(self::PRIMERO_BASICO, self::SECCION_A);
    }

    public function testGradosDelCicloSalenOrdenadosPorGradoYSeccion()
    {
        $this->conParametroDeOrden('TRUE');

        $grados = CicloGrados::groupByCiclo($this->ciclo->id);

        $this->assertEquals($this->ordenEsperado(), $grados->pluck('name')->all());
    }

    public function testGradosDelCicloYNivelSalenOrdenadosPorGradoYSeccion()
    {
        $this->conParametroDeOrden('TRUE');

        $grados = CicloGrados::groupByCicloAndNivel($this->ciclo->id, self::NIVEL_BASICO);

        $this->assertEquals($this->ordenEsperado(), $grados->pluck('name')->all());
    }

    public function testSinElParametroLosGradosSalenEnOrdenDeCreacion()
    {
        session(['PARAMETROS' => collect()]);

        $grados = CicloGrados::groupByCiclo($this->ciclo->id);

        $this->assertEquals($this->ordenDeCreacion(), $grados->pluck('name')->all());
    }

    public function testConElParametroEnFalseLosGradosSalenEnOrdenDeCreacion()
    {
        $this->conParametroDeOrden('FALSE');

        $grados = CicloGrados::groupByCiclo($this->ciclo->id);

        $this->assertEquals($this->ordenDeCreacion(), $grados->pluck('name')->all());
    }

    private function conParametroDeOrden($valor)
    {
        session(['PARAMETROS' => collect(['REPORTES_GRADOS_ORDENADOS_POR_NIVEL' => $valor])]);
    }

    private function crearGrado($gradoId, $seccionId)
    {
        CicloGrados::create([
            'ciclo_id' => $this->ciclo->id,
            'grado_id' => $gradoId,
            'seccion_id' => $seccionId,
            'estado' => 1,
        ]);
    }

    private function ordenEsperado()
    {
        return [
            $this->nombreCompleto(self::PRIMERO_BASICO, 'A'),
            $this->nombreCompleto(self::PRIMERO_BASICO, 'B'),
            $this->nombreCompleto(self::SEGUNDO_BASICO, 'A'),
        ];
    }

    private function ordenDeCreacion()
    {
        return [
            $this->nombreCompleto(self::SEGUNDO_BASICO, 'A'),
            $this->nombreCompleto(self::PRIMERO_BASICO, 'B'),
            $this->nombreCompleto(self::PRIMERO_BASICO, 'A'),
        ];
    }

    private function nombreCompleto($gradoId, $letra)
    {
        $grado = \App\Grados::find($gradoId);

        return $grado->nombre . " " . $letra . " " . $grado->descripcion_nivel . " 2099";
    }
}
