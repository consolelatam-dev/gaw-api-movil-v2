<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/** Cómo funciona hoy Mi cuenta en la web, antes de la W-18: también lo que está mal. */
class MiCuentaTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const CLAVE = 'abc123';

    public function testCambiarLaClavePideLaActualYCierraLaSesion()
    {
        $id = $this->entrarComo(3);

        $this->assertFalse($this->cambiarClave('otra-cosa', 'nueva-clave')['result']);
        $this->assertTrue($this->tieneClave($id, self::CLAVE));

        $this->assertTrue($this->cambiarClave(self::CLAVE, 'nueva-clave')['result']);
        $this->assertTrue($this->tieneClave($id, 'nueva-clave'));
        $this->assertFalse(Auth::check());
    }

    /** Al entrar, en cambio, los espacios sí cuentan. */
    public function testLaClaveNuevaPierdeLosEspaciosDeLosExtremos()
    {
        $id = $this->entrarComo(3);

        $this->cambiarClave(self::CLAVE, ' hola1234');

        $this->assertTrue($this->tieneClave($id, 'hola1234'));
        $this->assertFalse($this->tieneClave($id, ' hola1234'));
    }

    public function testElServidorNoRevisaElLargo()
    {
        $id = $this->entrarComo(3);

        $this->assertTrue($this->cambiarClave(self::CLAVE, '')['result']);

        $this->assertTrue($this->tieneClave($id, ''));
    }

    public function testNoHayLimiteDeIntentos()
    {
        $this->entrarComo(3);
        for ($i = 0; $i < 6; $i++) {
            $this->cambiarClave('otra-cosa', 'nueva-clave');
        }

        $this->assertTrue($this->cambiarClave(self::CLAVE, 'nueva-clave')['result']);
    }

    public function testLasSesionesDeLaAppSiguenAbiertas()
    {
        $id = $this->entrarComo(3);
        $this->token($id);

        $this->cambiarClave(self::CLAVE, 'nueva-clave');

        $this->seeInDatabase('sesiones_movil', ['user_id' => $id]);
    }

    public function testElAlumnoCambiaSuNombreYSuCorreoSinClave()
    {
        $id = $this->entrarComo(5);

        $respuesta = $this->editar(['first_name' => 'Batman', 'email' => 'otro@prueba.local', 'telefonos' => '5555-5555']);

        $this->assertTrue($respuesta['result']);
        $this->seeInDatabase('users', ['id' => $id, 'first_name' => 'Batman', 'email' => 'otro@prueba.local', 'telefonos' => '5555-5555']);
    }

    public function testSeAceptanElNombreVacioYUnCorreoQueNoLoEs()
    {
        $id = $this->entrarComo(2);

        $this->assertTrue($this->editar(['first_name' => '', 'email' => 'no-es-correo'])['result']);

        $this->seeInDatabase('users', ['id' => $id, 'first_name' => '', 'email' => 'no-es-correo']);
    }

    public function testLaRespuestaTraeDatosDeMas()
    {
        $this->entrarComo(3);

        $this->assertArrayHasKey('cui', $this->editar(['direccion' => 'Zona 1'])['records']);
    }

    private function entrarComo($rol)
    {
        $id = $this->crearPersona('Rosa', $rol);
        DB::table('users')->where('id', $id)->update(['email' => "u$id@prueba.local", 'password' => bcrypt(self::CLAVE)]);
        $this->actingAs(User::find($id));

        return $id;
    }

    private function cambiarClave($actual, $nueva)
    {
        $this->call('POST', 'ws/web/cambiarpassword', [
            'passwordviejo' => $actual, 'passwordnuevo' => $nueva, 'passwordconfirm' => $nueva,
        ]);

        return $this->cuerpo();
    }

    private function editar(array $datos)
    {
        $this->call('POST', 'ws/web/editarperfil', $datos);

        return $this->cuerpo();
    }

    private function tieneClave($id, $clave)
    {
        return password_verify($clave, DB::table('users')->where('id', $id)->value('password'));
    }
}
