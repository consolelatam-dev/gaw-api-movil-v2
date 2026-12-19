<?php

class EstadoTest extends TestCase
{
    public function testEstadoRespondeOkEnJson()
    {
        $this->get('/mobile/v2/estado');

        $this->assertResponseStatus(200);
        $this->seeHeader('Content-Type', 'application/json');
        $this->seeJsonEquals(['estado' => 'ok']);
    }
}
