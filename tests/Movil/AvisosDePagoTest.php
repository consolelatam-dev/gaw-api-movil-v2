<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 1 a 8 de la etapa 4: a quién se le puede avisar que debe, y qué pasa al hacerlo. */
class AvisosDePagoTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest', 'HTTP_ACCEPT' => 'application/json'];

    /** @before */
    public function encenderAvisos()
    {
        config(['movil.avisos_de_pago' => true]);
    }

    /** Sin Firebase el colegio igual ve quién debe y a qué teléfono llamar, pero no puede pedir avisos. */
    public function testConLosAvisosApagadosSeVeQuienDebePeroNoSePuedeAvisar()
    {
        $marta = $this->encargadoQueDebe();
        $this->assertTrue($this->familias()[0]['se_puede_avisar']);
        $this->pedirWeb('GET', 'pantalla');
        $this->assertContains('id="avisos-boton"', $this->response->getContent());

        config(['movil.avisos_de_pago' => false]);

        $this->assertFalse($this->familias()[0]['se_puede_avisar']);
        $this->pedirWeb('GET', 'pantalla');
        $this->assertResponseStatus(200);
        $this->assertNotContains('id="avisos-boton"', $this->response->getContent());
        $this->pedirWeb('POST', '', ['encargados' => [$marta]]);
        $this->assertResponseStatus(404);
        $this->assertSame(0, DB::table('avisos')->count());
    }

    public function testReemplazaALaCobranzaPorSms()
    {
        $this->entrarComo(2);
        $menu = view('sidebar')->render();
        $this->assertSame(1, substr_count($menu, '>Cobranza<'));
        $this->assertContains('<a href="#/cobranza">Cobranza</a>', $menu);

        // Las rutas de antes no revisaban el rol: un alumno podía pedir la lista de quienes deben
        $this->entrarComo(5);
        foreach (['/message/consultaralumnosinsolventespormes?meslimite=12', '/layouts/cobrossms'] as $ruta) {
            $this->call('GET', $ruta);
            $this->assertResponseStatus(404);
        }
    }

    public function testSoloEntranAdministracionYSecretaria()
    {
        $marta = $this->encargadoQueDebe();
        $rutas = [['GET', 'pantalla'], ['GET', 'familias'], ['GET', 'envio'], ['POST', '']];
        foreach ($rutas as list($metodo, $ruta)) {
            $this->pedirWeb($metodo, $ruta, ['encargados' => [$marta]]);
            $this->assertResponseStatus(401);
        }
        foreach ([3, 4, 5, 6, 7] as $rol) {
            $this->entrarComo($rol);
            foreach ($rutas as list($metodo, $ruta)) {
                $this->pedirWeb($metodo, $ruta, ['encargados' => [$marta]]);
                $this->assertResponseStatus(403);
            }
        }
        $this->assertSame(0, DB::table('avisos')->count());

        foreach ([1, 2] as $rol) {
            $this->entrarComo($rol);
            foreach ($rutas as list($metodo, $ruta)) {
                $this->pedirWeb($metodo, $ruta, ['encargados' => [$marta]]);
                $this->assertResponseStatus(200);
            }
        }
    }

    public function testOtraPaginaNoPuedeAvisarEnNombreDeSecretaria()
    {
        $marta = $this->encargadoQueDebe();
        $this->entrarComo(2);

        $this->call('POST', '/avisos-pago', ['encargados' => [$marta]]);

        $this->assertResponseStatus(403);
        $this->assertSame(0, DB::table('avisos')->count());
    }

    public function testSaleUnaFilaPorEncargadoConSusHijosQueDeben()
    {
        list($marta, $ana, $ficha) = $this->familia('Ana');
        $luis = $this->crearPersona('Luis', 5);
        $this->vincular($luis, $marta);
        $this->vincular($this->hermano('Al día'), $marta);
        $this->cobrar($ficha, $this->dia('-5 days'), ['monto' => 650.10]);
        $this->cobrar($this->inscribir($luis, $this->anio()), $this->dia('-35 days'), ['monto' => 650.20]);

        $familias = $this->familias();

        $this->assertCount(1, $familias);
        $this->assertSame($marta, $familias[0]['encargado']['id']);
        $this->assertSame('Pérez, Encargado de Ana', $familias[0]['encargado']['nombre']);
        $this->assertSame(2, $familias[0]['cobros_vencidos']);
        $this->assertSame(130030, $familias[0]['centavos_vencidos']);
        $this->assertSame([
            ['id' => $ana, 'nombre' => 'Pérez, Ana', 'cobros_vencidos' => 1, 'centavos_vencidos' => 65010,
                'vencido_desde' => $this->dia('-5 days')],
            ['id' => $luis, 'nombre' => 'Pérez, Luis', 'cobros_vencidos' => 1, 'centavos_vencidos' => 65020,
                'vencido_desde' => $this->dia('-35 days')],
        ], $familias[0]['hijos']);
    }

    public function testDaElMismoTotalQueLaApp()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $ayer = $this->dia('-1 day');
        $this->cobrar($ficha, $ayer);
        $this->cobrar($this->inscribir($ana, $this->anio() - 3), $this->dia('-1000 days'), ['monto' => 100]);
        $this->cobrar($ficha, $ayer, ['estado' => 4, 'monto' => 195]);
        // Nada de esto está vencido
        $this->cobrar($ficha, $ayer, ['estado' => 1]);
        $this->cobrar($ficha, $ayer, ['estado' => 2]);
        $this->cobrar($ficha, $ayer, ['monto' => 0]);
        $this->cobrar($ficha, $ayer, ['deleted_at' => '2026-01-01 00:00:00']);
        $this->cobrar($ficha, null);
        $this->cobrar($ficha, $this->dia('now'));

        $web = $this->familias('?ciclo=todos')[0]['hijos'][0];
        $this->pedir($marta, 'inicio');
        $app = $this->cuerpo()['hijos'][0];

        $this->assertSame(94500, $web['centavos_vencidos']);
        foreach (['id', 'cobros_vencidos', 'centavos_vencidos', 'vencido_desde'] as $campo) {
            $this->assertSame($app[$campo], $web[$campo], $campo);
        }
    }

    public function testNoSaleQuienNoDebeNiQuienYaNoSeVeEnLaApp()
    {
        list(, , $alDia) = $this->familia('Ana');
        $this->cobrar($alDia, $this->dia('+5 days'));
        $this->cobrar($alDia, $this->dia('now'));
        // Se fue hace años: su encargado abriría la app y no encontraría esa deuda
        list(, , $antigua) = $this->familia('Luis', $this->anio() - 2);
        $this->cobrar($antigua, $this->dia('-800 days'));
        list(, $carla) = $this->familia('Carla');
        $this->cobrar($this->inscribir($carla, $this->anio(), 2), $this->dia('-5 days'));

        $this->assertSame([], $this->familias());
    }

    public function testSumaSoloElCicloElegidoYAbreConElActual()
    {
        $actual = $this->anio();
        $anterior = $actual - 1;
        list($soloAntes, , $ficha) = $this->familia('Luis', $anterior);
        $this->cobrar($ficha, $this->dia('-400 days'), ['monto' => 100]);
        // Carla debe de tres ciclos, uno ya abierto para el año siguiente, y su hermano solo del anterior
        list($mixta, $carla, $fichaActual) = $this->familia('Carla');
        $this->cobrar($fichaActual, $this->dia('-5 days'), ['monto' => 20]);
        $this->cobrar($this->inscribir($carla, $anterior), $this->dia('-400 days'), ['monto' => 3]);
        $this->cobrar($this->inscribir($carla, $actual + 1), $this->dia('-1 day'), ['monto' => 5]);
        $hermano = $this->crearPersona('Diego', 5);
        $this->vincular($hermano, $mixta);
        $this->cobrar($this->inscribir($hermano, $anterior), $this->dia('-380 days'), ['monto' => 4]);

        $esperado = [
            '' => [$mixta => [2000, 1, [$carla]]],
            "?ciclo=$actual" => [$mixta => [2000, 1, [$carla]]],
            "?ciclo=$anterior" => [$soloAntes => [10000, 1, null], $mixta => [700, 2, [$carla, $hermano]]],
            '?ciclo=' . ($actual + 1) => [$mixta => [500, 1, [$carla]]],
            '?ciclo=' . ($actual - 9) => [],
            '?ciclo=todos' => [$soloAntes => [10000, 1, null], $mixta => [3200, 4, [$carla, $hermano]]],
        ];
        foreach ($esperado as $filtro => $familias) {
            $recibidas = $this->familias($filtro);
            $this->assertSame(array_keys($familias), array_column(array_column($recibidas, 'encargado'), 'id'), $filtro);
            foreach (array_values($familias) as $i => list($centavos, $cobros, $hijos)) {
                $this->assertSame($centavos, $recibidas[$i]['centavos_vencidos'], $filtro);
                $this->assertSame($cobros, $recibidas[$i]['cobros_vencidos'], $filtro);
                if ($hijos) {
                    $this->assertSame($hijos, array_column($recibidas[$i]['hijos'], 'id'), $filtro);
                }
            }
        }
    }

    public function testElFiltroOfreceElCicloActualYLosQueTienenAlgoVencido()
    {
        $actual = $this->anio();
        $this->assertSame([[$actual, 'todos'], (string) $actual], $this->filtroDeCiclo());

        list(, $ana, $ficha) = $this->familia('Ana', $actual - 1);
        $this->cobrar($ficha, $this->dia('-400 days'));
        $this->cobrar($this->inscribir($ana, $actual - 3), $this->dia('-1000 days'));
        $this->cobrar($this->inscribir($ana, $actual - 2), $this->dia('-700 days'), ['estado' => 1]); // pagado
        $this->cobrar($this->inscribir($ana, $actual + 1), $this->dia('+30 days')); // sin vencer

        $this->assertSame([[$actual, $actual - 1, $actual - 3, 'todos'], (string) $actual], $this->filtroDeCiclo());
    }

    public function testRechazaUnCicloMalEscrito()
    {
        $this->entrarComo(2);
        foreach (['?ciclo=abc', '?ciclo=2026x', '?ciclo=-1', '?ciclo=', '?ciclo[]=2026'] as $filtro) {
            $this->pedirWeb('GET', "familias$filtro");
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testDiceAQuienLeLlegaYDaElTelefonoDelQueNo()
    {
        $sinApp = $this->encargadoQueDebe('Ana', false);
        DB::table('users')->where('id', $sinApp)->update(['telefonos' => ' 5555-1234, 5555-9876 ']);
        $conApp = $this->encargadoQueDebe('Luis');

        $porId = $this->porEncargado();

        $this->assertFalse($porId[$sinApp]['encargado']['le_llega']);
        $this->assertSame('5555-1234, 5555-9876', $porId[$sinApp]['encargado']['telefonos']);
        $this->assertFalse($porId[$sinApp]['se_puede_avisar']);
        $this->assertTrue($porId[$conApp]['encargado']['le_llega']);
        $this->assertTrue($porId[$conApp]['se_puede_avisar']);
    }

    public function testElAlumnoSinEncargadoSaleAlFinal()
    {
        $solo = $this->crearPersona('Solo', 5);
        $this->cobrar($this->inscribir($solo, $this->anio()), $this->dia('-5 days'), ['monto' => 9000]);
        // Tener un familiar que no está marcado como encargado es lo mismo que no tener
        $this->vincular($solo, $this->crearPersona('Tío', 6), ['es_encargado' => 0]);
        $poco = $this->encargadoQueDebe('Ana');
        list($mucho, , $ficha) = $this->familia('Luis');
        $this->cobrar($ficha, $this->dia('-5 days'), ['monto' => 2000]);

        $familias = $this->familias();

        $this->assertSame([$mucho, $poco], [$familias[0]['encargado']['id'], $familias[1]['encargado']['id']]);
        $this->assertNull($familias[2]['encargado']);
        $this->assertFalse($familias[2]['se_puede_avisar']);
        $this->assertSame($solo, $familias[2]['hijos'][0]['id']);
    }

    public function testAvisarSoloGuardaUnAvisoEnEsperaAunqueDebanVariosHijos()
    {
        $marta = $this->encargadoQueDebe('Ana');
        $hermano = $this->crearPersona('Luis', 5);
        $this->vincular($hermano, $marta);
        $this->cobrar($this->inscribir($hermano, $this->anio()), $this->dia('-5 days'));
        $secretaria = $this->entrarComo(2);

        // El mismo dos veces, como si la página lo mandara repetido
        $this->assertSame(['avisados' => 1, 'omitidos' => 0], $this->avisar([$marta, $marta]));

        $avisos = DB::table('avisos')->get();
        $this->assertCount(1, $avisos);
        $this->assertEquals(
            [$marta, 'pago_pendiente', 'en_espera', $secretaria],
            [$avisos[0]->user_id, $avisos[0]->tipo, $avisos[0]->estado, $avisos[0]->pedido_por]
        );
        $ultimo = $this->porEncargado()[$marta]['ultimo_aviso'];
        $this->assertSame(['en_espera', date('d/m/Y'), 'Rol 2 Pérez'], [$ultimo['estado'], $ultimo['fecha'], $ultimo['pedido_por']]);
        $this->assertSame(date('d/m/Y', strtotime('+7 days')), $ultimo['se_repite_desde']);
    }

    public function testSeRevisaOtraVezAQuienSeLePuedeAvisar()
    {
        $valida = $this->encargadoQueDebe('Ana');
        $sinApp = $this->encargadoQueDebe('Luis', false);
        list($alDia) = $this->familia('Carla');
        $this->registrarTelefono($alDia);
        $this->entrarComo(2);

        $respuesta = $this->avisar([$valida, $sinApp, $alDia, 999999999]);

        $this->assertSame(['avisados' => 1, 'omitidos' => 3], $respuesta);
        $this->assertEquals([$valida], DB::table('avisos')->pluck('user_id')->all());
    }

    public function testNoSeRepiteEnSieteDiasSalvoQueHayaFallado()
    {
        $marta = $this->encargadoQueDebe();
        $this->entrarComo(2);
        $casos = [
            ['en_espera', '-1 day', 0], ['enviado', '-6 days', 0], ['enviado', '-7 days', 1],
            ['fallo', '-1 day', 1], ['cancelado', '-1 day', 1],
        ];
        foreach ($casos as list($estado, $cuando, $esperados)) {
            DB::table('avisos')->delete();
            DB::table('avisos')->insert([
                'user_id' => $marta, 'tipo' => 'pago_pendiente', 'estado' => $estado,
                'pedido_en' => $this->dia($cuando) . ' 23:59:00',
            ]);

            $this->assertSame($esperados === 1, $this->porEncargado()[$marta]['se_puede_avisar'], "$estado $cuando");
            $this->assertSame($esperados, $this->avisar([$marta])['avisados'], "$estado $cuando");
        }
    }

    public function testMuestraCuandoSalioElAviso()
    {
        $marta = $this->encargadoQueDebe();
        DB::table('avisos')->insert([
            'user_id' => $marta, 'tipo' => 'pago_pendiente', 'estado' => 'enviado',
            'pedido_en' => $this->dia('today') . ' 07:30:00', 'enviado_en' => $this->dia('today') . ' 07:31:20',
        ]);

        $aviso = $this->porEncargado()[$marta]['ultimo_aviso'];

        $this->assertSame('enviado', $aviso['estado']);
        $this->assertSame(date('d/m/Y') . ' 07:31', $aviso['enviado_en']);
    }

    public function testRechazaUnaListaMalFormada()
    {
        $this->entrarComo(2);
        foreach ([null, [], 'todos', ['1 OR 1=1'], [[1]], [-1], [1.5]] as $encargados) {
            $this->pedirWeb('POST', '', ['encargados' => $encargados]);
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testNoUsaMasDeCincoConsultasAunqueDebanMuchos()
    {
        $encargados = [];
        for ($i = 0; $i < 30; $i++) {
            $encargados[] = $this->encargadoQueDebe("Alumno $i");
        }
        $this->entrarComo(2);
        foreach ([['GET', 'familias'], ['POST', '']] as list($metodo, $ruta)) {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->pedirWeb($metodo, $ruta, ['encargados' => $encargados]);
            $this->assertResponseStatus(200);
            $this->assertLessThanOrEqual(5, count(DB::getQueryLog()), $metodo);
        }
        $this->assertSame(30, DB::table('avisos')->count());
    }

    private function encargadoQueDebe($alumno = 'Ana', $conTelefono = true)
    {
        list($encargado, , $ficha) = $this->familia($alumno);
        $this->cobrar($ficha, $this->dia('-5 days'));
        if ($conTelefono) {
            $this->registrarTelefono($encargado);
        }

        return $encargado;
    }

    private function registrarTelefono($usuarioId)
    {
        DB::table('dispositivos')->insert([
            'user_id' => $usuarioId, 'direccion' => "direccion-de-prueba-$usuarioId",
            'sesion_huella' => str_repeat('a', 64), 'visto_en' => date('Y-m-d H:i:s'),
        ]);
    }

    private function entrarComo($rol)
    {
        $id = $this->crearPersona("Rol $rol", $rol);
        $this->actingAs(User::find($id));

        return $id;
    }

    private function familias($filtro = '')
    {
        $this->entrarComo(2);
        $this->pedirWeb('GET', "familias$filtro");
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    /** @return array las opciones, de arriba abajo, y la que viene elegida */
    private function filtroDeCiclo()
    {
        $this->entrarComo(2);
        $this->pedirWeb('GET', 'pantalla');
        $html = $this->response->getContent();
        $this->assertSame(1, preg_match('~<select[^>]*id="avisos-ciclo".*?</select>~s', $html, $filtro));
        preg_match_all('~<option value="(\w+)"~', $filtro[0], $opciones);
        preg_match('~<option value="(\w+)" selected~', $filtro[0], $elegida);

        return [array_map(function ($valor) {
            return $valor === 'todos' ? $valor : (int) $valor;
        }, $opciones[1]), $elegida[1]];
    }

    private function porEncargado()
    {
        $familias = $this->familias();

        return array_combine(array_column(array_column($familias, 'encargado'), 'id'), $familias);
    }

    private function avisar(array $encargados)
    {
        $this->pedirWeb('POST', '', ['encargados' => $encargados]);
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    /** El cuerpo va en JSON, como lo manda la pantalla. */
    private function pedirWeb($metodo, $ruta, array $datos = [])
    {
        $this->call($metodo, rtrim("/avisos-pago/$ruta", '/'), [], [], [],
            self::AJAX + ['CONTENT_TYPE' => 'application/json'], $metodo === 'GET' ? null : json_encode($datos));
    }
}
