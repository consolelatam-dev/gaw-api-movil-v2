<?php

class VersionTest extends TestCase
{
    public function testUnaVersionAnteriorALaMinimaDebeActualizar()
    {
        $this->pedirEstado(10, 9);

        $this->assertResponseStatus(426);
        $this->assertEquals('version_vieja', $this->codigoDeError());
    }

    public function testLaMinimaYLasSiguientesSirven()
    {
        foreach ([10, 11] as $version) {
            $this->pedirEstado(10, $version);

            $this->assertResponseStatus(200);
        }
    }

    public function testSinMinimaConfiguradaNoSeBloqueaANadie()
    {
        foreach ([null, '', 'diez'] as $minima) {
            $this->pedirEstado($minima, 1);

            $this->assertResponseStatus(200);
        }
    }

    public function testSinUnNumeroDeVersionNoSeBloquea()
    {
        foreach ([null, '', 'abc', '-1'] as $version) {
            $this->pedirEstado(10, $version);

            $this->assertResponseStatus(200);
        }
    }

    /** Si se revisara después, a quien tiene la sesión vencida se le pediría entrar en vez de actualizar. */
    public function testLaVersionSeRevisaAntesQueLaSesion()
    {
        config(['movil.version_minima' => 10]);

        $this->get('/mobile/v2/sesion', ['App-Version' => 9]);

        $this->assertResponseStatus(426);
    }

    public function testLaApiAnteriorNoRevisaLaVersion()
    {
        config(['movil.version_minima' => 10]);

        $this->get('/mobile/noexiste', ['App-Version' => 9]);

        $this->assertResponseStatus(404);
    }

    private function pedirEstado($minima, $version)
    {
        config(['movil.version_minima' => $minima]);

        $this->get('/mobile/v2/estado', $version === null ? [] : ['App-Version' => $version]);
    }

    private function codigoDeError()
    {
        return json_decode($this->response->getContent(), true)['error']['codigo'];
    }
}
