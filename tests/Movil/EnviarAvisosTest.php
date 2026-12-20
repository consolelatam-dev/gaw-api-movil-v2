<?php

use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Avisos\EnviarAvisosDePago;
use App\Movil\Nucleo\Avisos\Mensaje;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** Anota lo que se le pide enviar y responde lo que la prueba diga. Por defecto, acepta todo. */
class EnviadorDePrueba implements Enviador
{
    public $enviados = [];
    public $respuestas = [];
    public $alEnviar;
    public $ultimo;

    public function enviar($direccion, Mensaje $mensaje)
    {
        $this->enviados[] = $direccion;
        $this->ultimo = $mensaje;
        if ($this->alEnviar) {
            call_user_func($this->alEnviar);
        }

        return isset($this->respuestas[$direccion]) ? $this->respuestas[$direccion] : self::ACEPTADO;
    }
}

/** Reglas 8 a 13 de la etapa 4: cómo sale un aviso de pago. */
class EnviarAvisosTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    private $enviador;

    /** @before */
    public function usarEnviadorDePrueba()
    {
        $this->enviador = new EnviadorDePrueba();
        $this->app->instance(Enviador::class, $this->enviador);
    }

    public function testSaleATodosLosTelefonosDeLaPersonaSinDecirQuienNiCuanto()
    {
        $marta = $this->conAviso('Ana', ['casa', 'trabajo']);
        $this->telefono($this->familia('Otra')[0], 'ajeno');

        $this->assertSame(['enviado' => 1], $this->enviar('today 10:00'));

        $this->assertEquals(['casa', 'trabajo'], $this->enviador->enviados, '', 0, 10, true);
        $this->assertSame('Tienes un pago pendiente', $this->enviador->ultimo->titulo);
        $this->assertSame('Toca para ver el detalle', $this->enviador->ultimo->texto);
        $this->assertSame('enviado', $this->aviso($marta)->estado);
        $this->assertSame($this->dia('today') . ' 10:00:00', $this->aviso($marta)->enviado_en);
        $this->assertSame([], $this->enviar('today 10:01'), 'No se repite');
    }

    public function testSoloSaleDeSieteASiete()
    {
        $marta = $this->conAviso('Ana', ['casa']);
        foreach (['today 06:59', 'today 19:00', 'today 23:00', 'tomorrow 03:00'] as $hora) {
            $this->assertSame([], $this->enviar($hora), $hora);
        }
        $this->assertSame('en_espera', $this->aviso($marta)->estado);
        $this->assertSame([], $this->enviador->enviados);

        $this->assertSame(['enviado' => 1], $this->enviar('today 18:59'));
        $this->conAviso('Luis', ['otra']);
        $this->assertSame(['enviado' => 1], $this->enviar('today 07:00'));
    }

    public function testSiYaPagoSeCancela()
    {
        $marta = $this->conAviso('Ana', ['casa']);
        DB::table('ficha_inscripcion_cargos')->update(['estado' => 1]);

        $this->assertSame(['cancelado' => 1], $this->enviar('today 10:00'));

        $this->assertSame([], $this->enviador->enviados);
        $this->assertSame('cancelado', $this->aviso($marta)->estado);
        $this->assertNull($this->aviso($marta)->enviado_en);
    }

    public function testSiFallaSeIntentaTresVecesCadaVezMasEspaciadas()
    {
        $marta = $this->conAviso('Ana', ['casa']);
        $this->enviador->respuestas = ['casa' => Enviador::NO_SE_PUDO];

        $this->assertSame(['por_reintentar' => 1], $this->enviar('today 10:00'));
        $this->assertSame([], $this->enviar('today 10:04'));
        $this->assertSame(['por_reintentar' => 1], $this->enviar('today 10:05'));
        $this->assertSame([], $this->enviar('today 11:04'));
        $this->assertSame('en_espera', $this->aviso($marta)->estado);
        $this->assertSame(['fallo' => 1], $this->enviar('today 11:05'));

        $this->assertCount(3, $this->enviador->enviados);
        $this->assertSame('fallo', $this->aviso($marta)->estado);
        $this->assertSame([], $this->enviar('today 18:00'));
    }

    public function testSiUnTelefonoLoAceptaNoSeRepitePorElQueFallo()
    {
        $this->conAviso('Ana', ['casa', 'trabajo']);
        $this->enviador->respuestas = ['casa' => Enviador::NO_SE_PUDO];

        $this->assertSame(['enviado' => 1], $this->enviar('today 10:00'));
        $this->assertSame([], $this->enviar('today 12:00'));
    }

    public function testOlvidaElTelefonoQueYaNoExiste()
    {
        $marta = $this->conAviso('Ana', ['viejo', 'nuevo']);
        $luisa = $this->conAviso('Luis', ['perdido']);
        $this->enviador->respuestas = ['viejo' => Enviador::YA_NO_EXISTE, 'perdido' => Enviador::YA_NO_EXISTE];

        $this->assertEquals(['enviado' => 1, 'fallo' => 1], $this->enviar('today 10:00'));

        $this->assertEquals(['nuevo'], DB::table('dispositivos')->pluck('direccion')->all());
        $this->assertSame('enviado', $this->aviso($marta)->estado);
        $this->assertSame('fallo', $this->aviso($luisa)->estado);
    }

    public function testSiYaNoTieneTelefonosFallaSinReintentar()
    {
        $marta = $this->conAviso('Ana', []);

        $this->assertSame(['fallo' => 1], $this->enviar('today 10:00'));
        $this->assertSame('fallo', $this->aviso($marta)->estado);
    }

    public function testDespuesDeUnDiaYaNoSaleYSeSabeAunqueSeaDeNoche()
    {
        $vencido = $this->conAviso('Ana', ['casa'], 'yesterday 02:59');
        $aTiempo = $this->conAviso('Luis', ['otra'], 'yesterday 03:00');

        $this->assertSame(['fallo' => 1], $this->enviar('today 03:00'));

        $this->assertSame('fallo', $this->aviso($vencido)->estado);
        $this->assertSame('en_espera', $this->aviso($aTiempo)->estado);
        $this->assertSame([], $this->enviador->enviados);
    }

    public function testOtroProcesoNoTomaLoQueEsteEstaEnviando()
    {
        $this->conAviso('Ana', ['casa']);
        $delOtro = null;
        $this->enviador->alEnviar = function () use (&$delOtro) {
            $this->enviador->alEnviar = null;
            $delOtro = $this->enviar('today 10:01');
        };

        $this->assertSame(['enviado' => 1], $this->enviar('today 10:00'));

        $this->assertSame([], $delOtro);
        $this->assertSame(['casa'], $this->enviador->enviados);
    }

    public function testSiElProcesoMuereOtroLoRetomaDespues()
    {
        $marta = $this->conAviso('Ana', ['casa']);
        $this->enviador->alEnviar = function () {
            $this->enviador->alEnviar = null;
            throw new RuntimeException('Se cortó');
        };
        try {
            $this->enviar('today 10:00');
            $this->fail('Debía cortarse');
        } catch (RuntimeException $corte) {
            $this->assertSame('Se cortó', $corte->getMessage());
        }

        $this->assertSame([], $this->enviar('today 10:29'));
        $this->assertSame(['enviado' => 1], $this->enviar('today 10:30'));
        $this->assertSame('enviado', $this->aviso($marta)->estado);
    }

    public function testSalenDeACienConPocasConsultasParaElegirlos()
    {
        for ($i = 0; $i < 101; $i++) {
            $this->conAviso("Alumno $i", ["telefono-$i"]);
        }
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->assertSame(['enviado' => 100], $this->enviar('today 10:00'));

        // 100 para anotar cada resultado; el resto no crece con el grupo
        $this->assertLessThanOrEqual(110, count(DB::getQueryLog()));
        $this->assertSame(['enviado' => 1], $this->enviar('today 10:01'));
        $this->assertCount(101, array_unique($this->enviador->enviados));
    }

    public function testElProgramadorLoCorreCadaMinutoSinCandado()
    {
        $this->app->make(Kernel::class);
        $eventos = array_values(array_filter($this->app->make(Schedule::class)->events(), function ($evento) {
            return strpos($evento->command, 'movil:enviar-avisos') !== false;
        }));

        $this->assertCount(1, $eventos);
        $this->assertSame('* * * * * *', $eventos[0]->expression);
        $this->assertFalse($eventos[0]->withoutOverlapping);
    }

    /** Sin Firebase el comando falla siempre: apagado no debe correr, o llenaría el registro cada minuto. */
    public function testElProgramadorSoloLoCorreConLosAvisosEncendidos()
    {
        $this->app->make(Kernel::class);
        $eventos = array_values(array_filter($this->app->make(Schedule::class)->events(), function ($evento) {
            return strpos($evento->command, 'movil:enviar-avisos') !== false;
        }));

        config(['movil.avisos_de_pago' => false]);
        $this->assertFalse($eventos[0]->filtersPass($this->app));

        config(['movil.avisos_de_pago' => true]);
        $this->assertTrue($eventos[0]->filtersPass($this->app));
    }

    public function testElComandoEnviaYLaHoraInventadaNoSirveEnProduccion()
    {
        $marta = $this->conAviso('Ana', ['casa']);
        $this->app['env'] = 'production';
        $this->assertSame(1, $this->app->make(Kernel::class)->call('movil:enviar-avisos', ['--a-las' => '10:00']));
        $this->assertSame('en_espera', $this->aviso($marta)->estado);

        $this->app['env'] = 'testing';
        $this->assertSame(0, $this->app->make(Kernel::class)->call('movil:enviar-avisos', ['--a-las' => '10:00']));
        $this->assertSame('enviado', $this->aviso($marta)->estado);
    }

    public function testFueraDeLocalElEnviadorFalsoNoSeUsa()
    {
        $this->app->forgetInstance(Enviador::class);
        $this->setExpectedException(RuntimeException::class, 'Firebase');

        $this->app->make(EnviarAvisosDePago::class);
    }

    private function enviar($cuando)
    {
        return $this->app->make(EnviarAvisosDePago::class)->ejecutar(new DateTimeImmutable($cuando));
    }

    /** @return int id del encargado, que debe un cobro y tiene un aviso en espera */
    private function conAviso($alumno, array $telefonos, $pedidoEn = 'today 06:00')
    {
        list($encargado, , $ficha) = $this->familia($alumno);
        $this->cobrar($ficha, $this->dia('-5 days'));
        foreach ($telefonos as $direccion) {
            $this->telefono($encargado, $direccion);
        }
        DB::table('avisos')->insert([
            'user_id' => $encargado, 'tipo' => 'pago_pendiente',
            'pedido_en' => (new DateTimeImmutable($pedidoEn))->format('Y-m-d H:i:s'),
        ]);

        return $encargado;
    }

    private function telefono($usuarioId, $direccion)
    {
        DB::table('dispositivos')->insert([
            'user_id' => $usuarioId, 'direccion' => $direccion,
            'sesion_huella' => str_repeat('a', 64), 'visto_en' => date('Y-m-d H:i:s'),
        ]);
    }

    private function aviso($usuarioId)
    {
        return DB::table('avisos')->where('user_id', $usuarioId)->first();
    }
}
