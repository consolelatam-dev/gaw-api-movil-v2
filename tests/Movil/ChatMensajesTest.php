<?php

use App\Movil\Nucleo\Chat\Conversaciones;
use App\Movil\Nucleo\Chat\Mensajes;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/ClasesDePrueba.php';
require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

class ChatMensajesTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as private prepararBase;
    }

    const NUMERO = '7c2e4a10-5b7e-4c57-9d0e-2f1f0a6f9b11';

    protected function setUp()
    {
        $this->prepararBase();
        config(['movil.chat' => true]);
    }

    public function testLoQueUnoEnviaElOtroLoLee()
    {
        list($mario, $luis, $chat) = $this->conversacion();

        $pregunta = $this->envia($luis, $chat, '¿Hay tarea?');
        $respuesta = $this->envia($mario, $chat, 'Sí, la página 40');

        $this->assertSame(['¿Hay tarea?', true], [$pregunta['texto'], $pregunta['mio']]);
        $this->assertSame([
            'mensajes' => [['mio' => false] + $pregunta, $respuesta], 'hay_mas' => false, 'solo_lectura' => false,
        ], $this->ordenado($this->lee($mario, $chat)));
        $this->assertSame([true, false], array_column($this->lee($luis, $chat)['mensajes'], 'mio'));
    }

    public function testSumaSinLeerSoloAlOtroYLeerNoLoCambia()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->envia($luis, $chat, 'Uno');
        $ultimo = $this->envia($luis, $chat, 'Dos')['id'];

        $this->lee($mario, $chat);

        $this->assertSame([$ultimo, 0, 0, null], $this->participante($chat, $luis));
        $this->assertSame([$ultimo, 0, 2, null], $this->participante($chat, $mario));
    }

    public function testNadieLeeNiEscribeEnLoAjeno()
    {
        list(, $luis, $chat, $clase) = $this->conversacion();
        $beto = $this->alumnoEn($this->fichaDe($luis), 'Beto');
        $this->ponerNotas($this->fichaDe($beto), $clase, []);
        $rosa = $this->crearPersona('Rosa', 3);

        foreach ([$beto, $rosa] as $ajeno) {
            foreach ([$chat, 999999999] as $id) {
                $this->pedir($ajeno, "chats/$id/mensajes");
                $this->comprobarError(404, 'conversacion_no_encontrada');
                $this->noEnvia($ajeno, $id, ['texto' => 'Hola'], 404, 'conversacion_no_encontrada');
            }
        }
        $this->assertSame(0, DB::table('chat_mensajes')->count());
    }

    /** Cada caso deja de ser contacto: los dos leen, nadie escribe. */
    public function testCerradaSeLeePeroNoSeEscribe()
    {
        $cambios = [
            'retirado' => ['ficha_inscripciones', ['estado' => 0]],
            'clase apagada' => ['docente_cursos', ['estado' => 0]],
            'cambió el docente' => ['docente_cursos', ['user_id' => $this->crearPersona('Rosa', 3)]],
            'curso que ya no le sale' => ['notas', ['deleted_at' => '2026-03-01 08:00:00']],
        ];
        foreach ($cambios as $caso => list($tabla, $cambio)) {
            list($mario, $luis, $chat, $clase) = $this->conversacion();
            $this->envia($luis, $chat, 'Antes');
            $columna = $tabla === 'notas' ? 'docente_curso_id' : 'id';
            DB::table($tabla)->where($columna, $tabla === 'ficha_inscripciones' ? $this->fichaDe($luis) : $clase)
                ->update($cambio);

            foreach ([$luis, $mario] as $quien) {
                $pagina = $this->lee($quien, $chat);
                $this->assertTrue($pagina['solo_lectura'], $caso);
                $this->assertCount(1, $pagina['mensajes'], $caso);
                $this->noEnvia($quien, $chat, ['texto' => 'Después'], 409, 'conversacion_cerrada');
            }
        }
    }

    public function testLaDelAnioPasadoQuedaSoloParaLeer()
    {
        list(, $luis, $ficha) = $this->familia('Luis', $this->anio() - 1);
        $mario = $this->crearPersona('Mario', 3);
        $chat = $this->abierta($this->curso($ficha, 'Lectura', ['user_id' => $mario]), $luis, $mario);

        $this->assertTrue($this->lee($luis, $chat)['solo_lectura']);
        $this->noEnvia($mario, $chat, ['texto' => 'Hola'], 409, 'conversacion_cerrada');
    }

    public function testElDocenteNuevoNoLeeLoDelAnterior()
    {
        list(, , $chat, $clase) = $this->conversacion();
        $rosa = $this->crearPersona('Rosa', 3);
        DB::table('docente_cursos')->where('id', $clase)->update(['user_id' => $rosa]);

        $this->pedir($rosa, "chats/$chat/mensajes");
        $this->comprobarError(404, 'conversacion_no_encontrada');
    }

    public function testReenviarNoLoGuardaDosVeces()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $primero = $this->envia($luis, $chat, 'Hola', self::NUMERO);

        $this->assertSame($primero, $this->envia($luis, $chat, 'Hola', self::NUMERO, 200));
        $this->assertSame($primero, $this->envia($luis, $chat, 'Otro texto', strtoupper(self::NUMERO), 200));
        $this->assertSame(1, DB::table('chat_mensajes')->count());
        $this->assertSame(1, $this->participante($chat, $mario)[2]);
        // El número es de cada persona: el otro puede coincidir
        $this->envia($mario, $chat, 'Buenas', self::NUMERO);
    }

    public function testReenviarSirveAunqueYaSeHayaCerrado()
    {
        list(, $luis, $chat, $clase) = $this->conversacion();
        $primero = $this->envia($luis, $chat, 'Hola', self::NUMERO);
        DB::table('docente_cursos')->where('id', $clase)->update(['estado' => 0]);

        $this->assertSame($primero, $this->envia($luis, $chat, 'Hola', self::NUMERO, 200));
    }

    public function testUnNumeroUsadoEnOtraConversacionSeRechaza()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $arte = $this->curso($this->fichaDe($luis), 'Arte', ['user_id' => $mario]);
        $otro = $this->abierta($arte, $luis, $mario);
        $this->envia($luis, $chat, 'Hola', self::NUMERO);

        $this->noEnvia($luis, $otro, ['texto' => 'Hola', 'numero_unico' => self::NUMERO], 422, 'datos_invalidos');
        $this->assertSame('numero_unico', $this->cuerpo()['error']['campo']);
        $this->assertSame(1, DB::table('chat_mensajes')->count());
    }

    /** El mismo envío llega dos veces a la vez: los dos pasaron la primera consulta. */
    public function testSiElMismoEnvioLlegaDosVecesALaVezQuedaUno()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $conversacion = app(Conversaciones::class)->buscar($chat);
        $mensajes = app(Mensajes::class);

        $uno = $mensajes->guardar($conversacion, $luis, 'Hola', self::NUMERO, new DateTimeImmutable());
        $dos = $mensajes->guardar($conversacion, $luis, 'Hola', self::NUMERO, new DateTimeImmutable());

        $this->assertSame([true, false], [$uno['nuevo'], $dos['nuevo']]);
        $this->assertSame($uno['mensaje']->id, $dos['mensaje']->id);
        $this->assertSame(1, $this->participante($chat, $mario)[2]);
    }

    public function testElMensajeTreintaYUnoEnUnMinutoEspera()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $otro = $this->abierta($this->curso($this->fichaDe($luis), 'Arte', ['user_id' => $mario]), $luis, $mario);
        // Ni los rechazados ni los reenvíos cuentan
        for ($i = 0; $i < 31; $i++) {
            $this->noEnvia($luis, $chat, ['texto' => ''], 422, 'mensaje_vacio');
        }
        $this->envia($luis, $chat, 'Primero', self::NUMERO);
        for ($i = 0; $i < 31; $i++) {
            $this->envia($luis, $chat, 'Primero', self::NUMERO, 200);
        }
        for ($i = 2; $i <= 30; $i++) {
            $this->envia($luis, $i % 2 ? $chat : $otro, "Mensaje $i");
        }

        $this->noEnvia($luis, $otro, ['texto' => 'Treinta y uno'], 429, 'demasiados_intentos');
        $espera = (int) $this->response->headers->get('Retry-After');
        $this->assertTrue($espera >= 1 && $espera <= 60, "Espera: $espera");
        $this->assertSame(30, DB::table('chat_mensajes')->count());
        // El límite es de cada persona, y un reenvío contesta igual
        $this->envia($mario, $chat, 'Yo sí puedo');
        $this->envia($luis, $chat, 'Primero', self::NUMERO, 200);
    }

    public function testElTextoSeGuardaSinEspaciosAlrededorYConSusSaltosDeLinea()
    {
        list(, $luis, $chat) = $this->conversacion();

        $this->assertSame("Hola\n\n¿Hay tarea?", $this->envia($luis, $chat, " \n Hola\n\n¿Hay tarea? \n")['texto']);
        $largo = str_repeat('ñ', 1000);
        $this->assertSame($largo, $this->envia($luis, $chat, $largo)['texto']);
        $this->assertSame('0', $this->envia($luis, $chat, '0')['texto']);
    }

    public function testUnTextoQueNoSirveSeRechaza()
    {
        list(, $luis, $chat) = $this->conversacion();
        $casos = [
            ['', 'mensaje_vacio'], [" \n\t ", 'mensaje_vacio'], ["\u{00A0}\u{200B}", 'mensaje_vacio'],
            [str_repeat('ñ', 1001), 'texto_largo'], ['Hola 😀', 'texto_con_emoji'],
            [null, 'datos_invalidos'], [5, 'datos_invalidos'], [['Hola'], 'datos_invalidos'],
        ];
        foreach ($casos as list($texto, $codigo)) {
            $this->noEnvia($luis, $chat, ['texto' => $texto], 422, $codigo);
        }
        $this->assertSame(0, DB::table('chat_mensajes')->count());
    }

    public function testUnNumeroMalHechoSeRechaza()
    {
        list(, $luis, $chat) = $this->conversacion();
        foreach ([null, '', 5, 'abc', self::NUMERO . '0', [self::NUMERO]] as $numero) {
            $this->noEnvia($luis, $chat, ['texto' => 'Hola', 'numero_unico' => $numero], 422, 'datos_invalidos');
            $this->assertSame('numero_unico', $this->cuerpo()['error']['campo']);
        }
    }

    public function testLlegaDeATreintaHaciaAtrasYHaciaAdelante()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $ids = [];
        for ($i = 1; $i <= 61; $i++) {
            $ids[] = DB::table('chat_mensajes')->insertGetId([
                'conversacion_id' => $chat, 'autor_id' => $luis, 'texto' => "Mensaje $i",
                'numero_unico' => sprintf('00000000-0000-4000-8000-%012d', $i), 'enviado_en' => date('Y-m-d H:i:s'),
            ]);
        }
        $casos = [
            ['', array_slice($ids, 31), true],
            ["?antes_de=$ids[31]", array_slice($ids, 1, 30), true],
            ["?antes_de=$ids[30]", array_slice($ids, 0, 30), false],
            ["?antes_de=$ids[0]", [], false],
            ["?despues_de=$ids[0]", array_slice($ids, 1, 30), true],
            ["?despues_de=$ids[30]", array_slice($ids, 31), false],
            ["?despues_de=$ids[60]", [], false],
        ];
        foreach ($casos as list($consulta, $esperados, $hayMas)) {
            $pagina = $this->lee($mario, $chat, $consulta);
            $this->assertSame($esperados, array_column($pagina['mensajes'], 'id'), $consulta);
            $this->assertSame($hayMas, $pagina['hay_mas'], $consulta);
        }
    }

    public function testUnaPaginaMalPedidaSeRechaza()
    {
        list(, $luis, $chat) = $this->conversacion();
        foreach (['antes_de=0', 'antes_de=abc', 'despues_de=-1', 'despues_de=', 'antes_de=5&despues_de=2'] as $consulta) {
            $this->pedir($luis, "chats/$chat/mensajes?$consulta");
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testElEncargadoYElChatApagado()
    {
        list(, $luis, $chat) = $this->conversacion();
        $encargado = $this->crearPersona('Encargado', 6);
        $this->pedir($encargado, "chats/$chat/mensajes");
        $this->comprobarError(403, 'sin_permiso');
        $this->noEnvia($encargado, $chat, ['texto' => 'Hola'], 403, 'sin_permiso');

        config(['movil.chat' => false]);
        DB::enableQueryLog();
        $this->pedir($luis, "chats/$chat/mensajes");
        $this->comprobarError(404, 'chat_apagado');
        $this->noEnvia($luis, $chat, ['texto' => 'Hola'], 404, 'chat_apagado');
        $this->assertNotContains('chat_', implode("\n", array_column(DB::getQueryLog(), 'query')));
    }

    public function testSinSesionNoContesta()
    {
        $this->json('GET', '/mobile/v2/chats/1/mensajes');
        $this->comprobarError(401, 'sesion_invalida');
        $this->json('POST', '/mobile/v2/chats/1/mensajes', ['texto' => 'Hola']);
        $this->comprobarError(401, 'sesion_invalida');
    }

    /** @return array [id del docente, id del alumno, id de la conversación, id de la clase] */
    private function conversacion()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');

        return [$mario, $luis, $this->abierta($clase, $luis, $mario), $clase];
    }

    private function abierta($claseId, $alumnoId, $docenteId)
    {
        $id = DB::table('chat_conversaciones')->insertGetId([
            'docente_curso_id' => $claseId, 'alumno_id' => $alumnoId, 'docente_id' => $docenteId,
            'creada_en' => date('Y-m-d H:i:s'),
        ]);
        DB::table('chat_participantes')->insert([
            ['conversacion_id' => $id, 'user_id' => $alumnoId], ['conversacion_id' => $id, 'user_id' => $docenteId],
        ]);

        return $id;
    }

    private function mandar($usuarioId, $chatId, array $pedido)
    {
        $this->json('POST', "/mobile/v2/chats/$chatId/mensajes", $pedido + ['numero_unico' => $this->numeroNuevo()], [
            'Authorization' => 'Bearer ' . $this->token($usuarioId),
        ]);
    }

    private function envia($usuarioId, $chatId, $texto, $numero = null, $estado = 201)
    {
        $this->mandar($usuarioId, $chatId, ['texto' => $texto, 'numero_unico' => $numero ?: $this->numeroNuevo()]);
        $this->assertResponseStatus($estado);

        return $this->cuerpo();
    }

    private function noEnvia($usuarioId, $chatId, array $pedido, $estado, $codigo)
    {
        $this->mandar($usuarioId, $chatId, $pedido);
        $this->comprobarError($estado, $codigo);
    }

    private function lee($usuarioId, $chatId, $consulta = '')
    {
        $this->pedir($usuarioId, "chats/$chatId/mensajes$consulta");
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function numeroNuevo()
    {
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));
    }

    /** Las llaves de cada mensaje en el orden en que se comparan. */
    private function ordenado(array $pagina)
    {
        $pagina['mensajes'][0] = ['mio' => $pagina['mensajes'][0]['mio']] + $pagina['mensajes'][0];

        return $pagina;
    }

    /** @return array [ultimo_id, leido_hasta, sin_leer, avisar_desde] */
    private function participante($chatId, $usuarioId)
    {
        $fila = DB::table('chat_participantes')->where(['conversacion_id' => $chatId, 'user_id' => $usuarioId])->first();

        return [(int) $fila->ultimo_id, (int) $fila->leido_hasta, (int) $fila->sin_leer, $fila->avisar_desde];
    }
}
