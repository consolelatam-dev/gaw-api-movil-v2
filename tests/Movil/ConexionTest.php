<?php

/**
 * Cada respuesta de v2 le pide a Apache que suelte la conexión. Si no, un teléfono que ya recibió lo suyo sigue
 * ocupando un lugar varios segundos, y con muchas familias a la vez el resto se queda esperando (B-15).
 */
class ConexionTest extends TestCase
{
    public function testUnaRespuestaNormalSueltaLaConexion()
    {
        $this->json('GET', '/mobile/v2/estado');

        $this->assertResponseStatus(200);
        $this->assertSame('close', $this->response->headers->get('Connection'));
    }

    public function testUnRechazoTambienLaSuelta()
    {
        $this->json('GET', '/mobile/v2/inicio');

        $this->assertResponseStatus(401);
        $this->assertSame('close', $this->response->headers->get('Connection'));
    }
}
