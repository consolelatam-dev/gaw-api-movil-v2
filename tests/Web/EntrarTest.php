<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/** W-17: entrar en la web. Las reglas están numeradas en reglas-w-17.md. */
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
     * Reglas 1 y 2
     * @dataProvider roles
     */
    public function testQuienEntra($rol, $entra)
    {
        $this->cuenta($rol);

        $respuesta = $this->entrar(self::CLAVE);

        $this->assertSame([$entra, $entra], [$respuesta['result'], Auth::check()]);
    }

    /** Defecto: el mensaje no dice qué revisar (regla 4). */
    public function testLaClaveMalaYElCorreoDesconocidoRespondenIgual()
    {
        $this->cuenta(3);

        $malaClave = $this->entrar('otra-clave');
        $desconocido = $this->entrar(self::CLAVE, 'nadie@prueba.local');

        $this->assertSame(['Datos incorrectos', false], [$malaClave['message'], $malaClave['result']]);
        $this->assertSame($malaClave, $desconocido);
    }

    /** Defecto: se puede probar sin límite (regla 3). */
    public function testDespuesDeCincoFallosSigueProbando()
    {
        $this->cuenta(3);
        for ($i = 0; $i < 5; $i++) {
            $this->entrar('otra-clave');
        }

        $this->assertTrue($this->entrar(self::CLAVE)['result']);
    }

    public function testSalirCierraLaSesion()
    {
        $this->actingAs(User::find($this->cuenta(3)));

        $this->call('GET', 'api/config/logout');

        $this->assertFalse(Auth::check());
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
