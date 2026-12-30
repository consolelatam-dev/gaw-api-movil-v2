<?php

use App\Movil\Datos\CredencialDeFirebase;
use App\Movil\Datos\EnviadorFirebase;
use App\Movil\Datos\EnviadorLocal;
use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Avisos\Mensaje;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Monolog\Handler\TestHandler;
use Monolog\Logger;

class EnviadorFirebaseTest extends TestCase
{
    const TELEFONO = 'telefono-de-marta-0123456789';
    const PERMISO = 'permiso-secreto';

    private static $llave;
    private $pedidos = [];
    private $registro;
    private $archivos = [];

    /** @after */
    public function borrarArchivos()
    {
        array_map('unlink', $this->archivos);
        $this->archivos = [];
    }

    public function testMandaElTextoFijoConElPermisoDeGoogle()
    {
        $enviador = $this->enviador([$this->permiso(), new Response(200, [], '{"name":"projects/gam/messages/1"}')]);

        $this->assertSame(Enviador::ACEPTADO, $this->enviar($enviador));

        list($permiso, $aviso) = array_column($this->pedidos, 'request');
        $this->assertSame('https://oauth2.googleapis.com/token', (string) $permiso->getUri());
        $this->assertSame('https://fcm.googleapis.com/v1/projects/gam-prueba/messages:send', (string) $aviso->getUri());
        $this->assertSame('Bearer ' . self::PERMISO, $aviso->getHeaderLine('Authorization'));
        // Completo a propósito: si alguien agrega un nombre o un monto, esto falla
        $this->assertSame(['message' => [
            'token' => self::TELEFONO,
            'data' => ['titulo' => 'Tienes un pago pendiente', 'texto' => 'Toca para ver el detalle'],
            'android' => ['priority' => 'HIGH', 'ttl' => '86400s'],
        ]], json_decode((string) $aviso->getBody(), true));
    }

    public function testElDelChatLlevaSuTipoParaQueLaAppNoLoMuestreComoPago()
    {
        $enviador = $this->enviador([$this->permiso(), new Response(200)]);
        $enviador->enviar(self::TELEFONO, Mensaje::chat());

        $this->assertSame(
            ['titulo' => 'Tienes mensajes nuevos', 'texto' => 'Toca para ver tus chats', 'tipo' => 'chat'],
            json_decode((string) $this->pedidos[1]['request']->getBody(), true)['message']['data']
        );
    }

    public function testEsperaCincoSegundosComoMaximoEnLosDosPedidos()
    {
        $this->enviar($this->enviador([$this->permiso(), new Response(200)]));

        $this->assertCount(2, $this->pedidos);
        foreach ($this->pedidos as $pedido) {
            $this->assertSame(5, $pedido['options']['timeout']);
            $this->assertSame(5, $pedido['options']['connect_timeout']);
        }
    }

    public function testUnSoloPermisoAlcanzaParaTodoElGrupo()
    {
        $enviador = $this->enviador([$this->permiso(), new Response(200), new Response(200), new Response(200)]);
        for ($i = 0; $i < 3; $i++) {
            $this->assertSame(Enviador::ACEPTADO, $this->enviar($enviador));
        }

        $this->assertCount(4, $this->pedidos);
    }

    public function testSoloOlvidaElTelefonoSiGoogleDiceQueYaNoExiste()
    {
        $this->assertSame(Enviador::YA_NO_EXISTE, $this->responder(404, 'NOT_FOUND', 'UNREGISTERED'));
        $this->assertSame([], $this->registro->getRecords());

        $casos = [
            [404, 'NOT_FOUND', null], // el proyecto no existe: el teléfono está bien
            [400, 'INVALID_ARGUMENT', 'INVALID_ARGUMENT'],
            [401, 'UNAUTHENTICATED', 'THIRD_PARTY_AUTH_ERROR'],
            [403, 'PERMISSION_DENIED', 'SENDER_ID_MISMATCH'],
            [429, 'RESOURCE_EXHAUSTED', 'QUOTA_EXCEEDED'],
            [500, 'INTERNAL', 'INTERNAL'],
            [503, 'UNAVAILABLE', 'UNAVAILABLE'],
        ];
        foreach ($casos as list($estado, $status, $codigo)) {
            $this->assertSame(Enviador::NO_SE_PUDO, $this->responder($estado, $status, $codigo), "$estado $codigo");
            $this->assertCount(1, $this->registro->getRecords());
        }
    }

    public function testUnaRespuestaQueNoEsDeGoogleNoRompeElEnvio()
    {
        $enviador = $this->enviador([$this->permiso(), new Response(502, [], '<html>proxy</html>'), new Response(302)]);

        $this->assertSame(Enviador::NO_SE_PUDO, $this->enviar($enviador));
        $this->assertSame(Enviador::NO_SE_PUDO, $this->enviar($enviador));
    }

    public function testSinConexionLosDemasAvisosSiguen()
    {
        $corte = new ConnectException('cURL error 28: Operation timed out', new Request('POST', 'https://fcm.googleapis.com'));
        $enviador = $this->enviador([$this->permiso(), $corte, new Response(200)]);

        $this->assertSame(Enviador::NO_SE_PUDO, $this->enviar($enviador));
        $this->assertSame(Enviador::ACEPTADO, $this->enviar($enviador));
    }

    public function testSiGoogleNoDaPermisoSePideUnaSolaVez()
    {
        $sinPermiso = [
            new Response(400, [], '{"error":"invalid_grant"}'),
            new Response(503, [], '<html>caído</html>'),
            new Response(200, [], '{}'),
            new ConnectException('cURL error 7', new Request('POST', 'https://oauth2.googleapis.com/token')),
        ];
        foreach ($sinPermiso as $respuesta) {
            $enviador = $this->enviador([$respuesta]);
            $this->assertSame(Enviador::NO_SE_PUDO, $this->enviar($enviador));
            $this->assertSame(Enviador::NO_SE_PUDO, $this->enviar($enviador));
            $this->assertCount(1, $this->pedidos);
            $this->assertCount(1, $this->registro->getRecords());
        }
    }

    public function testElRegistroNoLlevaSecretosNiLaDireccionCompleta()
    {
        $this->responder(403, 'PERMISSION_DENIED', 'SENDER_ID_MISMATCH');
        $texto = $this->registro->getRecords()[0]['formatted'];

        $this->assertContains('telefono...: respondió 403 SENDER_ID_MISMATCH', $texto);
        foreach ([self::TELEFONO, self::PERMISO, 'PRIVATE KEY'] as $secreto) {
            $this->assertNotContains($secreto, $texto);
        }
    }

    public function testLaCredencialMalPuestaSeSabeAntesDeEnviar()
    {
        $buena = $this->credencial();
        $this->assertSame($buena, CredencialDeFirebase::leer($this->archivo(json_encode($buena))));

        $malas = [
            'Falta conectar Firebase' => null,
            'no existe' => '/no/existe.json',
            'le falta project_id' => $this->archivo('esto no es JSON'),
            'le falta private_key' => $this->archivo(json_encode(['private_key' => ''] + $buena)),
            'está dañada' => $this->archivo(json_encode(['private_key' => 'cortada'] + $buena)),
        ];
        foreach ($malas as $mensaje => $ruta) {
            try {
                CredencialDeFirebase::leer($ruta);
                $this->fail("Debía fallar: $mensaje");
            } catch (RuntimeException $e) {
                $this->assertContains($mensaje, $e->getMessage());
                $this->assertNotContains('cortada', $e->getMessage());
            }
        }
    }

    public function testCadaEntornoUsaElSuyo()
    {
        $credencial = $this->archivo(json_encode($this->credencial()));
        config(['movil.firebase_credencial' => $credencial, 'movil.firebase_simulado' => null]);

        $this->app['env'] = 'local';
        $this->assertInstanceOf(EnviadorLocal::class, $this->app->make(Enviador::class), 'Ni con credencial sale de local');
        $this->app['env'] = 'production';
        $this->assertInstanceOf(EnviadorFirebase::class, $this->app->make(Enviador::class));

        config(['movil.firebase_simulado' => 'http://127.0.0.1:9']);
        $this->app['env'] = 'local';
        $this->assertInstanceOf(EnviadorFirebase::class, $this->app->make(Enviador::class));
        $this->app['env'] = 'production';
        $this->setExpectedException(RuntimeException::class, 'solo se usa en local');
        $this->app->make(Enviador::class);
    }

    private function enviar(EnviadorFirebase $enviador)
    {
        return $enviador->enviar(self::TELEFONO, Mensaje::pagoPendiente());
    }

    private function responder($estado, $status, $codigo)
    {
        $error = ['code' => $estado, 'status' => $status, 'details' => $codigo ? [['errorCode' => $codigo]] : []];

        return $this->enviar($this->enviador([$this->permiso(), new Response($estado, [], json_encode(['error' => $error]))]));
    }

    private function permiso()
    {
        return new Response(200, [], json_encode(['access_token' => self::PERMISO, 'expires_in' => 3599]));
    }

    private function enviador(array $respuestas)
    {
        $this->pedidos = [];
        $this->registro = new TestHandler();
        $pasos = HandlerStack::create(new MockHandler($respuestas));
        $pasos->push(Middleware::history($this->pedidos));

        return new EnviadorFirebase(
            $this->credencial(),
            new Client(['handler' => $pasos]),
            new Logger('prueba', [$this->registro])
        );
    }

    private function credencial()
    {
        if (!self::$llave) {
            openssl_pkey_export(openssl_pkey_new(['private_key_bits' => 2048]), self::$llave);
        }

        return [
            'project_id' => 'gam-prueba',
            'client_email' => 'avisos@gam-prueba.invalid',
            'private_key' => self::$llave,
        ];
    }

    private function archivo($contenido)
    {
        $ruta = tempnam(sys_get_temp_dir(), 'credencial');
        file_put_contents($ruta, $contenido);
        $this->archivos[] = $ruta;

        return $ruta;
    }
}
