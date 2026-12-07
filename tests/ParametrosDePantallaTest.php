<?php

use App\Establecimiento\ParametrosDePantalla;

class ParametrosDePantallaTest extends TestCase
{
    const NIVEL_NEXIA = 12;
    const OTRO_NIVEL = 3;

    private function parametros()
    {
        return collect([
            'ESTABLECIMIENTO' => 'LICEO SIGLO 21',
            'LOGO' => 'assets/css/pdf/siglo21.jpg',
            'NIT_EMISOR' => '1234567',
            'CONFIGURACION_BOLETA_NOTA' => ['colorprimario' => '#000000'],
            'DECIMALES_REPORTE_NOTAS' => 'TRUE',
            'NIVEL_12.ESTABLECIMIENTO' => 'INSTITUTO NEXIA',
            'NIVEL_12.NIT_EMISOR' => '',
            'CERTIFICADOR.INFILE.LLAVE_WS' => 'llave-secreta',
            'CERTIFICADOR.INFILE.TOKEN_SIGNER' => 'token-secreto',
            'CERTIFICADOR.INFILE.USUARIO_FIRMA' => 'usuario-firma',
            'URL_SOCKET' => 'http://servidor-interno',
        ]);
    }

    public function testNoEnviaCredencialesNiParametrosInternos()
    {
        $resultado = ParametrosDePantalla::delNivel($this->parametros(), self::OTRO_NIVEL);

        foreach ($resultado->keys() as $clave) {
            $this->assertContains($clave, ParametrosDePantalla::CLAVES);
        }
        $this->assertFalse($resultado->has('CERTIFICADOR.INFILE.LLAVE_WS'));
        $this->assertFalse($resultado->has('URL_SOCKET'));
        $this->assertFalse($resultado->has('NIVEL_12.ESTABLECIMIENTO'));
    }

    public function testConservaLosDatosQueLaPantallaNecesita()
    {
        $resultado = ParametrosDePantalla::delNivel($this->parametros(), self::OTRO_NIVEL);

        $this->assertEquals('LICEO SIGLO 21', $resultado['ESTABLECIMIENTO']);
        $this->assertEquals('assets/css/pdf/siglo21.jpg', $resultado['LOGO']);
        $this->assertEquals('1234567', $resultado['NIT_EMISOR']);
        $this->assertEquals(['colorprimario' => '#000000'], $resultado['CONFIGURACION_BOLETA_NOTA']);
        $this->assertEquals('TRUE', $resultado['DECIMALES_REPORTE_NOTAS']);
    }

    public function testElNivelConDatosPropiosLosSigueUsando()
    {
        $resultado = ParametrosDePantalla::delNivel($this->parametros(), self::NIVEL_NEXIA);

        $this->assertEquals('INSTITUTO NEXIA', $resultado['ESTABLECIMIENTO']);
        $this->assertSame('', $resultado['NIT_EMISOR']);
        $this->assertEquals('assets/css/pdf/siglo21.jpg', $resultado['LOGO']);
    }

    /**
     * Si alguien agrega en una vista o en el JS un dato del establecimiento que no está en
     * la lista, la pantalla lo mostraría vacío. Este test lo detecta.
     */
    public function testLaListaIncluyeTodoLoQueUsanLasVistasYElJs()
    {
        $usadas = array_unique(array_merge($this->clavesDeLasVistas(), $this->clavesDelJs()));

        $faltan = array_diff($usadas, ParametrosDePantalla::CLAVES);

        $this->assertEmpty($faltan, 'Faltan en ParametrosDePantalla::CLAVES: ' . implode(', ', $faltan));
        $this->assertNotEmpty($usadas);
    }

    private function clavesDeLasVistas()
    {
        $claves = [];
        $archivos = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path('resources/views')));
        foreach ($archivos as $archivo) {
            if (!$archivo->isFile()) {
                continue;
            }
            preg_match_all(
                '/data-(?:parametro|parametro-src|ocultar-si-vacio)="([A-Z_.]+)"|data-parametro-href="[^|"]*\|([A-Z_.]+)"/',
                file_get_contents($archivo->getPathname()),
                $encontradas
            );
            $claves = array_merge($claves, array_filter($encontradas[1]), array_filter($encontradas[2]));
        }

        return $claves;
    }

    private function clavesDelJs()
    {
        $js = file_get_contents(base_path('public/app/js/gestion/inscripcion.index.js'));
        preg_match_all('/(?:datosestablecimiento|datos\.parametros)\.([A-Z_]+)/', $js, $encontradas);

        return $encontradas[1];
    }
}
