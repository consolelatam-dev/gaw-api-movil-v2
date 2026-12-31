<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/ChatsDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

class ChatEnLaWebTest extends TestCase
{
    use ChatsDePrueba;
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as private prepararBase;
    }
    use UsuariosDePrueba;

    protected function setUp()
    {
        $this->prepararBase();
        config(['movil.chat' => true]);
    }

    public function testElAlumnoEscribeYElDocenteLoLee()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');

        $contactos = $this->como($luis, 'GET', '/contactos')['contactos'];
        $this->assertSame([$clase, null], [$contactos[0]['clase'], $contactos[0]['chat']]);
        $chat = $this->como($luis, 'POST', '', ['clase' => $clase], 201)['id'];
        $enviado = $this->como($luis, 'POST', "/$chat/mensajes", $this->mensajeNuevo('Hola <b>profe</b>'), 201);

        $this->assertSame(1, $this->como($mario, 'GET', '/sin-leer')['sin_leer']);
        $this->assertSame([$chat, 1], [$this->como($mario, 'GET', '')['chats'][0]['id'], $this->como($mario, 'GET', '')['chats'][0]['sin_leer']]);
        $mensajes = $this->como($mario, 'GET', "/$chat/mensajes")['mensajes'];
        $this->assertSame(['Hola <b>profe</b>', false], [$mensajes[0]['texto'], $mensajes[0]['mio']]);
        $this->como($mario, 'PUT', "/$chat/leido", ['hasta' => $enviado['id']], 204);
        $this->assertSame(0, $this->como($mario, 'GET', '/sin-leer')['sin_leer']);
    }

    public function testElDocenteEscribeASuAlumno()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');

        $this->assertSame($luis, $this->como($mario, 'GET', "/contactos?clase=$clase")['contactos'][0]['alumno']);
        $this->como($mario, 'POST', '', ['clase' => $clase, 'alumno' => $luis], 201);
    }

    public function testReintentarConElMismoNumeroNoDuplica()
    {
        list(, $luis, $chat) = $this->conversacion();
        $pedido = $this->mensajeNuevo('Hola');

        $primero = $this->como($luis, 'POST', "/$chat/mensajes", $pedido, 201);
        $segundo = $this->como($luis, 'POST', "/$chat/mensajes", $pedido, 200);

        $this->assertSame($primero['id'], $segundo['id']);
        $this->assertSame(1, DB::table('chat_mensajes')->count());
    }

    public function testNadieEntraAUnaConversacionAjena()
    {
        list(, $luis, $chat) = $this->conversacion();
        $this->ponerMensaje($chat, $luis, 'Es privado');
        list($otroDocente, , $otroAlumno) = $this->docenteConClase('Beto');

        foreach ([$otroDocente, $otroAlumno] as $intruso) {
            $this->como($intruso, 'GET', "/$chat/mensajes", [], 404);
            $this->como($intruso, 'POST', "/$chat/mensajes", $this->mensajeNuevo('Intruso'), 404);
            $this->como($intruso, 'PUT', "/$chat/leido", ['hasta' => 1], 404);
            $this->assertSame([], $this->como($intruso, 'GET', '')['chats']);
        }
        $this->assertSame(1, DB::table('chat_mensajes')->count());
    }

    public function testElAutorSaleDeLaSesionYNoDelPedido()
    {
        list($mario, $luis, $chat) = $this->conversacion();

        $this->como($luis, 'POST', "/$chat/mensajes", $this->mensajeNuevo('Hola') + ['from' => $mario, 'autor_id' => $mario], 201);

        $this->assertEquals([$luis], DB::table('chat_mensajes')->pluck('autor_id')->all());
    }

    public function testLosDemasRolesNoEntran()
    {
        list(, , $chat) = $this->conversacion();
        foreach ([1, 2, 4, 6, 7] as $rol) {
            $persona = $this->usuario($rol)->id;
            foreach (['', '/pantalla', '/contactos', "/$chat/mensajes"] as $ruta) {
                $this->como($persona, 'GET', $ruta, [], 403);
            }
            $this->assertFalse($this->como($persona, 'GET', '/sin-leer')['activo']);
        }
    }

    public function testSinSesionNoEntra()
    {
        foreach ([['GET', ''], ['GET', '/sin-leer'], ['POST', ''], ['POST', '/pase']] as list($metodo, $ruta)) {
            $this->json($metodo, "/ws/web/chats$ruta");
            $this->assertResponseStatus(401);
        }
    }

    public function testUnFormularioDeOtraPaginaNoEnvia()
    {
        list(, $luis, $chat) = $this->conversacion();

        $this->actingAs(User::find($luis))->call('POST', "/ws/web/chats/$chat/mensajes", $this->mensajeNuevo('Falso'));

        $this->assertResponseStatus(422);
        $this->assertSame(0, DB::table('chat_mensajes')->count());
    }

    public function testElNavegadorNoGuardaCopia()
    {
        list(, $luis, $chat) = $this->conversacion();

        $this->como($luis, 'GET', "/$chat/mensajes");

        $this->assertContains('no-store', $this->response->headers->get('Cache-Control'));
    }

    public function testElPaseEsDelCanalDeQuienTieneLaSesion()
    {
        config(['movil.tiempo_real' => [
            'clave' => str_repeat('k', 32), 'servidor' => 'http://socket.prueba', 'direccion' => 'ws://socket.prueba',
        ]]);
        list(, $luis) = $this->conversacion();

        $pase = $this->como($luis, 'POST', '/pase', ['conexion' => '123.456', 'canal' => 'private-persona-1']);

        $this->assertSame("private-persona-$luis", $pase['canal']);
    }

    public function testConElChatEncendidoSeVeElNuevoYNoElViejo()
    {
        foreach ([3 => 'maestro', 5 => 'estudiante'] as $rol => $quien) {
            $this->comoRol($rol);
            $this->assertContains('#/chats', view('sidebar')->render());
            $this->assertContains('chats-arriba', view('header')->render());
            $this->assertNotContains("contenido-$quien-boton-contactos", $this->tareas());
        }
        foreach ([1, 2, 6] as $rol) {
            $this->comoRol($rol);
            $this->assertNotContains('#/chats', view('sidebar')->render());
            $this->assertNotContains('chats-arriba', view('header')->render());
        }
    }

    public function testConElChatApagadoNoHayNingunChat()
    {
        config(['movil.chat' => false]);
        foreach ([3, 5] as $rol) {
            $persona = $this->usuario($rol);
            $this->actingAs($persona);
            $this->assertNotContains('#/chats', view('sidebar')->render());
            $this->assertNotContains('chats-arriba', view('header')->render());
            $this->assertNotContains('boton-contactos', $this->tareas());
            $this->como($persona->id, 'GET', '', [], 404);
            $this->como($persona->id, 'GET', '/pantalla', [], 404);
        }
    }

    /** @dataProvider rolesConTareas */
    public function testElChatAnteriorYaNoExiste($rol)
    {
        $this->actingAs($this->usuario($rol));
        $this->json('GET', '/ws/web/user-chat');
        $this->assertResponseStatus(404);
        foreach (['user-contacts', 'messages', 'new-message', 'upload-chat-image'] as $ruta) {
            $this->json('POST', "/ws/web/$ruta");
            $this->assertResponseStatus(404);
        }
    }

    public function rolesConTareas()
    {
        return [[3], [5]];
    }

    private function tareas()
    {
        $this->call('GET', '/layouts/e_learning/dashboard');
        $this->assertResponseStatus(200);

        return $this->response->getContent();
    }

    private function mensajeNuevo($texto)
    {
        return ['texto' => $texto, 'numero_unico' => $this->numeroNuevo()];
    }

    private function como($usuarioId, $metodo, $ruta, array $datos = [], $estado = 200)
    {
        $this->actingAs(User::find($usuarioId))->json($metodo, "/ws/web/chats$ruta", $datos);
        $this->assertResponseStatus($estado);

        return $estado === 204 ? null : $this->cuerpo();
    }
}
