<?php

use App\Impl\ReciboFelImpl;
use App\Recibos;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Un recibo se certifica ante la SAT una sola vez. La SAT es falsa: la de verdad no se llama nunca desde una prueba. */
class CertificarReciboTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba {
        setUp as protected prepararFamilia;
    }
    use UsuariosDePrueba;

    private $sat;

    protected function setUp()
    {
        $this->prepararFamilia();
        $this->sat = new SatQueCertifica();
        $this->app->instance(ReciboFelImpl::class, $this->sat);
    }

    public function testCertificarGuardaLoQueRespondeLaSat()
    {
        $recibo = $this->recibo();

        $respuesta = $this->certificar($recibo);

        $this->assertTrue($respuesta['result'], $respuesta['message']);
        $this->assertEquals('El recibo fue certificado: Bien', $respuesta['message']);
        $this->assertEquals('uuid-1', $respuesta['records']['uuid']);
        $guardado = DB::table('recibos')->find($recibo);
        $this->assertEquals(
            ['uuid-1', 'serie-1', 'numero-1', '<certificado/>', '<enviado/>'],
            [$guardado->uuid, $guardado->serie, $guardado->numero, $guardado->xml_certificado, $guardado->xml_enviado]
        );
    }

    public function testSiLaSatLoRechazaSePuedeReintentar()
    {
        $recibo = $this->recibo();
        $this->sat->acepta = false;

        $this->assertFalse($this->certificar($recibo)['result']);
        $this->assertNull($this->uuid($recibo));

        $this->sat->acepta = true;
        $this->assertTrue($this->certificar($recibo)['result']);
        $this->assertEquals('uuid-2', $this->uuid($recibo));
    }

    public function testSinFacturaElectronicaNoLlamaALaSat()
    {
        $this->assertFalse($this->certificar($this->recibo(), 'FALSE')['result']);
        $this->assertEquals(0, $this->sat->llamadas);
    }

    public function testUnReciboYaCertificadoNoVuelveALaSat()
    {
        $recibo = $this->recibo();
        $this->certificar($recibo);

        $respuesta = $this->certificar($recibo);

        $this->assertEquals(1, $this->sat->llamadas);
        $this->assertEquals('uuid-1', $this->uuid($recibo));
        $this->assertFalse($respuesta['result']);
        $this->assertEquals('El recibo #77 ya estaba certificado.', $respuesta['message']);
    }

    public function testUnReciboAnuladoNoSeCertifica()
    {
        $respuesta = $this->certificar($this->recibo(['estado' => 0]));

        $this->assertEquals(0, $this->sat->llamadas);
        $this->assertFalse($respuesta['result']);
        $this->assertEquals('El recibo #77 está anulado.', $respuesta['message']);
    }

    /** Mientras la SAT responde al primer pedido, llega otro por el mismo recibo desde otra conexión. */
    public function testMientrasSeCertificaNadieMasPuedeTomarElTurno()
    {
        $recibo = $this->recibo();
        $nombre = 'recibo-' . DB::getDatabaseName() . '-' . $recibo;
        $otra = $this->otraConexion();
        $turno = function () use ($otra, $nombre) {
            return (int) $otra->query("select get_lock('$nombre', 0)")->fetchColumn();
        };
        $duranteLaSat = null;
        $this->sat->mientras = function () use ($turno, &$duranteLaSat) {
            $duranteLaSat = $turno();
        };

        $this->certificar($recibo);

        $this->assertSame(0, $duranteLaSat, 'el turno estaba libre mientras se certificaba');
        $this->assertSame(1, $turno(), 'el turno no se soltó al terminar');
    }

    public function testSiOtroPedidoLoEstaCertificandoAvisaYNoLlamaALaSat()
    {
        $recibo = $this->recibo();
        $nombre = 'recibo-' . DB::getDatabaseName() . '-' . $recibo;
        $otra = $this->otraConexion();
        $otra->query("select get_lock('$nombre', 0)")->fetchColumn();

        $respuesta = $this->certificar($recibo);

        $this->assertEquals(0, $this->sat->llamadas);
        $this->assertFalse($respuesta['result']);
        $this->assertEquals('El recibo ya se está certificando. Espera un momento y revisa la lista.', $respuesta['message']);
    }

    private function recibo(array $cambios = [])
    {
        list(, , $ficha) = $this->familia();
        $cajero = $this->crearPersona('Caja', 1);
        DB::table('cajas')->insert(['user_id' => $cajero, 'autorizado_por' => $cajero, 'codigo' => 'P1', 'clave' => 'x', 'estado' => 1]);
        $sesion = DB::table('caja_sesiones')->insertGetId(['caja_user_id' => $cajero, 'efectivo_cerro' => 100, 'estado' => 2]);

        return DB::table('recibos')->insertGetId($cambios + [
            'ficha_inscripcion_id' => $ficha, 'caja_sesion_id' => $sesion, 'no_recibo' => '77', 'estado' => 1,
        ]);
    }

    private function uuid($recibo)
    {
        return DB::table('recibos')->where('id', $recibo)->value('uuid');
    }

    private function otraConexion()
    {
        $base = config('database.connections.mysql');

        return new PDO("mysql:host={$base['host']};port={$base['port']};dbname={$base['database']}", $base['username'], $base['password']);
    }

    private function certificar($recibo, $fel = 'TRUE')
    {
        $this->comoRol(1)->withSession(['PARAMETROS' => collect(['EMISOR_FEL' => $fel])])
            ->post('ws/web/certificar-recibo/' . $recibo, [], ['X-Requested-With' => 'XMLHttpRequest']);

        return $this->cuerpo();
    }
}

class SatQueCertifica extends ReciboFelImpl
{
    public $acepta = true;
    public $llamadas = 0;
    public $mientras;

    public function toSign(Recibos $recibos)
    {
        $this->llamadas++;
        if ($this->mientras) {
            call_user_func($this->mientras);
        }
        if (!$this->acepta) {
            return ['resultado' => false, 'mensaje' => 'Rechazado', 'records' => []];
        }

        return ['resultado' => true, 'mensaje' => 'Bien', 'records' => [
            'uuid' => 'uuid-' . $this->llamadas, 'serie' => 'serie-' . $this->llamadas, 'numero' => 'numero-' . $this->llamadas,
            'xml_certificado' => '<certificado/>', 'xml_enviado' => '<enviado/>',
        ]];
    }
}
