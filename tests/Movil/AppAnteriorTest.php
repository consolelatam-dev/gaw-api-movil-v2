<?php

class AppAnteriorTest extends TestCase
{
    const AVISO = ['message' => 'Esta versión de la app ya no funciona. Actualízala en Play Store.'];

    public function testCualquierPedidoRecibeElAviso()
    {
        foreach ([['POST', 'tasks'], ['POST', 'deliverTask'], ['GET', 'notas'], ['GET', 'user-chat/1'], ['PATCH', 'quizzes/1']] as list($metodo, $ruta)) {
            $this->comprobarAviso($metodo, $ruta, 404);
        }
    }

    /** Con otro estado, la app Flutter culpa a la contraseña. Con "result" o "records", diría que se cambió. */
    public function testAlEntrarYAlCambiarLaClaveNoCulpaALosDatos()
    {
        foreach (['login', 'change-password'] as $ruta) {
            $this->comprobarAviso('POST', $ruta, 200);
        }
    }

    public function testNiElInterruptorNiLaVersionLaVuelvenAEncender()
    {
        foreach ([null, false, true] as $valor) {
            config(['movil.apagar_app_anterior' => $valor]);

            $this->comprobarAviso('POST', 'tasks', 404, ['App-Version' => 10]);
        }
    }

    public function testNoTapaALaApiNueva()
    {
        $this->json('GET', '/mobile/v2/estado');
        $this->assertResponseStatus(200);

        foreach (['/mobile/v2', '/mobile/v2/noexiste'] as $ruta) {
            $this->json('GET', $ruta);

            $this->assertResponseStatus(404);
            $this->assertEquals('ruta_no_encontrada', $this->cuerpo()['error']['codigo']);
        }
    }

    private function comprobarAviso($metodo, $ruta, $estado, array $cabeceras = [])
    {
        $this->json($metodo, "/mobile/$ruta", [], $cabeceras);

        $this->assertResponseStatus($estado);
        $this->assertEquals(self::AVISO, $this->cuerpo());
    }

    private function cuerpo()
    {
        return json_decode($this->response->getContent(), true);
    }
}
