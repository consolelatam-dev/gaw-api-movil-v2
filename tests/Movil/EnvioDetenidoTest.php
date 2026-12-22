<?php

use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Avisos\Mensaje;
use App\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

class EnviadorQueNoSeUsa implements Enviador
{
    public function enviar($direccion, Mensaje $mensaje)
    {
        throw new LogicException('No había nada por enviar');
    }
}

/** Reglas 36 a 43 de la etapa 4: Cobranza alerta si el envío automático dejó de correr. */
class EnvioDetenidoTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    /** @before */
    public function empezarSinCorridas()
    {
        config(['movil.avisos_de_pago' => true]);
        $this->app->instance(Enviador::class, new EnviadorQueNoSeUsa());
        DB::table('avisos_ultima_corrida')->delete();
    }

    public function testAlertaSiNuncaCorrio()
    {
        $this->assertSame(['detenido' => true, 'ultima_corrida' => null], $this->envio());
    }

    public function testAlertaDespuesDeDiezMinutos()
    {
        $this->corrio('-9 minutes');
        $this->assertFalse($this->envio()['detenido']);

        $hora = $this->corrio('-11 minutes');
        $this->assertSame(['detenido' => true, 'ultima_corrida' => $hora->format('d/m/Y H:i')], $this->envio());
    }

    public function testCorrerSinNadaPorEnviarQuitaLaAlertaYDejaUnaSolaFila()
    {
        $this->corrio('-2 days');

        // De noche no sale nada, pero el comando corre igual. La hora anotada es la real, no la inventada
        $this->assertSame(0, $this->comando(['--a-las' => 'tomorrow 03:00']));
        $this->assertSame(0, $this->comando());

        $this->assertFalse($this->envio()['detenido']);
        $filas = DB::table('avisos_ultima_corrida')->get();
        $this->assertCount(1, $filas);
        $this->assertLessThan(60, abs(time() - strtotime($filas[0]->termino_en)));
    }

    public function testSiElComandoFallaNoSeAnota()
    {
        // Como en un servidor sin la credencial de Firebase
        $this->app->forgetInstance(Enviador::class);
        try {
            $this->assertNotSame(0, $this->comando());
        } catch (RuntimeException $falla) {
            $this->assertContains('Firebase', $falla->getMessage());
        }

        $this->assertTrue($this->envio()['detenido']);
        $this->assertSame(0, DB::table('avisos_ultima_corrida')->count());
    }

    public function testConLosAvisosApagadosNoHayAlerta()
    {
        $this->entrar();
        $this->call('GET', '/avisos-pago/pantalla');
        $this->assertContains('id="avisos-detenido"', $this->response->getContent());

        config(['movil.avisos_de_pago' => false]);

        $this->call('GET', '/avisos-pago/pantalla');
        $this->assertNotContains('id="avisos-detenido"', $this->response->getContent());
        $this->call('GET', '/avisos-pago/envio');
        $this->assertResponseStatus(404);
    }

    private function comando(array $opciones = [])
    {
        return $this->app->make(Kernel::class)->call('movil:enviar-avisos', $opciones);
    }

    private function corrio($cuando)
    {
        $hora = new DateTimeImmutable($cuando);
        DB::table('avisos_ultima_corrida')->delete();
        DB::table('avisos_ultima_corrida')->insert(['id' => 1, 'termino_en' => $hora->format('Y-m-d H:i:s')]);

        return $hora;
    }

    private function entrar()
    {
        $this->actingAs(User::find($this->crearPersona('Secretaria', 2)));
    }

    private function envio()
    {
        $this->entrar();
        $this->call('GET', '/avisos-pago/envio');
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }
}
