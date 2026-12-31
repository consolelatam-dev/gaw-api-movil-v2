<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

class EntrarTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const CORREO = 'rosa@prueba.local';
    /** Corta a propósito: las de hoy pueden tener 6 caracteres. */
    const CLAVE = 'abc123';

    public function roles()
    {
        return [
            'administración' => [1, true],
            'secretaría' => [2, true],
            'docente' => [3, true],
            'alumno' => [5, true],
            'encargado' => [6, false],
            'asistente' => [7, true],
        ];
    }

    /**
     * @dataProvider roles
     */
    public function testQuienEntra($rol, $entra)
    {
        $this->cuenta($rol);

        $respuesta = $this->entrar(self::CLAVE);

        $this->assertSame([$entra, $entra], [$respuesta['result'], Auth::check()]);
    }

    public function testSinSesionLasPaginasInternasLlevanAEntrar()
    {
        foreach (['index', 'header', 'editarperfil'] as $pagina) {
            $this->get('/' . $pagina)->assertRedirectedTo('/');
        }
        $this->get('/login')->assertResponseOk();
    }

    public function testLaClaveMalaYElCorreoDesconocidoRespondenIgual()
    {
        $this->cuenta(3);

        $malaClave = $this->entrar('otra-clave');
        $desconocido = $this->entrar(self::CLAVE, 'nadie@prueba.local');

        $this->assertSame(['Correo o contraseña incorrectos', false], [$malaClave['message'], $malaClave['result']]);
        $this->assertSame($malaClave, $desconocido);
    }

    public function testDespuesDeCincoFallosHayQueEsperar()
    {
        $this->cuenta(3);
        for ($i = 0; $i < 5; $i++) {
            $this->entrar('otra-clave');
        }

        $respuesta = $this->entrar(self::CLAVE);
        $this->assertSame([false, 'Demasiados intentos. Espera un minuto y prueba de nuevo.'], [$respuesta['result'], $respuesta['message']]);
        $this->assertFalse(Auth::check());
        $this->assertSame('Correo o contraseña incorrectos', $this->entrar(self::CLAVE, 'nadie@prueba.local')['message']);
        $this->json('POST', '/mobile/v2/sesiones', ['correo' => self::CORREO, 'password' => self::CLAVE]);
        $this->assertResponseStatus(429);
    }

    public function testEntrarBienOlvidaLosFallos()
    {
        $this->cuenta(3);
        for ($vuelta = 0; $vuelta < 2; $vuelta++) {
            for ($i = 0; $i < 4; $i++) {
                $this->entrar('otra-clave');
            }
            $this->assertTrue($this->entrar(self::CLAVE)['result']);
        }
    }

    public function testAlEntrarSeRecuerdaLaCajaYNoSaleNingunaLlave()
    {
        $id = $this->cuenta(2);
        DB::table('cajas')->insert([
            'user_id' => $id, 'sesion_activa' => 1, 'autorizado_por' => $id, 'codigo' => 'C1', 'clave' => 'x', 'estado' => 1,
        ]);

        $this->assertArrayNotHasKey('jwt_web', $this->entrar(self::CLAVE)['records']);
        $this->assertSame($id, session('cajero')->id);
    }

    public function testSalirCierraLaSesion()
    {
        $this->actingAs(User::find($this->cuenta(3)));

        $this->call('GET', 'api/config/logout');

        $this->assertFalse(Auth::check());
    }

    public function testUnaDireccionQueNoExisteNoCierraLaSesion()
    {
        $id = $this->cuenta(3);
        $this->actingAs(User::find($id));

        $this->get('/no-existe')->assertRedirectedTo('/');

        $this->assertSame($id, Auth::id());
    }

    private function cuenta($rol)
    {
        $id = $this->crearPersona('Rosa', $rol);
        DB::table('users')->where('id', $id)->update(['email' => self::CORREO, 'password' => bcrypt(self::CLAVE)]);

        return $id;
    }

    private function entrar($clave, $correo = self::CORREO)
    {
        $this->call('POST', 'api/config/login', ['email' => $correo, 'password' => $clave]);

        return json_decode($this->response->getContent(), true);
    }
}
