<?php

require_once __DIR__ . '/Movil/Contrato.php';

abstract class TestCase extends Illuminate\Foundation\Testing\TestCase
{
    /**
     * The base URL to use while testing the application.
     *
     * @var string
     */
    protected $baseUrl = 'http://localhost';

    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        // Sin esto, cada mensaje de prueba avisaría al socket del entorno
        $app['config']->set('movil.tiempo_real', []);

        return $app;
    }

    /** Toda respuesta de /mobile/v2 que reciba una prueba, de la clase que sea, tiene que cumplir el contrato. */
    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null)
    {
        $respuesta = parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);

        $direccion = parse_url($uri, PHP_URL_PATH);
        if (strpos($direccion, '/mobile/v2/') === 0) {
            $this->comprobarContrato($method, substr($direccion, strlen('/mobile/v2')), $content, $respuesta);
        }

        return $respuesta;
    }

    private function comprobarContrato($metodo, $direccion, $pedido, $respuesta)
    {
        $contrato = Contrato::delArchivo();
        $estado = $respuesta->getStatusCode();
        $diferencias = $contrato->diferenciasDeRespuesta($metodo, $direccion, $estado, $respuesta->getContent());
        if ($respuesta->isSuccessful()) {
            // Los pedidos mal hechos a propósito terminan en error: esos no se comparan
            $diferencias = array_merge($diferencias, $contrato->diferenciasDePedido($metodo, $direccion, $pedido));
        }

        $this->assertSame([], $diferencias, "$metodo $direccion no cumple app/Movil/contrato/openapi.yaml");
    }
}
