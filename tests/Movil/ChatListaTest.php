<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/ChatsDePrueba.php';
require_once __DIR__ . '/ClasesDePrueba.php';
require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

class ChatListaTest extends TestCase
{
    use ChatsDePrueba;
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as private prepararBase;
    }

    protected function setUp()
    {
        $this->prepararBase();
        config(['movil.chat' => true]);
    }

    public function testCadaUnoVeLaConversacionConElNombreDelOtro()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $ultimo = $this->envia($luis, $chat, '¿Hay tarea?');

        $fila = [
            'id' => $chat, 'curso' => 'Lectura', 'grado' => 'Tercero A', 'ciclo' => $this->anio(),
            'con' => 'Luis Pérez', 'sin_leer' => 1, 'solo_lectura' => false, 'ultimo' => ['mio' => false] + $ultimo,
        ];
        $this->assertEquals(['chats' => [$fila], 'hay_mas' => false], $this->lista($mario));
        $this->assertEquals(
            [['con' => 'Mario Pérez', 'sin_leer' => 0, 'ultimo' => $ultimo] + $fila], $this->lista($luis)['chats']
        );
    }

    public function testVaPrimeroLaDelUltimoMensajeSeaDeQuienSea()
    {
        list($mario, $luis, $lectura) = $this->conversacion();
        $arte = $this->otroChat($mario, $luis, 'Arte');
        $vacia = $this->otroChat($mario, $luis, 'Música');

        $this->envia($luis, $lectura, 'Uno');
        $this->envia($luis, $arte, 'Dos');
        $this->assertSame([$arte, $lectura], $this->ids($luis));

        $this->envia($mario, $lectura, 'Tres');
        $this->assertSame([$lectura, $arte], $this->ids($luis));
        $this->assertSame([$lectura, $arte], $this->ids($mario));
        $this->assertNotContains($vacia, $this->ids($luis));
    }

    public function testNadieVeLasAjenas()
    {
        list(, $luis, $chat) = $this->conversacion();
        $this->envia($luis, $chat, 'Hola');

        $this->assertSame([], $this->ids($this->alumnoEn($this->fichaDe($luis), 'Beto')));
        $this->assertSame([], $this->ids($this->crearPersona('Rosa', 3)));
    }

    /** La lista y la conversación tienen que decir lo mismo. */
    public function testSoloLecturaDiceLoMismoQueLaConversacion()
    {
        $rosa = $this->crearPersona('Rosa', 3);
        $cambios = [
            'nada' => ['docente_cursos', []],
            'retirado' => ['ficha_inscripciones', ['estado' => 0]],
            'clase apagada' => ['docente_cursos', ['estado' => 0]],
            'cambió el docente' => ['docente_cursos', ['user_id' => $rosa]],
            'curso que ya no le sale' => ['notas', ['deleted_at' => '2026-03-01 08:00:00']],
            'docente de baja' => ['users', ['deleted_at' => '2026-03-01 08:00:00']],
        ];
        foreach ($cambios as $caso => list($tabla, $cambio)) {
            list($mario, $luis, $chat, $clase) = $this->conversacion();
            $abierta = $this->otroChat($mario, $luis, 'Arte');
            $this->envia($luis, $chat, 'Hola');
            $this->envia($luis, $abierta, 'Hola');
            $ids = [
                'docente_cursos' => ['id', $clase], 'ficha_inscripciones' => ['id', $this->fichaDe($luis)],
                'notas' => ['docente_curso_id', $clase], 'users' => ['id', $mario],
            ];
            if ($cambio) {
                DB::table($tabla)->where($ids[$tabla][0], $ids[$tabla][1])->update($cambio);
            }

            $lista = $this->lista($luis)['chats'];
            $this->assertSame([$abierta, $chat], array_column($lista, 'id'), $caso);
            foreach ($lista as $fila) {
                $this->pedir($luis, "chats/$fila[id]/mensajes");
                $this->assertSame($this->cuerpo()['solo_lectura'], $fila['solo_lectura'], $caso);
                $this->assertSame('Mario Pérez', $fila['con'], $caso);
            }
            $this->assertSame($caso !== 'nada', $lista[1]['solo_lectura'], $caso);
        }
    }

    public function testLaDelAnioPasadoSaleConSuAnioYSoloParaLeer()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $ficha = $this->inscribir($luis, $this->anio() - 1);
        $vieja = $this->abierta($this->curso($ficha, 'Lectura', ['user_id' => $mario]), $luis, $mario);
        $this->ponerMensaje($vieja, $mario, 'Del año pasado');
        $this->envia($mario, $chat, 'De este');

        $lista = $this->lista($luis)['chats'];
        $this->assertSame([$this->anio(), $this->anio() - 1], array_column($lista, 'ciclo'));
        $this->assertSame([false, true], array_column($lista, 'solo_lectura'));
        $this->assertSame(['Lectura', 'Lectura'], array_column($lista, 'curso'));
    }

    public function testLleganDeATreinta()
    {
        list($mario, $luis) = $this->conversacion();
        $esperados = [];
        for ($i = 1; $i <= 61; $i++) {
            $chat = $this->otroChat($mario, $luis, "Curso $i");
            $esperados[] = [$chat, $this->ponerMensaje($chat, $luis, 'Hola')];
        }
        $esperados = array_reverse($esperados);

        $vistos = [];
        $consulta = '';
        foreach ([[30, true], [30, true], [1, false]] as list($cuantos, $hayMas)) {
            $pagina = $this->lista($mario, $consulta);
            $this->assertCount($cuantos, $pagina['chats']);
            $this->assertSame($hayMas, $pagina['hay_mas']);
            foreach ($pagina['chats'] as $fila) {
                $vistos[] = [$fila['id'], $fila['ultimo']['id']];
            }
            $consulta = '?antes_de=' . end($vistos)[1];
        }
        $this->assertSame($esperados, $vistos);
        $this->assertSame(['chats' => [], 'hay_mas' => false], $this->lista($mario, $consulta));
    }

    public function testUnaPaginaMalPedidaSeRechaza()
    {
        list(, $luis) = $this->conversacion();
        foreach (['0', 'abc', '-1', ''] as $valor) {
            $this->pedir($luis, "chats?antes_de=$valor");
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testMarcarBajaLoMioYNoLoDelOtro()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->envia($mario, $chat, 'Hola');
        $dos = $this->envia($luis, $chat, 'Dos')['id'];
        $tres = $this->envia($luis, $chat, 'Tres')['id'];
        $deLuis = $this->participante($chat, $luis);

        $this->marca($mario, $chat, $dos);
        $this->assertSame([$tres, $dos, 1, null], $this->participante($chat, $mario));
        $this->marca($mario, $chat, $tres);
        $this->assertSame([$tres, $tres, 0, null], $this->participante($chat, $mario));

        $this->assertSame($deLuis, $this->participante($chat, $luis));
        $this->assertSame(0, $this->lista($mario)['chats'][0]['sin_leer']);
        $this->pedir($mario, 'chats/sin-leer');
        $this->assertSame(0, $this->cuerpo()['sin_leer']);
    }

    public function testNuncaRetrocede()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $uno = $this->envia($luis, $chat, 'Uno')['id'];
        $dos = $this->envia($luis, $chat, 'Dos')['id'];

        $this->marca($mario, $chat, $dos);
        $this->marca($mario, $chat, $uno);

        $this->assertSame([$dos, $dos, 0, null], $this->participante($chat, $mario));
    }

    public function testUnNumeroDeMasValeComoElUltimo()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->marca($mario, $chat, 999999999);
        $this->assertSame([0, 0, 0, null], $this->participante($chat, $mario));

        $uno = $this->envia($luis, $chat, 'Uno')['id'];
        $this->marca($mario, $chat, 999999999);
        $this->assertSame([$uno, $uno, 0, null], $this->participante($chat, $mario));

        $dos = $this->envia($luis, $chat, 'Dos')['id'];
        $this->assertSame(1, $this->participante($chat, $mario)[2]);
        $this->marca($mario, $chat, $dos);
        $this->assertSame([$dos, $dos, 0, null], $this->participante($chat, $mario));
    }

    public function testResponderNoMarcaNada()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->envia($luis, $chat, 'Uno');
        $this->envia($mario, $chat, 'Respuesta');

        $this->assertSame([0, 1], array_slice($this->participante($chat, $mario), 1, 2));
    }

    public function testTambienSeMarcaUnaDeSoloLectura()
    {
        list($mario, $luis, $chat, $clase) = $this->conversacion();
        $uno = $this->envia($mario, $chat, 'Uno')['id'];
        DB::table('docente_cursos')->where('id', $clase)->update(['estado' => 0]);

        $this->marca($luis, $chat, $uno);
        $this->assertSame(0, $this->participante($chat, $luis)[2]);
    }

    public function testNadieMarcaLoAjenoNiConUnNumeroMalo()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $uno = $this->envia($luis, $chat, 'Uno')['id'];
        $beto = $this->alumnoEn($this->fichaDe($luis), 'Beto');

        foreach ([$chat, 999999999] as $id) {
            $this->mandaLeido($beto, $id, ['hasta' => $uno]);
            $this->comprobarError(404, 'conversacion_no_encontrada');
        }
        foreach ([[], ['hasta' => null], ['hasta' => 0], ['hasta' => -1], ['hasta' => "$uno"], ['hasta' => [1]]] as $pedido) {
            $this->mandaLeido($mario, $chat, $pedido);
            $this->comprobarError(422, 'datos_invalidos');
            $this->assertSame('hasta', $this->cuerpo()['error']['campo']);
        }
        $this->assertSame([$uno, 0, 1, null], $this->participante($chat, $mario));
    }

    public function testElEncargadoElChatApagadoYSinSesion()
    {
        list(, $luis, $chat) = $this->conversacion();
        $encargado = $this->crearPersona('Encargado', 6);
        $this->pedir($encargado, 'chats');
        $this->comprobarError(403, 'sin_permiso');
        $this->mandaLeido($encargado, $chat, ['hasta' => 1]);
        $this->comprobarError(403, 'sin_permiso');

        config(['movil.chat' => false]);
        DB::enableQueryLog();
        $this->pedir($luis, 'chats');
        $this->comprobarError(404, 'chat_apagado');
        $this->mandaLeido($luis, $chat, ['hasta' => 1]);
        $this->comprobarError(404, 'chat_apagado');
        $this->assertNotContains('chat_', implode("\n", array_column(DB::getQueryLog(), 'query')));

        $this->json('GET', '/mobile/v2/chats');
        $this->comprobarError(401, 'sesion_invalida');
        $this->json('PUT', '/mobile/v2/chats/1/leido', ['hasta' => 1]);
        $this->comprobarError(401, 'sesion_invalida');
    }

    private function lista($usuarioId, $consulta = '')
    {
        $this->pedir($usuarioId, "chats$consulta");
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function ids($usuarioId)
    {
        return array_column($this->lista($usuarioId)['chats'], 'id');
    }

    private function otroChat($docenteId, $alumnoId, $curso)
    {
        $clase = $this->curso($this->fichaDe($alumnoId), $curso, ['user_id' => $docenteId]);

        return $this->abierta($clase, $alumnoId, $docenteId);
    }

    /** Directo en la base, para una conversación cerrada o para pasar el límite por minuto. */
    private function ponerMensaje($chatId, $autorId, $texto)
    {
        $id = DB::table('chat_mensajes')->insertGetId([
            'conversacion_id' => $chatId, 'autor_id' => $autorId, 'texto' => $texto,
            'numero_unico' => $this->numeroNuevo(), 'enviado_en' => date('Y-m-d H:i:s'),
        ]);
        DB::table('chat_participantes')->where('conversacion_id', $chatId)->update(['ultimo_id' => $id]);

        return $id;
    }

    private function marca($usuarioId, $chatId, $hasta)
    {
        $this->mandaLeido($usuarioId, $chatId, ['hasta' => $hasta]);
        $this->assertResponseStatus(204);
    }

    private function mandaLeido($usuarioId, $chatId, array $pedido)
    {
        $this->json('PUT', "/mobile/v2/chats/$chatId/leido", $pedido, [
            'Authorization' => 'Bearer ' . $this->token($usuarioId),
        ]);
    }
}
