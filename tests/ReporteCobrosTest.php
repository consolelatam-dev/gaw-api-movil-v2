<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CicloDePrueba.php';

class ReporteCobrosTest extends TestCase
{
    use DatabaseTransactions, CicloDePrueba;

    const URL = '/reporte/cobros-report';

    private $secretariaConCaja;
    private $adminConCaja;
    private $fichas;
    private $recibos = [];

    public function setUp()
    {
        parent::setUp();
        $this->crearCicloDePrueba();
        $this->fichas = DB::table('ficha_inscripciones')->whereIn('ciclo_grado_id', [$this->grado, $this->otroGrado])->orderBy('id')->get();
        $this->secretariaConCaja = User::where('role', 2)->whereHas('cajas_usuario')->orderBy('id')->first();
        $this->adminConCaja = User::where('role', 1)->whereHas('cajas_usuario')->orderBy('id')->first();
        $otraFicha = $this->fichas->last();
        $this->crearRecibo('T1', $this->ficha->id, $this->secretariaConCaja, '2099-01-15 08:00:00', 1, 100);
        $this->crearRecibo('T2', $this->fichas[1]->id, $this->adminConCaja, '2099-01-16 08:00:00', 1, 50);
        $this->crearRecibo('T3', $otraFicha->id, $this->secretariaConCaja, '2099-01-17 08:00:00', 0, 30);
        $this->crearRecibo('T4', $otraFicha->id, $this->adminConCaja, '2099-01-18 08:00:00', 1, 20);
        $this->actingAs(User::where('role', 1)->orderBy('id')->first());
    }

    public function combinaciones()
    {
        $casos = [];
        for ($i = 0; $i < 32; $i++) {
            $casos[] = [($i & 1) > 0, ($i & 2) > 0, ($i & 4) > 0, ($i & 8) > 0, ($i & 16) > 0];
        }
        return $casos;
    }

    /** @dataProvider combinaciones */
    public function testCualquierCombinacionDeFiltrosAplicaCadaFiltro($ciclo, $nivel, $grado, $estudiante, $cajero)
    {
        $filtros = [
            'ciclo' => $ciclo ? $this->hash($this->ciclo) : '0',
            'nivel' => $nivel ? $this->nivelDe($this->grado) : '0',
            'grado' => $grado ? $this->hash($this->grado) : '0',
            'student' => $estudiante ? $this->hash($this->ficha->id) : '0',
            'receiver' => $cajero ? $this->hash($this->secretariaConCaja->id) : '0',
        ];

        $esperados = array_keys(array_filter($this->recibos, function ($r) use ($ciclo, $nivel, $grado, $estudiante, $cajero) {
            return (!$ciclo || $r['ciclo'] == $this->ciclo)
                && (!$nivel || $r['nivel'] == $this->nivelDe($this->grado))
                && (!$grado || $r['grado'] == $this->grado)
                && (!$estudiante || $r['ficha'] == $this->ficha->id)
                && (!$cajero || $r['cajero'] == $this->secretariaConCaja->id);
        }));

        $this->assertEquals($esperados, $this->numeros($this->consultar($filtros)));
    }

    public function testTodosLosCiclosConUnNivelTraeSoloLosRecibosDeEseNivel()
    {
        $respuesta = $this->consultar(['nivel' => $this->nivelDe($this->otroGrado)]);

        $this->assertEquals(['T3', 'T4'], $this->numeros($respuesta));
    }

    public function testElTotalSumaSoloLosRecibosNoAnulados()
    {
        $respuesta = $this->consultar([]);

        $this->assertEquals(['T1', 'T2', 'T3', 'T4'], $this->numeros($respuesta));
        $this->assertEquals(4, $respuesta['records']['count_receipt']);
        $this->assertEquals('Q170.00', $this->sinEspacios($respuesta['records']['total']));
    }

    public function testOrdenDescendente()
    {
        $this->assertEquals(['T4', 'T3', 'T2', 'T1'], $this->numeros($this->consultar(['order' => 'DESC'])));
    }

    public function testFueraDelRangoDeFechasNoTraeNada()
    {
        $this->assertEquals([], $this->numeros($this->consultar(['start_date' => '01-02-2099', 'end_date' => '28-02-2099'])));
    }

    public function testSinCobrosAvisaQueNoHayRegistros()
    {
        $respuesta = $this->consultar(['start_date' => '01-02-2099', 'end_date' => '28-02-2099']);

        $this->assertFalse($respuesta['result']);
        $this->assertEquals('Sin registros', $respuesta['message']);
    }

    public function testElUltimoDiaDelRangoSeIncluye()
    {
        $this->assertEquals(['T1'], $this->numeros($this->consultar(['start_date' => '15-01-2099', 'end_date' => '15-01-2099'])));
    }

    public function testHaceMenosConsultasQueRecibosTieneElMes()
    {
        $consultas = 0;
        DB::listen(function () use (&$consultas) {
            $consultas++;
        });

        $respuesta = $this->consultar(['start_date' => '01-11-2026', 'end_date' => '30-11-2026']);

        $recibos = $respuesta['records']['count_receipt'];
        $this->assertGreaterThan(500, $recibos, 'Pocos recibos: el test no prueba un mes grande');
        $this->assertLessThan($recibos, $consultas);
    }

    public function testDevuelveLasColumnasQueUsaLaPantalla()
    {
        $recibo = $this->consultar([])['records']['receipts'][0];

        $this->assertEquals(['recibo', 'estudiante', 'grado', 'cajero', 'fecha', 'estado', 'total', 'cargos'], array_keys($recibo));
        $this->assertEquals('15-01-2099 08:00:00', $recibo['fecha']);
        $this->assertCount(1, $recibo['cargos']);
    }

    public function testLaSecretariaConCajaVeSoloSusCobrosAunqueElijaOtroCajero()
    {
        $this->actingAs($this->secretariaConCaja);

        $respuesta = $this->consultar(['receiver' => $this->hash($this->adminConCaja->id)]);

        $this->assertEquals(['T1', 'T3'], $this->numeros($respuesta));
    }

    public function testLaSecretariaConCajaPuedeFiltrarPorCiclo()
    {
        $this->actingAs($this->secretariaConCaja);

        $this->assertEquals(['T1', 'T3'], $this->numeros($this->consultar(['ciclo' => $this->hash($this->ciclo)])));
    }

    public function testElAsistenteNoVeCobrosNiRecibeUnError()
    {
        $this->actingAs(User::where('role', 7)->first());

        $this->assertSinCobrosVisibles($this->consultar([]));
    }

    public function testLaSecretariaSinCajaNoVeCobrosNiRecibeUnError()
    {
        $this->actingAs(User::where('role', 2)->doesntHave('cajas_usuario')->first());

        $this->assertSinCobrosVisibles($this->consultar([]));
    }

    private function assertSinCobrosVisibles($respuesta)
    {
        $this->assertResponseStatus(200);
        $this->assertEquals([], $respuesta['records']['receipts']);
    }

    private function crearRecibo($numero, $ficha, $cajero, $fecha, $estado, $monto)
    {
        $sesion = DB::table('caja_sesiones')->insertGetId(['caja_user_id' => $cajero->id, 'created_at' => $fecha]);
        $recibo = DB::table('recibos')->insertGetId([
            'ficha_inscripcion_id' => $ficha,
            'caja_sesion_id' => $sesion,
            'no_recibo' => $numero,
            'estado' => $estado,
            'created_at' => $fecha,
        ]);
        DB::table('recibo_detalles')->insert([
            'recibo_id' => $recibo,
            'ficha_inscripcion_cargo_id' => DB::table('recibo_detalles')->max('ficha_inscripcion_cargo_id'),
            'monto' => $monto,
            'cantidad' => 1,
            'created_at' => $fecha,
        ]);
        $cicloGrado = DB::table('ficha_inscripciones')->where('id', $ficha)->value('ciclo_grado_id');
        $this->recibos[$numero] = [
            'ficha' => $ficha,
            'grado' => $cicloGrado,
            'ciclo' => $this->ciclo,
            'nivel' => $this->nivelDe($cicloGrado),
            'cajero' => $cajero->id,
        ];
    }

    private function consultar(array $filtros)
    {
        $this->get(self::URL . '?' . http_build_query(array_merge([
            'order' => 'ASC',
            'start_date' => '01-01-2099',
            'end_date' => '31-01-2099',
            'ciclo' => '0',
            'nivel' => '0',
            'grado' => '0',
            'student' => '0',
            'receiver' => '0',
        ], $filtros)));

        return json_decode($this->response->getContent(), true);
    }

    private function numeros($respuesta)
    {
        $this->assertNotNull($respuesta, 'La respuesta no es JSON');
        return array_column($respuesta['records']['receipts'] ?? [], 'recibo');
    }

    private function sinEspacios($texto)
    {
        return preg_replace('/\s+/u', '', $texto);
    }

    private function hash($id)
    {
        return Hashids::encode($id);
    }
}
