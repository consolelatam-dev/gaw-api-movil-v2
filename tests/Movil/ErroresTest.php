<?php

class ErroresTest extends TestCase
{
    public function testUnaRutaQueNoExisteRespondeElErrorEnJson()
    {
        $this->get('/mobile/v2/noexiste');

        $this->comprobarError(404, 'ruta_no_encontrada');
    }

    public function testUnMetodoNoPermitidoRespondeElErrorEnJson()
    {
        $this->post('/mobile/v2/estado');

        $this->comprobarError(405, 'metodo_no_permitido');
        $this->seeHeader('Allow', 'GET, HEAD');
    }

    public function testUnaFallaInternaRespondeElErrorSinDetalles()
    {
        Route::get('mobile/v2/falla-de-prueba', function () {
            throw new Exception('detalle interno secreto');
        });

        $this->get('/mobile/v2/falla-de-prueba');

        $this->comprobarError(500, 'error_interno');
        $this->assertNotContains('secreto', $this->response->getContent());

        $cuerpo = json_decode($this->response->getContent(), true);
        $this->assertRegExp('/^[0-9a-f]{8}$/', $cuerpo['error']['referencia']);
    }

    public function testEnMantenimientoRespondeElErrorEnJson()
    {
        Route::get('mobile/v2/mantenimiento-de-prueba', function () {
            abort(503);
        });

        $this->get('/mobile/v2/mantenimiento-de-prueba');

        $this->comprobarError(503, 'en_mantenimiento');
    }

    public function testLosErroresFueraDeV2NoCambian()
    {
        $this->get('/mobile/noexiste');

        $this->assertResponseStatus(404);
        $this->assertNotInstanceOf(Illuminate\Http\JsonResponse::class, $this->response);
    }

    private function comprobarError($estado, $codigo)
    {
        $this->assertResponseStatus($estado);
        $this->seeHeader('Content-Type', 'application/json');

        $cuerpo = json_decode($this->response->getContent(), true);

        $this->assertEquals($codigo, $cuerpo['error']['codigo']);
        // El texto del mensaje puede cambiar: solo se exige que exista
        $this->assertNotEmpty($cuerpo['error']['mensaje']);
    }
}
