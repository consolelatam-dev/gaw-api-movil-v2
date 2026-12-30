<?php

use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Chat\Conversaciones;
use App\Movil\Nucleo\Chat\EnviarAvisosDeChat;
use App\Movil\Nucleo\Chat\HorarioDeAvisos;
use App\Movil\Nucleo\Chat\Mensajes;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/ChatsDePrueba.php';
require_once __DIR__ . '/ClasesDePrueba.php';
require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/EnviosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** El 2 de marzo de 2027 es martes; el 5, viernes; el 6, sábado; el 8, lunes. */
class ChatAvisosTest extends TestCase
{
    use ChatsDePrueba;
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use EnviosDePrueba;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as private prepararBase;
    }

    const FIN_DE_SEMANA = 7;

    protected function setUp()
    {
        $this->prepararBase();
        config(['movil.chat' => true]);
    }

    public function testLaHoraDelAvisoDependeDelPlanDeLaClase()
    {
        $casos = [
            // momento, entre semana, fin de semana
            ['2027-03-02 10:16', '2027-03-02 10:16', '2027-03-02 10:16'],
            ['2027-03-02 06:59', '2027-03-02 07:00', '2027-03-02 07:00'],
            ['2027-03-02 07:00', '2027-03-02 07:00', '2027-03-02 07:00'],
            ['2027-03-02 17:59', '2027-03-02 17:59', '2027-03-02 17:59'],
            ['2027-03-02 18:00', '2027-03-03 07:00', '2027-03-03 07:00'],
            ['2027-03-05 18:31', '2027-03-08 07:00', '2027-03-06 07:00'],
            ['2027-03-06 09:01', '2027-03-08 07:00', '2027-03-06 09:01'],
            ['2027-03-07 23:30', '2027-03-08 07:00', '2027-03-08 07:00'],
            ['2027-12-31 18:00', '2028-01-03 07:00', '2028-01-01 07:00'],
        ];
        foreach ($casos as list($momento, $entreSemana, $finDeSemana)) {
            foreach ([1, 2, 3, 4, 5, 6, 11, 12] as $nivel) {
                $this->assertSame($entreSemana, $this->horario($momento, $nivel), "$momento, nivel $nivel");
            }
            foreach ([7, 8, 9, 10] as $nivel) {
                $this->assertSame($finDeSemana, $this->horario($momento, $nivel), "$momento, nivel $nivel");
            }
        }
    }

    public function testAlEnviarSeAnotaUnMinutoDespuesYSoloParaElOtro()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $antes = new DateTimeImmutable('+1 minute');
        $this->envia($luis, $chat, 'Hola');
        $despues = new DateTimeImmutable('+1 minute');

        $this->assertContains($this->desde($chat, $mario), [
            HorarioDeAvisos::desde($antes, 2)->format('Y-m-d H:i:s'),
            HorarioDeAvisos::desde($despues, 2)->format('Y-m-d H:i:s'),
        ]);
        $this->assertNull($this->desde($chat, $luis));
    }

    public function testLlegaATodosSusTelefonosSinDecirQuienNiQue()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->telefono($mario, 'trabajo');
        $this->telefono($luis, 'de-luis');
        $this->escribe($chat, $luis, '2027-03-02 10:15');

        $this->assertSame([], $this->avisar('2027-03-02 10:15:59'));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:16'));

        $this->assertEquals(['casa', 'trabajo'], $this->enviador->enviados, '', 0, 10, true);
        $this->assertSame(
            ['titulo' => 'Tienes mensajes nuevos', 'texto' => 'Toca para ver tus chats', 'tipo' => 'chat'],
            $this->enviador->ultimo->datos()
        );
        $this->assertSame([], $this->avisar('2027-03-02 10:17'), 'No se repite');
        $this->assertSame(1, $this->participante($chat, $mario)[2], 'Avisar no marca como leído');
    }

    public function testDoceConversacionesSonUnaNotificacion()
    {
        list($mario, , , $clase) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $ficha = DB::table('notas')->where('docente_curso_id', $clase)->value('ficha_inscripcion_id');
        for ($i = 0; $i < 12; $i++) {
            $alumno = $this->alumnoEn($ficha, "Alumno $i");
            $this->escribe($this->abierta($clase, $alumno, $mario), $alumno, '2027-03-02 10:15');
        }

        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:16'));

        $this->assertSame(['casa'], $this->enviador->enviados);
        $this->assertSame([], $this->avisar('2027-03-02 10:17'));
    }

    public function testElDocenteDeLosDosPlanesRecibeCadaAvisoSegunLaClase()
    {
        list($mario, , $ana) = $this->docenteConClase('Ana', 4);
        $this->telefono($mario, 'casa');
        $deSemana = $this->abierta(DB::table('docente_cursos')->where('user_id', $mario)->value('id'), $ana, $mario);
        list(, $luis, $ficha) = $this->familia('Luis', null, 3);
        $claseDeFin = $this->curso($ficha, 'Lectura', ['user_id' => $mario]);
        $deFin = $this->abierta($claseDeFin, $luis, $mario);
        $this->plan($claseDeFin, self::FIN_DE_SEMANA);

        $this->escribe($deSemana, $ana, '2027-03-05 18:30');
        $this->escribe($deFin, $luis, '2027-03-05 18:30');

        $this->assertSame([], $this->avisar('2027-03-06 06:59'));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-06 07:00'));
        $this->assertNull($this->desde($deFin, $mario));
        $this->assertSame([], $this->avisar('2027-03-07 12:00'));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-08 07:00'));
        $this->assertCount(2, $this->enviador->enviados);
    }

    public function testSiLoLeyoAntesNoSeAvisaYUnoPosteriorSi()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $uno = $this->escribe($chat, $luis, '2027-03-02 10:15');
        $dos = $this->escribe($chat, $luis, '2027-03-02 10:15');

        app(Conversaciones::class)->marcarLeida($chat, $mario, $uno);
        $this->assertNotNull($this->desde($chat, $mario), 'Todavía le falta uno');
        app(Conversaciones::class)->marcarLeida($chat, $mario, $dos);
        $this->assertNull($this->desde($chat, $mario));
        $this->assertSame([], $this->avisar('2027-03-02 10:20'));

        $this->escribe($chat, $luis, '2027-03-02 10:30');
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:31'));
        // Sin haber abierto el chat, otro mensaje vuelve a avisar
        $this->escribe($chat, $luis, '2027-03-02 10:40');
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:41'));
    }

    public function testLosSeguidosVanConElPrimeroYNoLoAtrasan()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-02 10:15:00');
        $this->escribe($chat, $luis, '2027-03-02 10:15:50');

        $this->assertSame('2027-03-02 10:16:00', $this->desde($chat, $mario));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:16'));
        $this->assertSame([], $this->avisar('2027-03-02 10:17'));
    }

    public function testSiFallaSeIntentaTresVecesYDespuesSeDescarta()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->enviador->respuestas = ['casa' => Enviador::NO_SE_PUDO];
        $this->escribe($chat, $luis, '2027-03-02 10:00');

        $this->assertSame(['por_reintentar' => 1], $this->avisar('2027-03-02 10:01'));
        $this->assertSame([], $this->avisar('2027-03-02 10:05'));
        $this->assertSame(['por_reintentar' => 1], $this->avisar('2027-03-02 10:06'));
        $this->assertSame([], $this->avisar('2027-03-02 11:05'));
        $this->assertSame(['descartado' => 1], $this->avisar('2027-03-02 11:06'));

        $this->assertCount(3, $this->enviador->enviados);
        $this->assertNull($this->desde($chat, $mario));
        $this->assertSame(1, $this->participante($chat, $mario)[2], 'Sigue sin leer');
    }

    public function testElReintentoRespetaElHorarioYOtroMensajeEmpiezaDeNuevo()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->enviador->respuestas = ['casa' => Enviador::NO_SE_PUDO];
        $this->escribe($chat, $luis, '2027-03-05 17:57');
        $this->avisar('2027-03-05 17:58');
        $this->assertSame('2027-03-08 07:00:00', $this->desde($chat, $mario));

        $this->avisar('2027-03-08 07:00');
        $this->assertSame('2027-03-08 08:00:00', $this->desde($chat, $mario));
        $this->escribe($chat, $luis, '2027-03-08 07:10');
        $this->assertSame('2027-03-08 07:11:00', $this->desde($chat, $mario));
        $this->enviador->respuestas = [];
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-08 07:11'));
    }

    public function testSinTelefonosSeDescartaSinReintentar()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->escribe($chat, $luis, '2027-03-02 10:00');
        $this->assertSame(['descartado' => 1], $this->avisar('2027-03-02 10:01'));
        $this->assertNull($this->desde($chat, $mario));

        $this->telefono($mario, 'viejo');
        $this->enviador->respuestas = ['viejo' => Enviador::YA_NO_EXISTE];
        $this->escribe($chat, $luis, '2027-03-02 10:10');
        $this->assertSame(['descartado' => 1], $this->avisar('2027-03-02 10:11'));
        $this->assertSame(0, DB::table('dispositivos')->count());
    }

    public function testElAtrasoDeUnDiaCuentaDesdeQueLeTocabaSalir()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-05 18:30');
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-08 07:00'), 'Escrito hace 60 horas, pero a tiempo');

        $this->escribe($chat, $luis, '2027-03-08 10:00');
        $this->assertSame([], $this->avisar('2027-03-09 10:02'));
        $this->assertNull($this->desde($chat, $mario), 'Descartado');
        $this->assertCount(1, $this->enviador->enviados);
    }

    /** El programador estuvo apagado: el mensaje nuevo no se descarta junto con el viejo. */
    public function testUnMensajeNuevoNoSePierdeConUnAvisoVencido()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-02 10:00');
        $this->escribe($chat, $luis, '2027-03-04 10:00');

        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-04 10:01'));
    }

    public function testElQueQuedoFueraDeHorarioPasaALaProximaAperturaSinGastarIntentos()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-05 17:55');

        $this->assertSame([], $this->avisar('2027-03-05 18:10'));
        $this->assertSame('2027-03-08 07:00:00', $this->desde($chat, $mario));
        $this->assertSame(0, (int) DB::table('chat_participantes')->where('user_id', $mario)->value('avisar_intentos'));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-08 07:00'));
    }

    public function testOtraCorridaALaVezNoRepite()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-02 10:00');
        $deLaOtra = null;
        $this->mientrasEnvia(function () use (&$deLaOtra) {
            $deLaOtra = $this->avisar('2027-03-02 10:02');
        });

        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:01'));
        $this->assertSame([], $deLaOtra);
        $this->assertSame(['casa'], $this->enviador->enviados);
    }

    public function testElMensajeQueLlegaMientrasSeEnviaTambienAvisa()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-02 10:00');
        $this->mientrasEnvia(function () use ($chat, $luis) {
            $this->escribe($chat, $luis, '2027-03-02 10:01');
        });

        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:01'));
        $this->assertSame('2027-03-02 10:02:00', $this->desde($chat, $mario));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:02'));
    }

    public function testSiElProcesoMuereOtroLoRetomaDespues()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-02 10:00');
        $this->mientrasEnvia(function () {
            throw new RuntimeException('Se cortó');
        });
        try {
            $this->avisar('2027-03-02 10:01');
            $this->fail('Debía cortarse');
        } catch (RuntimeException $corte) {
            $this->assertSame('Se cortó', $corte->getMessage());
        }

        $this->assertSame([], $this->avisar('2027-03-02 10:30'));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:31'));
    }

    public function testTambienAvisaSiQuedoDeSoloLectura()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($luis, 'de-luis');
        $this->escribe($chat, $mario, '2027-03-05 18:30');
        DB::table('ficha_inscripciones')->where('estudiante_id', $luis)->update(['estado' => 0]);

        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-08 07:00'));
    }

    public function testSalenDeACienPersonasConPocasConsultas()
    {
        list($mario, , , $clase) = $this->conversacion();
        $ficha = DB::table('notas')->where('docente_curso_id', $clase)->value('ficha_inscripcion_id');
        for ($i = 0; $i < 101; $i++) {
            $alumno = $this->alumnoEn($ficha, "Alumno $i");
            $this->telefono($alumno, "telefono-$i");
            $this->escribe($this->abierta($clase, $alumno, $mario), $mario, '2027-03-02 10:00');
        }
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->assertSame(['enviado' => 100], $this->avisar('2027-03-02 10:01'));

        $this->assertLessThanOrEqual(210, count(DB::getQueryLog()));
        $this->assertSame(['enviado' => 1], $this->avisar('2027-03-02 10:02'));
        $this->assertCount(101, array_unique($this->enviador->enviados));
    }

    public function testElProgramadorLoCorreCadaMinutoSoloConElChatEncendido()
    {
        $eventos = $this->programados('movil:enviar-avisos-de-chat');
        $this->assertCount(1, $eventos);
        $this->assertSame('* * * * * *', $eventos[0]->expression);
        $this->assertFalse($eventos[0]->withoutOverlapping);

        config(['movil.avisos_de_pago' => true, 'movil.chat' => false]);
        $this->assertFalse($eventos[0]->filtersPass($this->app));
        config(['movil.avisos_de_pago' => false, 'movil.chat' => true]);
        $this->assertTrue($eventos[0]->filtersPass($this->app));
    }

    public function testConElChatApagadoElComandoNoHaceNadaNiPideFirebase()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->escribe($chat, $luis, '2027-03-02 10:00');
        config(['movil.chat' => false]);
        $this->app->forgetInstance(Enviador::class);

        $this->assertSame(0, $this->comando('2027-03-02 10:01'));
        $this->assertSame('2027-03-02 10:01:00', $this->desde($chat, $mario));
    }

    public function testElComandoEnviaYLaHoraInventadaNoSirveEnProduccion()
    {
        list($mario, $luis, $chat) = $this->conversacion();
        $this->telefono($mario, 'casa');
        $this->escribe($chat, $luis, '2027-03-02 10:00');

        $this->app['env'] = 'production';
        $this->assertSame(1, $this->comando('2027-03-02 10:01'));
        $this->assertSame([], $this->enviador->enviados);

        $this->app['env'] = 'testing';
        $this->assertSame(0, $this->comando('2027-03-02 10:01'));
        $this->assertSame(['casa'], $this->enviador->enviados);
    }

    private function horario($momento, $nivel)
    {
        return HorarioDeAvisos::desde(new DateTimeImmutable($momento), $nivel)->format('Y-m-d H:i');
    }

    private function avisar($cuando)
    {
        return $this->app->make(EnviarAvisosDeChat::class)->ejecutar(new DateTimeImmutable($cuando));
    }

    private function comando($cuando)
    {
        return $this->app->make(Kernel::class)->call('movil:enviar-avisos-de-chat', ['--a-las' => $cuando]);
    }

    /** Como EnviarMensaje, sin revisar que sigan siendo contactos: las fechas son de un año fijo. */
    private function escribe($chatId, $autorId, $cuando)
    {
        $conversacion = app(Conversaciones::class)->buscar($chatId);
        $ahora = new DateTimeImmutable($cuando);

        return app(Mensajes::class)->guardar(
            $conversacion, $autorId, 'Hola', $this->numeroNuevo(), $ahora,
            HorarioDeAvisos::desde($ahora->modify('+1 minute'), $conversacion->nivel)
        )['mensaje']->id;
    }

    private function mientrasEnvia(callable $accion)
    {
        $this->enviador->alEnviar = function () use ($accion) {
            $this->enviador->alEnviar = null;
            $accion();
        };
    }

    private function plan($claseId, $nivel)
    {
        $seccion = DB::table('docente_cursos')->where('id', $claseId)->value('ciclo_grado_id');
        DB::table('grados')->where('id', DB::table('ciclo_grados')->where('id', $seccion)->value('grado_id'))
            ->update(['nivel' => $nivel]);
    }

    private function desde($chatId, $usuarioId)
    {
        return DB::table('chat_participantes')->where(['conversacion_id' => $chatId, 'user_id' => $usuarioId])
            ->value('avisar_desde');
    }
}
