<?php

use App\Movil\Http\ErroresDeV2;
use App\Movil\Http\ExigirSesion;

/**
 * Reglas 24 a 32 de la etapa 8: el contrato dice lo mismo que la API.
 * Las respuestas no se revisan aquí: TestCase compara cada una que reciben las demás pruebas.
 */
class ContratoTest extends TestCase
{
    /** Los que no salen de una regla sino de una falla. */
    const FALLAS = ['error_interno' => 500, 'en_mantenimiento' => 503];

    public function testDescribeTodasLasRutasYNingunaDeMas()
    {
        $this->assertEquals($this->ordenadas(array_keys($this->rutasDeLaApi())), $this->ordenadas(
            array_keys($this->contrato()->rutas())
        ));
    }

    public function testDiceQueRutasPidenSesion()
    {
        foreach ($this->rutasDeLaApi() as $nombre => $pideSesion) {
            $this->assertSame($pideSesion, $this->contrato()->pideSesion($nombre), $nombre);
        }
    }

    public function testCadaErrorDescritoExisteConEseEstado()
    {
        foreach ($this->contrato()->respuestas() as list($nombre, $estado, $respuesta)) {
            if ($estado < 400) {
                continue;
            }
            $esquema = $this->contrato()->resolver($this->contrato()->esquemaDe($respuesta));
            foreach ($esquema['properties']['error']['properties']['codigo']['enum'] as $codigo) {
                $esperado = isset(self::FALLAS[$codigo]) ? self::FALLAS[$codigo] : ErroresDeV2::RECHAZOS[$codigo][0];
                $this->assertSame($esperado, $estado, "$nombre: $codigo");
            }
        }
    }

    public function testLosEjemplosCumplenElContrato()
    {
        foreach ($this->contrato()->respuestas() as list($nombre, $estado, $respuesta)) {
            if (isset($respuesta['content'])) {
                $this->comprobarEjemplo($respuesta, "$nombre, $estado");
            }
        }
        foreach ($this->contrato()->rutas() as $nombre => $ruta) {
            if (isset($ruta['requestBody']['content']['application/json'])) {
                $this->comprobarEjemplo($ruta['requestBody'], $nombre);
            }
        }
    }

    public function testLosCamposVanConGuionBajo()
    {
        preg_match_all('/^\s+([A-Za-z_]+): \{ type:/m', file_get_contents(Contrato::ARCHIVO), $campos);

        $this->assertNotEmpty($campos[1]);
        foreach ($campos[1] as $campo) {
            $this->assertRegExp('/\A[a-z]+(_[a-z]+)*\z/', $campo);
        }
    }

    /** Si el comparador dejara pasar todo, las demás pruebas no servirían de nada. */
    public function testElComparadorNotaCadaDiferencia()
    {
        $buena = '{"alumnos":[{"id":1,"nombres":"Ana","apellidos":"P"}]}';
        $casos = [
            [200, $buena, []],
            [200, '{"alumnos":[{"id":1,"nombre":"Ana","apellidos":"P"}]}', [
                'respuesta.alumnos[0].nombres: falta', 'respuesta.alumnos[0].nombre: el contrato no lo describe',
            ]],
            [200, '{"alumnos":[{"id":"1","nombres":"Ana","apellidos":"P"}]}', [
                'respuesta.alumnos[0].id: se esperaba integer y llegó string',
            ]],
            [200, '{"alumnos":null}', ['respuesta.alumnos: se esperaba array y llegó NULL']],
            [200, '', ['respuesta: se esperaba object y llegó NULL']],
            [418, $buena, ['el contrato no describe el estado 418']],
            [403, '{"error":{"codigo":"otro","mensaje":"No"}}', [
                'respuesta.error.codigo: "otro" no es uno de sin_permiso',
            ]],
        ];

        foreach ($casos as list($estado, $contenido, $esperadas)) {
            $this->assertSame(
                $esperadas,
                $this->contrato()->diferenciasDeRespuesta('GET', '/alumnos', $estado, $contenido)
            );
        }
        $this->assertSame(
            ['respuesta.vence_en: "mañana" no tiene el formato date-time'],
            $this->contrato()->diferenciasDeRespuesta(
                'GET', '/sesion', 200,
                '{"vence_en":"mañana","usuario":{"id":1,"nombres":"A","apellidos":"B","correo":"c","rol":"alumno"}}'
            )
        );
        $this->assertSame(
            ['pedido.recibe: falta'],
            $this->contrato()->diferenciasDePedido('PUT', '/dispositivo', '{"direccion":"local-telefono-inventado"}')
        );
    }

    private function contrato()
    {
        return Contrato::delArchivo();
    }

    private function comprobarEjemplo(array $descripcion, $lugar)
    {
        $ejemplo = json_decode(json_encode($descripcion['content']['application/json']['example']));
        $esquema = $this->contrato()->esquemaDe($descripcion);

        $this->assertSame([], $this->contrato()->comparar($esquema, $ejemplo, $lugar));
    }

    /** @return array si cada ruta pide sesión, con nombres como los del contrato */
    private function rutasDeLaApi()
    {
        $rutas = [];
        foreach (Route::getRoutes() as $ruta) {
            if (strpos($ruta->uri(), 'mobile/v2/') !== 0) {
                continue;
            }
            foreach (array_diff($ruta->methods(), ['HEAD']) as $metodo) {
                $nombre = $metodo . ' ' . substr($ruta->uri(), strlen('mobile/v2'));
                $rutas[$nombre] = in_array(ExigirSesion::class, $ruta->gatherMiddleware(), true);
            }
        }

        return $rutas;
    }

    private function ordenadas(array $nombres)
    {
        sort($nombres);

        return $nombres;
    }
}
