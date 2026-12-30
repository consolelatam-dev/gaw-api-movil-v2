<?php

use App\Movil\Datos\SinTiempoReal;
use App\Movil\Datos\SocketReverb;
use App\Movil\Nucleo\Chat\TiempoReal;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Monolog\Handler\TestHandler;
use Monolog\Logger;

require_once __DIR__ . '/ChatsDePrueba.php';
require_once __DIR__ . '/ClasesDePrueba.php';
require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

class ChatTiempoRealTest extends TestCase
{
    use ChatsDePrueba;
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as private prepararBase;
    }

    const CLAVE = 'clave-de-prueba-de-32-caracteres';
    const DIRECCION = 'wss://socket.test/app/gam';

    private $pedidos = [];
    private $registro;

    protected function setUp()
    {
        $this->prepararBase();
        config(['movil.chat' => true]);
    }

    public function testElPaseEsDeQuienTieneLaSesion()
    {
        $this->conSocket([]);
        foreach ([$this->crearPersona('Luis', 5), $this->crearPersona('Mario', 3)] as $persona) {
            $this->pedirPase($persona, ['conexion' => '123.456']);

            $canal = "private-persona-$persona";
            $firma = hash_hmac('sha256', "123.456:$canal", self::CLAVE);
            $this->assertSame(['canal' => $canal, 'pase' => "gam:$firma"], $this->cuerpo());
        }
    }

    public function testSoloFirmaUnNumeroDeConexion()
    {
        $this->conSocket([]);
        $luis = $this->crearPersona('Luis', 5);
        $malas = [
            null, '', 123.456, ['1.2'], '123', '1.2.3', "1.2\n3.4", '1. 2', '1.2:private-persona-52',
            "POST\n/apps/gam/events\nauth_key=gam", str_repeat('1', 21) . '.1',
        ];
        foreach ($malas as $conexion) {
            $this->pedirPase($luis, ['conexion' => $conexion]);
            $this->comprobarError(422, 'datos_invalidos');
            $this->assertSame('conexion', $this->cuerpo()['error']['campo']);
        }
        $this->pedirPase($luis, []);
        $this->comprobarError(422, 'datos_invalidos');
    }

    public function testSinPermisoNoHayPase()
    {
        $this->conSocket([]);
        list($encargado) = $this->familia('Luis');
        $this->pedirPase($encargado, ['conexion' => '1.2']);
        $this->comprobarError(403, 'sin_permiso');

        $this->json('POST', '/mobile/v2/chats/pase', ['conexion' => '1.2']);
        $this->comprobarError(401, 'sesion_invalida');

        config(['movil.chat' => false]);
        $this->pedirPase($this->crearPersona('Marta', 5), ['conexion' => '1.2']);
        $this->comprobarError(404, 'chat_apagado');
    }

    public function testLaDireccionLlegaSoloAQuienTieneChat()
    {
        $this->conSocket([]);
        $luis = $this->crearPersona('Luis', 5);
        list($encargado) = $this->familia('Beto');

        $this->assertSame(self::DIRECCION, $this->direccionPara($luis));
        $this->assertNull($this->direccionPara($encargado));
        config(['movil.chat' => false]);
        $this->assertNull($this->direccionPara($luis));
    }

    public function testAvisaSoloAQuienRecibeYSinElTexto()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->conSocket([new Response(200), new Response(200)]);

        $this->envia($luis, $chat, '¿Hay tarea?');
        $this->envia($mario, $chat, 'Sí');

        // Completo a propósito: si alguien agrega un nombre o el texto, esto falla
        $this->assertSame([
            ['name' => 'hay-novedad', 'channels' => ["private-persona-$mario"], 'data' => "{\"chat\":$chat}"],
            ['name' => 'hay-novedad', 'channels' => ["private-persona-$luis"], 'data' => "{\"chat\":$chat}"],
        ], $this->avisos());
    }

    public function testElAvisoVaFirmadoYEsperaUnSegundo()
    {
        list(, $luis, $chat) = $this->conversacion();
        $this->conSocket([new Response(200)]);
        $this->envia($luis, $chat, 'Hola');

        $pedido = $this->pedidos[0]['request'];
        list($datos, $firma) = explode('&auth_signature=', $pedido->getUri()->getQuery());
        parse_str($datos, $partes);
        $this->assertSame('http://socket.interno:8080/apps/gam/events', (string) $pedido->getUri()->withQuery(''));
        $this->assertSame(hash_hmac('sha256', "POST\n/apps/gam/events\n$datos", self::CLAVE), $firma);
        $this->assertSame(md5((string) $pedido->getBody()), $partes['body_md5']);
        $this->assertLessThan(5, abs(time() - $partes['auth_timestamp']));
        $this->assertSame([1, 1], [$this->pedidos[0]['options']['timeout'], $this->pedidos[0]['options']['connect_timeout']]);
    }

    public function testSoloAvisaLoQueSeGuardo()
    {
        list(, $luis, $chat, $clase) = $this->conversacion();
        $this->conSocket([new Response(200)]);
        $numero = $this->numeroNuevo();

        $this->envia($luis, $chat, 'Hola', $numero);
        $this->envia($luis, $chat, 'Hola', $numero, 200);
        $this->mandar($luis, $chat, ['texto' => '']);
        DB::table('docente_cursos')->where('id', $clase)->update(['estado' => 0]);
        $this->mandar($luis, $chat, ['texto' => 'Después']);

        $this->assertCount(1, $this->pedidos);
    }

    public function testAvisaCuandoElMensajeYaEstaGuardado()
    {
        list(, $luis, $chat) = $this->conversacion();
        $guardados = null;
        $transaccion = DB::transactionLevel();
        $this->conSocket([function () use (&$guardados, $transaccion) {
            $guardados = [DB::table('chat_mensajes')->count(), DB::transactionLevel() - $transaccion];

            return new Response(200);
        }]);

        $this->envia($luis, $chat, 'Hola');

        $this->assertSame([1, 0], $guardados);
    }

    public function testSiElSocketFallaElMensajeQuedaIgual()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $caido = new ConnectException(
            'cURL error 28 en http://socket?auth_signature=abc', new Request('POST', 'http://socket'), null,
            ['error' => 'Operation timed out']
        );
        $this->conSocket([$caido, new Response(500, [], 'detalle'), new Response(401)]);

        foreach (['Uno', 'Dos', 'Tres'] as $texto) {
            $this->assertSame($texto, $this->envia($luis, $chat, $texto)['texto']);
        }

        $this->assertSame(3, $this->participante($chat, $mario)[2]);
        $inicio = 'El socket no recibió el aviso de un mensaje nuevo: ';
        $this->assertSame(
            [$inicio . 'Operation timed out', $inicio . 'respondió 500', $inicio . 'respondió 401'],
            array_column($this->registro->getRecords(), 'message')
        );
    }

    public function testSinConfigurarElChatFuncionaIgual()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $bien = ['clave' => self::CLAVE, 'servidor' => 'http://socket.interno', 'direccion' => 'wss://socket.test'];
        foreach ([[], ['clave' => ''] + $bien, ['clave' => 'corta'] + $bien, ['servidor' => null] + $bien, ['direccion' => ''] + $bien] as $datos) {
            config(['movil.tiempo_real' => $datos]);
            $this->assertInstanceOf(SinTiempoReal::class, app(TiempoReal::class));
            $this->envia($luis, $chat, 'Hola');
            $this->assertNull($this->direccionPara($mario));
            $this->pedirPase($luis, ['conexion' => '1.2']);
            $this->comprobarError(404, 'sin_tiempo_real');
        }

        config(['movil.tiempo_real' => $bien]);
        $this->assertInstanceOf(SocketReverb::class, app(TiempoReal::class));
        $this->assertSame(self::DIRECCION, $this->direccionPara($mario));
    }

    private function conSocket(array $respuestas)
    {
        $pasos = HandlerStack::create(new MockHandler($respuestas));
        $pasos->push(Middleware::history($this->pedidos));
        $this->registro = new TestHandler();
        $this->app->instance(TiempoReal::class, new SocketReverb(
            self::CLAVE, 'http://socket.interno:8080/', 'wss://socket.test/', new Client(['handler' => $pasos]),
            new Logger('prueba', [$this->registro])
        ));
    }

    private function avisos()
    {
        return array_map(function ($pedido) {
            return json_decode((string) $pedido['request']->getBody(), true);
        }, $this->pedidos);
    }

    private function pedirPase($usuarioId, array $pedido)
    {
        $this->json('POST', '/mobile/v2/chats/pase', $pedido, ['Authorization' => 'Bearer ' . $this->token($usuarioId)]);
    }

    private function direccionPara($usuarioId)
    {
        $this->pedir($usuarioId, 'chats/sin-leer');
        $this->assertResponseStatus(200);

        return $this->cuerpo()['tiempo_real'];
    }
}
