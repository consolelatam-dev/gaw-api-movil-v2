<?php

class AppAnteriorTest extends TestCase
{
    const APP_NUEVA = ['App-Version' => 10];

    public function testApagadaNoRecibeServicio()
    {
        $this->apagar(true);

        foreach (['tasks', 'topics', 'deliverTask', 'renew'] as $ruta) {
            $this->json('POST', "/mobile/$ruta");

            $this->assertResponseStatus(503);
            $this->assertEquals('app_anterior_apagada', $this->cuerpo()['error']['codigo']);
        }
    }

    /**
     * En estas dos, la app Flutter lee cualquier estado que no sea 200 como "Datos incorrectos". Con un 200 que
     * no trae "result" ni "records" dice que el servicio no está disponible. Si los trajera, al cambiar la
     * contraseña diría que se cambió.
     */
    public function testAlEntrarYAlCambiarLaClaveNoCulpaALosDatos()
    {
        $this->apagar(true);

        foreach (['login', 'change-password'] as $ruta) {
            $this->json('POST', "/mobile/$ruta");

            $this->assertResponseStatus(200);
            $this->assertEquals(['error'], array_keys($this->cuerpo()));
        }
    }

    public function testLaAppNuevaSigueConServicio()
    {
        $this->apagar(true);

        $this->json('POST', '/mobile/login', [], self::APP_NUEVA);
        $this->comprobarQueAtiende();

        $this->json('POST', '/mobile/tasks', [], self::APP_NUEVA);
        $this->comprobarQueAtiende();
    }

    public function testUnaVersionQueNoEsNumeroNoCuenta()
    {
        $this->apagar(true);

        foreach (['', 'abc', '-1'] as $version) {
            $this->json('POST', '/mobile/tasks', [], ['App-Version' => $version]);

            $this->assertResponseStatus(503);
        }
    }

    public function testElChatAnteriorYaNoExiste()
    {
        foreach ([null, true] as $apagada) {
            $this->apagar($apagada);
            foreach (['user-contacts', 'new-message', 'messages', 'user-status', 'upload-chat-image'] as $ruta) {
                $this->json('POST', "/mobile/$ruta");
                $this->assertResponseStatus(404);
            }
            $this->json('GET', '/mobile/user-chat/1');
            $this->assertResponseStatus(404);
        }
    }

    public function testNoAlcanzaALaApiNueva()
    {
        $this->apagar(true);

        $this->json('GET', '/mobile/v2/estado');

        $this->assertResponseStatus(200);
    }

    public function testSinEncenderloTodoSigueIgual()
    {
        foreach ([null, '', false, 'false', '0', 'quizas'] as $valor) {
            $this->apagar($valor);

            $this->json('POST', '/mobile/login');
            $this->comprobarQueAtiende();
        }
    }

    public function testSeEnciendeConLasFormasUsualesDeDecirQueSi()
    {
        foreach ([true, 'true', '1', 'on'] as $valor) {
            $this->apagar($valor);

            $this->json('POST', '/mobile/tasks');
            $this->assertResponseStatus(503);
        }
    }

    private function apagar($valor)
    {
        config(['movil.apagar_app_anterior' => $valor]);
    }

    private function comprobarQueAtiende()
    {
        $this->assertResponseStatus(400);
        $this->assertArrayHasKey('result', $this->cuerpo());
    }

    private function cuerpo()
    {
        return json_decode($this->response->getContent(), true);
    }
}
