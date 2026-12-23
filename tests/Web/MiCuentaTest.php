<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/** W-18: Mi cuenta en la web. Las reglas están numeradas en reglas-w-18.md. La foto se prueba en FotosTest. */
class MiCuentaTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    /** Corta a propósito (regla 12): las de hoy pueden tener 6 caracteres. */
    const CLAVE = 'abc123';
    const NUEVA = 'nueva-clave';

    /** Reglas 10, 15 y 16 */
    public function testCambiarLaClaveCierraEstaSesionYLasDeLaApp()
    {
        $id = $this->entrarComo(3);
        $this->token($id);

        $this->cambiarClave(self::CLAVE, self::NUEVA);

        $this->assertResponseOk();
        $this->assertTrue($this->tieneClave($id, self::NUEVA));
        $this->assertFalse(Auth::check());
        $this->dontSeeInDatabase('sesiones_movil', ['user_id' => $id]);
    }

    public function testLaActualIncorrectaNoCambiaNada()
    {
        $id = $this->entrarComo(3);

        $this->cambiarClave('otra-cosa', self::NUEVA);

        $this->rechazado(422, 'clave_actual_incorrecta', 'clave_actual');
        $this->assertTrue($this->tieneClave($id, self::CLAVE));
        $this->assertTrue(Auth::check());
    }

    /** Regla 11 */
    public function testLaNuevaVaDe8A64YEsDistinta()
    {
        $id = $this->entrarComo(3);
        foreach (['clave_corta' => '1234567', 'clave_larga' => str_repeat('a', 65)] as $codigo => $nueva) {
            $this->cambiarClave(self::CLAVE, $nueva);
            $this->rechazado(422, $codigo, 'clave_nueva');
        }
        DB::table('users')->where('id', $id)->update(['password' => bcrypt(self::NUEVA)]);

        $this->cambiarClave(self::NUEVA, self::NUEVA);

        $this->rechazado(422, 'clave_repetida', 'clave_nueva');
    }

    /** Regla 13 */
    public function testLosEspaciosCuentan()
    {
        $id = $this->entrarComo(3);

        $this->cambiarClave(self::CLAVE, ' hola1234 ');

        $this->assertTrue($this->tieneClave($id, ' hola1234 '));
    }

    public function testFaltanDatosOLleganConOtraForma()
    {
        $this->entrarComo(3);
        foreach ([[], ['clave_actual' => self::CLAVE], ['clave_actual' => [self::CLAVE], 'clave_nueva' => self::NUEVA]] as $datos) {
            $this->call('POST', 'ws/web/mi-cuenta/clave', $datos);
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    /** Regla 14: los fallos de las dos ventanas y los de entrar se suman. */
    public function testDespuesDeCincoFallosHayQueEsperar()
    {
        $id = $this->entrarComo(3);
        for ($i = 0; $i < 3; $i++) {
            $this->cambiarClave('otra-cosa', self::NUEVA);
        }
        for ($i = 0; $i < 2; $i++) {
            $this->editar(['correo' => 'otro@prueba.local', 'clave_actual' => 'otra-cosa']);
        }

        $this->cambiarClave(self::CLAVE, self::NUEVA);
        $this->comprobarError(429, 'demasiados_intentos');
        $this->editar(['correo' => 'otro@prueba.local', 'clave_actual' => self::CLAVE]);
        $this->comprobarError(429, 'demasiados_intentos');
        $this->call('POST', 'api/config/login', ['email' => "u$id@prueba.local", 'password' => self::CLAVE]);
        $this->assertContains('Demasiados intentos', $this->cuerpo()['message']);
    }

    /** Regla 5. @dataProvider roles */
    public function testQuienCambiaSuNombre($rol, $puede)
    {
        $id = $this->entrarComo($rol);

        $this->editar(['nombres' => 'Batman', 'apellidos' => 'Wayne', 'telefonos' => '5555-5555']);

        $this->assertResponseOk();
        $this->seeInDatabase('users', ['id' => $id, 'first_name' => $puede ? 'Batman' : 'Rosa', 'telefonos' => '5555-5555']);
    }

    public function roles()
    {
        return [
            'administración' => [1, true], 'secretaría' => [2, true], 'docente' => [3, false],
            'alumno' => [5, false], 'asistente' => [7, false],
        ];
    }

    /** Regla 4 */
    public function testElNombreYElCorreoNoQuedanVacios()
    {
        $id = $this->entrarComo(2);

        foreach (['nombres' => 'nombre_vacio', 'apellidos' => 'nombre_vacio', 'correo' => 'correo_invalido'] as $campo => $codigo) {
            $this->editar([$campo => '   ', 'direccion' => 'Zona 1']);
            $this->rechazado(422, $codigo, $campo);
        }

        $this->dontSeeInDatabase('users', ['id' => $id, 'direccion' => 'Zona 1']);
    }

    /** Reglas 6 y 7 */
    public function testCambiarElCorreoPideLaClave()
    {
        $id = $this->entrarComo(5);

        $this->editar(['correo' => 'otro@prueba.local']);
        $this->rechazado(422, 'falta_la_clave', 'clave_actual');
        $this->editar(['correo' => 'otro@prueba.local', 'clave_actual' => 'otra-cosa']);
        $this->rechazado(422, 'clave_actual_incorrecta', 'clave_actual');
        $this->editar(['correo' => 'no-es-correo', 'clave_actual' => self::CLAVE]);
        $this->rechazado(422, 'correo_invalido', 'correo');
        $this->seeInDatabase('users', ['id' => $id, 'email' => "u$id@prueba.local"]);

        $this->editar(['correo' => 'otro@prueba.local', 'clave_actual' => self::CLAVE]);
        $this->assertResponseOk();
        $this->seeInDatabase('users', ['id' => $id, 'email' => 'otro@prueba.local']);
    }

    /** Regla 7: con el mismo correo no se pide, aunque la ventana lo mande siempre. */
    public function testConElMismoCorreoNoPideLaClave()
    {
        $id = $this->entrarComo(3);

        $this->editar(['correo' => "u$id@prueba.local", 'direccion' => 'Zona 1']);

        $this->assertResponseOk();
        $this->seeInDatabase('users', ['id' => $id, 'direccion' => 'Zona 1']);
    }

    /** Regla 6: también si es de alguien borrado, porque la base no deja repetirlo. */
    public function testElCorreoDeOtraPersonaSeRechaza()
    {
        $otra = $this->crearPersona('Otra', 5);
        DB::table('users')->where('id', $otra)->update(['email' => 'otra@prueba.local', 'deleted_at' => '2026-01-01']);
        $this->entrarComo(3);

        $this->editar(['correo' => 'otra@prueba.local', 'clave_actual' => self::CLAVE]);

        $this->rechazado(409, 'correo_ocupado', 'correo');
    }

    /** Regla 8 */
    public function testLosTopesDeTelefonosYDireccion()
    {
        $id = $this->entrarComo(5);
        foreach (['telefonos' => 100, 'direccion' => 255] as $campo => $maximo) {
            $this->editar([$campo => str_repeat('a', $maximo + 1)]);
            $this->rechazado(422, 'texto_largo', $campo);
            $this->editar([$campo => str_repeat('ñ', $maximo)]);
            $this->assertResponseOk();
        }

        $this->editar(['telefonos' => '', 'direccion' => '']);
        $this->seeInDatabase('users', ['id' => $id, 'telefonos' => '', 'direccion' => '']);
    }

    /** Reglas 2 y 9 */
    public function testSoloCambiaLoSuyoYSoloLoPermitido()
    {
        $otra = $this->crearPersona('Otra', 5);
        $id = $this->entrarComo(5);

        $this->editar(['id' => $otra, 'role' => 1, 'carnet' => 'X1', 'direccion' => 'Zona 9']);

        $this->assertSame(['mensaje' => 'Tus datos se guardaron.'], $this->cuerpo());
        $this->seeInDatabase('users', ['id' => $id, 'direccion' => 'Zona 9', 'role' => 5]);
        $this->dontSeeInDatabase('users', ['carnet' => 'X1']);
        $this->dontSeeInDatabase('users', ['id' => $otra, 'direccion' => 'Zona 9']);
    }

    /** Regla 16: cambie desde donde cambie. */
    public function testSiLaClaveCambiaEnOtroLadoEstaSesionSeCierra()
    {
        $id = $this->abrirSesion();
        $this->assertTrue($this->sigueAbierta());

        DB::table('users')->where('id', $id)->update(['password' => bcrypt(self::NUEVA)]);

        $this->assertFalse($this->sigueAbierta());
        $this->assertNotEmpty(session()->token());
    }

    /** Regla 16: las que ya estaban abiertas al instalar no tienen la huella. */
    public function testUnaSesionDeAntesDeInstalarSigueAbiertaYQuedaCuidada()
    {
        $id = $this->abrirSesion();
        session()->forget('huella_de_la_clave');
        $this->assertTrue($this->sigueAbierta());

        DB::table('users')->where('id', $id)->update(['password' => bcrypt(self::NUEVA)]);

        $this->assertFalse($this->sigueAbierta());
    }

    public function testCambiarOtrosDatosNoCierraLaSesion()
    {
        $id = $this->abrirSesion();

        DB::table('users')->where('id', $id)->update(['telefonos' => '1', 'remember_token' => 'x']);

        $this->assertTrue($this->sigueAbierta());
    }

    /** Dos personas en la misma computadora, sin salir entre una y otra. */
    public function testEntrarConOtraCuentaNoCierraLaSesion()
    {
        $this->abrirSesion();
        $this->abrirSesion();

        $this->assertTrue($this->sigueAbierta());
    }

    public function testSinSesionNoSePuede()
    {
        foreach (['ws/web/mi-cuenta', 'ws/web/mi-cuenta/clave'] as $ruta) {
            $this->json('POST', $ruta, []);
            $this->assertResponseStatus(401);
        }
    }

    public function testLasRutasViejasYaNoEstan()
    {
        $this->entrarComo(3);
        foreach (['ws/web/editarperfil', 'ws/web/cambiarpassword'] as $ruta) {
            $this->call('POST', $ruta);
            $this->assertResponseStatus(404);
        }
    }

    private function entrarComo($rol)
    {
        $id = $this->conClave($rol);
        $this->actingAs(User::find($id));

        return $id;
    }

    /** Entra de verdad, con su contraseña: actingAs no deja nada en la sesión. */
    private function abrirSesion()
    {
        $id = $this->conClave(3);
        $this->call('POST', 'api/config/login', ['email' => "u$id@prueba.local", 'password' => self::CLAVE]);
        $this->assertTrue($this->cuerpo()['result']);

        return $id;
    }

    /** Un pedido nuevo, como el de otra pantalla: sin el usuario que Laravel dejó cargado del pedido anterior. */
    private function sigueAbierta()
    {
        $this->app->forgetInstance('auth');
        $this->app->forgetInstance('auth.driver');
        Auth::clearResolvedInstance('auth');
        $this->json('POST', 'ws/web/mi-cuenta', []);

        return $this->response->getStatusCode() === 200;
    }

    private function conClave($rol)
    {
        $id = $this->crearPersona('Rosa', $rol);
        DB::table('users')->where('id', $id)->update(['email' => "u$id@prueba.local", 'password' => bcrypt(self::CLAVE)]);

        return $id;
    }

    private function cambiarClave($actual, $nueva)
    {
        $this->call('POST', 'ws/web/mi-cuenta/clave', ['clave_actual' => $actual, 'clave_nueva' => $nueva]);
    }

    private function editar(array $datos)
    {
        $this->call('POST', 'ws/web/mi-cuenta', $datos);
    }

    private function rechazado($estado, $codigo, $campo)
    {
        $this->comprobarError($estado, $codigo);
        $this->assertSame($campo, $this->cuerpo()['error']['campo']);
    }

    private function tieneClave($id, $clave)
    {
        return password_verify($clave, DB::table('users')->where('id', $id)->value('password'));
    }
}
