<?php

use App\Impl\ReciboFelImpl;
use App\Recibos;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Anular devuelve el dinero al saldo del cargo y lo resta de la caja, una sola vez. */
class AnularReciboTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    const ANULADO = 0;
    const ABONO = 4;

    private $cargo;
    private $sesion;

    public function testAnularDevuelveElAbonoAlSaldoYLoRestaDeLaCaja()
    {
        $respuesta = $this->anular($this->reciboDeUnAbono());

        $this->assertTrue($respuesta['result'], $respuesta['message']);
        $this->comprobarAnuladoUnaVez();
    }

    public function testAnularDosVecesNoCambiaNadaLaSegunda()
    {
        $recibo = $this->reciboDeUnAbono();
        $this->anular($recibo);

        $respuesta = $this->anular($recibo);

        $this->comprobarAnuladoUnaVez();
        $this->assertFalse($respuesta['result']);
        $this->assertEquals('El recibo #77 ya estaba anulado.', $respuesta['message']);
    }

    /** La SAT es falsa: la de verdad no se llama nunca desde una prueba. */
    public function testUnReciboYaAnuladoNoVuelveALaSat()
    {
        $sat = new SatFalsa();
        $this->app->instance(ReciboFelImpl::class, $sat);
        $recibo = $this->reciboDeUnAbono();

        $this->anular($recibo, 'TRUE');
        $this->anular($recibo, 'TRUE');

        $this->assertEquals(1, $sat->anulaciones);
        $this->comprobarAnuladoUnaVez();
    }

    public function testSiLaSatRechazaNoCambiaNadaYSePuedeReintentar()
    {
        $sat = new SatFalsa();
        $sat->acepta = false;
        $this->app->instance(ReciboFelImpl::class, $sat);
        $recibo = $this->reciboDeUnAbono();

        $this->assertFalse($this->anular($recibo, 'TRUE')['result']);
        $this->assertEquals(1, DB::table('recibos')->where('id', $recibo)->value('estado'));
        $this->assertEquals(195, DB::table('ficha_inscripcion_cargos')->where('id', $this->cargo)->value('monto'));

        $sat->acepta = true;
        $this->assertTrue($this->anular($recibo, 'TRUE')['result']);
        $this->comprobarAnuladoUnaVez();
        $guardado = DB::table('recibos')->find($recibo);
        $this->assertEquals(['Recibo anulado', '<falso/>'], [$guardado->motivo_anulacion, $guardado->xml_anulacion]);
        $this->assertNotNull($guardado->fecha_anulacion);
    }

    /** Una transacción abierta mientras la SAT responde deja esperando a los cobros. */
    public function testMientrasLaSatRespondeNoHayTransaccionAbierta()
    {
        $sat = new SatFalsa();
        $durante = null;
        $sat->mientras = function () use (&$durante) {
            $durante = DB::transactionLevel();
        };
        $this->app->instance(ReciboFelImpl::class, $sat);
        $recibo = $this->reciboDeUnAbono();
        $deLaPrueba = DB::transactionLevel();

        $this->anular($recibo, 'TRUE');

        $this->assertSame($deLaPrueba, $durante);
        $this->comprobarAnuladoUnaVez();
    }

    public function testSiOtroPedidoTieneElReciboAvisaYNoLlamaALaSat()
    {
        $sat = new SatFalsa();
        $this->app->instance(ReciboFelImpl::class, $sat);
        $recibo = $this->reciboDeUnAbono();
        $base = config('database.connections.mysql');
        $otra = new PDO("mysql:host={$base['host']};port={$base['port']};dbname={$base['database']}", $base['username'], $base['password']);
        $otra->query("select get_lock('recibo-" . DB::getDatabaseName() . "-$recibo', 0)")->fetchColumn();

        $respuesta = $this->anular($recibo, 'TRUE');

        $this->assertEquals(0, $sat->anulaciones);
        $this->assertFalse($respuesta['result']);
        $this->assertEquals('El recibo se está procesando en otro lugar. Espera un momento y revisa la lista.', $respuesta['message']);

        $otra = null; // Al cerrarse la conexión se suelta el turno
        $this->assertTrue($this->anular($recibo, 'TRUE')['result']);
    }

    /** Un cargo de 295 con un abono de 100: quedan 195 por pagar, y 100 en la caja. */
    private function reciboDeUnAbono()
    {
        list(, , $ficha) = $this->familia();
        $cajero = $this->crearPersona('Caja', 1);
        DB::table('cajas')->insert(['user_id' => $cajero, 'autorizado_por' => $cajero, 'codigo' => 'P1', 'clave' => 'x', 'estado' => 1]);
        $this->sesion = DB::table('caja_sesiones')->insertGetId(['caja_user_id' => $cajero, 'efectivo_cerro' => 100, 'estado' => 2]);
        $inscripcion = DB::table('cargos')->insertGetId(['descripcion' => 'Inscripción', 'monto' => 295, 'tipo_cargo' => 2]);
        $this->cargo = DB::table('ficha_inscripcion_cargos')->insertGetId([
            'ficha_inscripcion_id' => $ficha, 'cargo_id' => $inscripcion, 'monto' => 195, 'estado' => self::ABONO,
        ]);
        $recibo = DB::table('recibos')->insertGetId([
            'ficha_inscripcion_id' => $ficha, 'caja_sesion_id' => $this->sesion, 'no_recibo' => '77', 'estado' => 1,
        ]);
        DB::table('recibo_detalles')->insert([
            'recibo_id' => $recibo, 'ficha_inscripcion_cargo_id' => $this->cargo, 'monto' => 100, 'cantidad' => 1,
        ]);

        return $recibo;
    }

    private function comprobarAnuladoUnaVez()
    {
        $this->assertEquals(295, DB::table('ficha_inscripcion_cargos')->where('id', $this->cargo)->value('monto'), 'saldo del cargo');
        $this->assertEquals(0, DB::table('caja_sesiones')->where('id', $this->sesion)->value('efectivo_cerro'), 'efectivo de la caja');
        $this->assertEquals(self::ANULADO, DB::table('recibos')->where('caja_sesion_id', $this->sesion)->value('estado'));
    }

    private function anular($recibo, $fel = 'FALSE')
    {
        $this->comoRol(1)->withSession(['PARAMETROS' => collect(['EMISOR_FEL' => $fel])])
            ->post('ws/web/anularrecibo', ['id' => $recibo, 'motivo' => 'Recibo anulado']);

        return $this->cuerpo();
    }
}

class SatFalsa extends ReciboFelImpl
{
    public $anulaciones = 0;
    public $acepta = true;
    public $mientras;

    public function toCancelSign(Recibos $recibos, $motivoAnulacion)
    {
        $this->anulaciones++;
        if ($this->mientras) {
            call_user_func($this->mientras);
        }
        if (!$this->acepta) {
            return ['resultado' => false, 'mensaje' => 'Rechazado', 'records' => []];
        }

        return ['resultado' => true, 'mensaje' => '', 'records' => ['xml_enviado' => '<falso/>']];
    }
}
