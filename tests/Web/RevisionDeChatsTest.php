<?php

use App\Movil\Nucleo\Chat\Mensajes;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/ChatsDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

class RevisionDeChatsTest extends TestCase
{
    use ChatsDePrueba;
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as private prepararBase;
    }
    use UsuariosDePrueba;

    const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest', 'HTTP_ACCEPT' => 'application/json'];
    const MOTIVO = 'Queja de la mamá';

    protected function setUp()
    {
        $this->prepararBase();
        config(['movil.chat' => true]);
    }

    public function testSoloEntraElAdministrador()
    {
        list(, $luis, $chat) = $this->conversacionCon(['Hola']);
        $revision = $this->revisionDe($chat, $this->usuario(1)->id);
        $rutas = [
            ['GET', 'pantalla'], ['GET', 'alumnos?texto=luis'], ['GET', "alumnos/$luis"],
            ['GET', "revisiones/$revision/mensajes?antes_de=999999999"], ['POST', $chat],
        ];
        foreach ($rutas as list($metodo, $ruta)) {
            $this->ajax($metodo, $ruta, ['motivo' => self::MOTIVO]);
            $this->assertResponseStatus(401);
        }
        foreach ([2, 3, 4, 5, 6, 7] as $rol) {
            $this->comoRol($rol);
            foreach ($rutas as list($metodo, $ruta)) {
                $this->ajax($metodo, $ruta, ['motivo' => self::MOTIVO]);
                $this->assertResponseStatus(403);
                $this->assertNotContains('Hola', $this->response->getContent());
            }
        }
        $this->assertSame(1, DB::table('chat_revisiones')->count());

        $this->comoRol(1);
        foreach (array_slice($rutas, 0, 3) as list($metodo, $ruta)) {
            $this->ajax($metodo, $ruta);
            $this->assertResponseStatus(200);
        }
    }

    public function testNiElAlumnoNiElDocenteDeLaConversacionEntranPorAqui()
    {
        list($mario, $luis, $chat) = $this->conversacionCon(['Hola']);
        foreach ([$mario, $luis] as $id) {
            $this->actingAs(App\User::find($id));
            $this->ajax('POST', $chat, ['motivo' => self::MOTIVO]);
            $this->assertResponseStatus(403);
        }
    }

    public function testOtraPaginaNoPuedeRegistrarUnaRevisionANombreDelAdministrador()
    {
        list(, , $chat) = $this->conversacionCon(['Hola']);
        $this->comoRol(1);

        $this->call('POST', "/ws/web/chat-revision/$chat", ['motivo' => self::MOTIVO]);

        $this->assertResponseStatus(403);
        $this->assertSame(0, DB::table('chat_revisiones')->count());
    }

    public function testBuscaAlumnosPorNombreOCarnetTambienDeBaja()
    {
        list($mario, $luis) = $this->conversacionCon(['Hola']);
        DB::table('users')->where('id', $luis)->update(['carnet' => 'C-778', 'deleted_at' => '2026-03-01 08:00:00']);
        $esperado = [[
            'id' => $luis, 'nombre' => 'Luis Pérez', 'carnet' => 'C-778', 'de_baja' => true, 'conversaciones' => 1,
        ]];
        $this->comoRol(1);

        foreach (['Luis', 'pérez luis', 'C-778'] as $texto) {
            $this->assertSame($esperado, $this->alumnos($texto), $texto);
        }
        $this->assertSame([], $this->alumnos('Mario'));
        $this->assertSame([], $this->alumnos('%%%'));
        foreach (['', 'lu', '  l  '] as $texto) {
            $this->ajax('GET', 'alumnos?texto=' . urlencode($texto));
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testVeLasConversacionesSinNingunTexto()
    {
        list($mario, $luis, $chat) = $this->conversacionCon(['Un secreto', 'Otro secreto']);
        $vacia = $this->abierta($this->curso($this->fichaDe($luis), 'Arte', ['user_id' => $mario]), $luis, $mario);
        $ficha = $this->inscribir($luis, $this->anio() - 1);
        $vieja = $this->abierta($this->curso($ficha, 'Lectura', ['user_id' => $mario]), $luis, $mario);
        $this->ponerMensaje($vieja, $mario, 'Del año pasado');
        $this->conversacionDe('Beto');
        DB::table('users')->where('id', $mario)->update(['deleted_at' => '2026-03-01 08:00:00']);
        $this->comoRol(1);

        $chats = $this->conversaciones($luis);

        $this->assertSame([$vieja, $chat], array_column($chats, 'id'));
        $this->assertNotContains($vacia, array_column($chats, 'id'));
        $this->assertSame([$this->anio() - 1, $this->anio()], array_column($chats, 'ciclo'));
        $this->assertSame(['Mario Pérez', 'Mario Pérez'], array_column($chats, 'docente'));
        $this->assertSame([1, 2], array_column($chats, 'mensajes'));
        $this->assertSame(['Lectura', 'Tercero A', []], [$chats[1]['curso'], $chats[1]['grado'], $chats[1]['revisiones']]);
        $this->assertNotContains('secreto', $this->response->getContent());
        $this->assertNotContains('Del año', json_encode($chats, JSON_UNESCAPED_UNICODE));
    }

    public function testAlAbrirQuedaRegistradaYDevuelveLosMensajes()
    {
        list($mario, $luis, $chat) = $this->conversacionCon(['¿Hay tarea?']);
        $this->ponerMensaje($chat, $mario, 'Sí');
        $marta = $this->usuario(1);
        $this->actingAs($marta);

        $abierta = $this->abrir($chat, '  ' . self::MOTIVO . '  ');

        $this->assertSame(['alumno', 'docente'], array_column($abierta['mensajes'], 'de'));
        $this->assertSame(['¿Hay tarea?', 'Sí'], array_column($abierta['mensajes'], 'texto'));
        $this->assertFalse($abierta['hay_mas']);
        $this->assertContains('no-store', $this->response->headers->get('Cache-Control'));
        $this->seeInDatabase('chat_revisiones', [
            'id' => $abierta['revision'], 'conversacion_id' => $chat, 'revisada_por' => $marta->id, 'motivo' => self::MOTIVO,
        ]);
    }

    public function testSinUnMotivoNoAbreNiRegistra()
    {
        list(, , $chat) = $this->conversacionCon(['Hola']);
        $this->comoRol(1);
        $casos = [
            'motivo_corto' => [null, '', 'queja', '         .', "queja\u{200B}\u{200B}\u{200B}\u{200B}\u{200B}\u{200B}", 'a b c d e f'],
            'texto_largo' => [str_repeat('a', 256)],
            'texto_con_emoji' => ['Queja de la mamá 😡'],
            'datos_invalidos' => [['Queja de la mamá']],
        ];
        foreach ($casos as $codigo => $motivos) {
            foreach ($motivos as $motivo) {
                $this->ajax('POST', $chat, ['motivo' => $motivo]);
                $this->comprobarError(422, $codigo);
                $this->assertNotContains('Hola', $this->response->getContent());
            }
        }
        $this->ajax('POST', $chat);
        $this->comprobarError(422, 'motivo_corto');
        $this->assertSame(0, DB::table('chat_revisiones')->count());

        $this->abrir($chat, 'abcdefghij');
        $this->abrir($chat, str_repeat('ñ', 255));
        $this->assertSame(2, DB::table('chat_revisiones')->count());
    }

    public function testQuedaRegistradaAunqueLaLecturaFalle()
    {
        list(, , $chat) = $this->conversacionCon(['Hola']);
        $marta = $this->usuario(1);
        $this->actingAs($marta);
        $mensajes = $this->createMock(Mensajes::class);
        $mensajes->method('anteriores')->willReturnCallback(function () use ($chat) {
            // Ya estaba guardada antes de leer, y en ese momento no hay una transacción abierta que la pueda deshacer
            $this->assertSame(1, DB::table('chat_revisiones')->where('conversacion_id', $chat)->count());
            $this->assertSame(1, DB::transactionLevel(), 'Solo la transacción de la prueba');
            throw new RuntimeException('Se cayó la lectura');
        });
        $this->app->instance(Mensajes::class, $mensajes);

        $this->ajax('POST', $chat, ['motivo' => self::MOTIVO]);

        $this->assertResponseStatus(500);
        $this->seeInDatabase('chat_revisiones', ['conversacion_id' => $chat, 'revisada_por' => $marta->id]);
    }

    public function testLosDemasAdministradoresVenQuienLaReviso()
    {
        list(, $luis, $chat) = $this->conversacionCon(['Hola']);
        $marta = $this->crearPersona('Marta', 1);
        $borrada = $this->crearPersona('Rosa', 1);
        $this->revisionDe($chat, $borrada, 'Reclamo del papá', '2026-03-01 09:00:00');
        $this->revisionDe($chat, $marta, self::MOTIVO, '2026-03-03 10:30:00');
        DB::table('users')->where('id', $borrada)->delete();
        $this->comoRol(1);

        $this->assertSame([
            ['quien' => 'Marta Pérez', 'motivo' => self::MOTIVO, 'fecha' => '03/03/2026 10:30'],
            ['quien' => null, 'motivo' => 'Reclamo del papá', 'fecha' => '01/03/2026 09:00'],
        ], $this->conversaciones($luis)[0]['revisiones']);
    }

    public function testVerAnterioresNoPideOtroMotivoNiRegistraOtraVez()
    {
        list(, , $chat, $ids) = $this->conversacionCon(range(1, 70));
        $this->comoRol(1);

        $pagina = $this->abrir($chat);
        $revision = $pagina['revision'];
        $vistos = array_column($pagina['mensajes'], 'id');
        foreach ([[30, true], [10, false]] as list($cuantos, $hayMas)) {
            $this->assertTrue($pagina['hay_mas']);
            $this->ajax('GET', "revisiones/$revision/mensajes?antes_de=$vistos[0]");
            $this->assertResponseStatus(200);
            $pagina = $this->cuerpo();
            $this->assertCount($cuantos, $pagina['mensajes']);
            $this->assertSame($hayMas, $pagina['hay_mas']);
            $vistos = array_merge(array_column($pagina['mensajes'], 'id'), $vistos);
        }

        $this->assertSame($ids, $vistos);
        $this->assertSame(1, DB::table('chat_revisiones')->count());
        foreach (['', '?antes_de=0', '?antes_de=abc'] as $consulta) {
            $this->ajax('GET', "revisiones/$revision/mensajes$consulta");
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testLaRevisionSirveUnaHoraYSoloAQuienLaHizo()
    {
        list(, , $chat) = $this->conversacionCon(['Hola']);
        $marta = $this->usuario(1);
        $vigente = $this->revisionDe($chat, $marta->id, self::MOTIVO, date('Y-m-d H:i:s', time() - 3500));
        $vencida = $this->revisionDe($chat, $marta->id, self::MOTIVO, date('Y-m-d H:i:s', time() - 3700));
        $this->actingAs($marta);

        $this->ajax('GET', "revisiones/$vigente/mensajes?antes_de=999999999");
        $this->assertResponseStatus(200);
        $this->ajax('GET', "revisiones/$vencida/mensajes?antes_de=999999999");
        $this->comprobarError(409, 'revision_vencida');

        $this->comoRol(1);
        foreach ([$vigente, 999999999] as $revision) {
            $this->ajax('GET', "revisiones/$revision/mensajes?antes_de=999999999");
            $this->comprobarError(404, 'conversacion_no_encontrada');
        }
    }

    public function testParaElAlumnoYElDocenteNoCambiaNada()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->envia($luis, $chat, 'Hola');
        $antes = [$this->participante($chat, $mario), $this->participante($chat, $luis), DB::table('chat_mensajes')->count()];
        $this->assertSame(1, $antes[0][2]);
        $this->comoRol(1);

        $this->abrir($chat);

        $this->assertSame(
            $antes, [$this->participante($chat, $mario), $this->participante($chat, $luis), DB::table('chat_mensajes')->count()]
        );
    }

    public function testUnaConversacionQueNoExisteNoSeRegistra()
    {
        $this->comoRol(1);
        $this->ajax('POST', 999999999, ['motivo' => self::MOTIVO]);
        $this->comprobarError(404, 'conversacion_no_encontrada');
        $this->assertSame([], $this->conversaciones(999999999));
    }

    public function testConElChatApagadoNoConsultaSusTablas()
    {
        list(, $luis, $chat) = $this->conversacionCon(['Hola']);
        $revision = $this->revisionDe($chat, $this->usuario(1)->id);
        config(['movil.chat' => false]);
        $this->comoRol(1);
        DB::enableQueryLog();

        $rutas = [
            ['GET', 'alumnos?texto=luis'], ['GET', "alumnos/$luis"], ['POST', $chat],
            ['GET', "revisiones/$revision/mensajes?antes_de=9"],
        ];
        foreach ($rutas as list($metodo, $ruta)) {
            $this->ajax($metodo, $ruta, ['motivo' => self::MOTIVO]);
            $this->comprobarError(404, 'chat_apagado');
        }
        $this->ajax('GET', 'pantalla');
        $this->assertResponseStatus(200);
        $this->assertContains('no tiene el chat encendido', $this->response->getContent());
        $this->assertNotContains('chat_', implode("\n", array_column(DB::getQueryLog(), 'query')));
    }

    /** @return array [id del docente, id del alumno, id de la conversación, ids de los mensajes, todos del alumno] */
    private function conversacionCon(array $textos)
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $ids = [];
        foreach ($textos as $texto) {
            $ids[] = $this->ponerMensaje($chat, $luis, $texto);
        }

        return [$mario, $luis, $chat, $ids];
    }

    private function conversacionDe($nombre)
    {
        list($docente, $clase, $alumno) = $this->docenteConClase($nombre);
        $this->ponerMensaje($this->abierta($clase, $alumno, $docente), $alumno, 'Hola');
    }

    private function revisionDe($chatId, $administradorId, $motivo = self::MOTIVO, $fecha = null)
    {
        return DB::table('chat_revisiones')->insertGetId([
            'conversacion_id' => $chatId, 'revisada_por' => $administradorId, 'motivo' => $motivo,
            'revisada_en' => $fecha ?: date('Y-m-d H:i:s'),
        ]);
    }

    private function abrir($chatId, $motivo = self::MOTIVO)
    {
        $this->ajax('POST', $chatId, ['motivo' => $motivo]);
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function alumnos($texto)
    {
        $this->ajax('GET', 'alumnos?texto=' . urlencode($texto));
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function conversaciones($alumnoId)
    {
        $this->ajax('GET', "alumnos/$alumnoId");
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function ajax($metodo, $ruta, array $datos = [])
    {
        $this->call($metodo, "/ws/web/chat-revision/$ruta", $datos, [], [], self::AJAX);
    }
}
