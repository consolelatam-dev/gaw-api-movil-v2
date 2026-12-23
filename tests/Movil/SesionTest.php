<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

class SesionTest extends TestCase
{
    use DatabaseTransactions;

    const CLAVE = ' Clave-123 ';

    protected function setUp()
    {
        parent::setUp();
        if (DB::connection()->getDatabaseName() !== 'gam_pruebas') {
            $this->fail('Estas pruebas solo corren en gam_pruebas. Usa backend/probar.sh');
        }
    }

    public function testCadaRolEntraYRecibeSoloLosDatosNecesarios()
    {
        foreach ([3 => 'docente', 5 => 'alumno', 6 => 'encargado'] as $numero => $rol) {
            $id = $this->crearUsuario("$rol@prueba.local", $numero);

            $respuesta = $this->entrar("$rol@prueba.local");

            $this->assertResponseStatus(201);
            $this->assertEquals(['token', 'vence_en', 'usuario'], array_keys($respuesta));
            $this->assertEquals([
                'id' => $id, 'nombres' => 'Rosa', 'apellidos' => 'López', 'correo' => "$rol@prueba.local", 'rol' => $rol,
            ], $respuesta['usuario']);
        }
    }

    public function testEnLaBaseNoQuedaElToken()
    {
        $this->crearUsuario('rosa@prueba.local');
        $token = $this->entrar('rosa@prueba.local')['token'];

        $this->seeInDatabase('sesiones_movil', ['huella' => hash('sha256', $token)]);
        $this->dontSeeInDatabase('sesiones_movil', ['huella' => $token]);
    }

    public function testClaveMalaCorreoInexistenteYCuentaSinClaveRespondenIgual()
    {
        $this->crearUsuario('rosa@prueba.local');
        $this->crearUsuario('sinclave@prueba.local', 6, ['password' => null]);
        $this->crearUsuario('borrada@prueba.local', 6, ['deleted_at' => '2026-01-01 00:00:00']);

        $this->entrar('rosa@prueba.local', 'otra');
        $esperada = $this->response->getContent();
        $this->comprobarError(401, 'credenciales_incorrectas');

        foreach (['nadie@prueba.local', 'sinclave@prueba.local', 'borrada@prueba.local'] as $correo) {
            $this->entrar($correo);
            $this->assertResponseStatus(401);
            $this->assertEquals($esperada, $this->response->getContent());
        }
    }

    public function testSecretariaNoUsaLaApp()
    {
        $this->crearUsuario('secretaria@prueba.local', 2);
        $this->entrar('secretaria@prueba.local');
        $this->comprobarError(403, 'rol_sin_acceso');
    }

    public function testFaltanDatosOLleganConOtraForma()
    {
        foreach ([[], ['correo' => 'a@b.c'], ['correo' => ['a'], 'password' => 'x']] as $datos) {
            $this->json('POST', '/mobile/v2/sesiones', $datos);
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testDespuesDeCincoFallosHayQueEsperarSinAfectarAOtros()
    {
        $this->crearUsuario('rosa@prueba.local');
        $this->crearUsuario('luis@prueba.local');
        for ($i = 0; $i < 5; $i++) {
            $this->entrar('rosa@prueba.local', 'otra');
            $this->assertResponseStatus(401);
        }

        $this->entrar('ROSA@prueba.local');
        $this->comprobarError(429, 'demasiados_intentos');
        $espera = (int) $this->response->headers->get('Retry-After');
        $this->assertTrue($espera >= 1 && $espera <= 60, "Retry-After: $espera");

        $this->entrar('luis@prueba.local');
        $this->assertResponseStatus(201);
    }

    /** MySQL encuentra la misma cuenta con tildes de más: los fallos también son los mismos. Y no se nota si existe. */
    public function testLasTildesNoDanMasIntentos()
    {
        $this->crearUsuario('rosa@prueba.local');
        foreach (['rosa', 'nadie'] as $nombre) {
            for ($i = 0; $i < 5; $i++) {
                $this->entrar("$nombre@prueba.local", 'otra');
                $this->assertResponseStatus(401);
            }

            $this->entrar(str_replace('a', 'á', $nombre) . '@prueba.local');

            $this->comprobarError(429, 'demasiados_intentos');
        }
    }

    public function testEntrarBienOlvidaLosFallosAnteriores()
    {
        $this->crearUsuario('rosa@prueba.local');
        for ($vuelta = 0; $vuelta < 2; $vuelta++) {
            for ($i = 0; $i < 4; $i++) {
                $this->entrar('rosa@prueba.local', 'otra');
            }
            $this->entrar('rosa@prueba.local');
            $this->assertResponseStatus(201);
        }
    }

    public function testCadaTokenMuestraSoloASuDueno()
    {
        $rosa = $this->crearUsuario('rosa@prueba.local');
        $luis = $this->crearUsuario('luis@prueba.local');
        $deRosa = $this->entrar('rosa@prueba.local')['token'];
        $deLuis = $this->entrar('luis@prueba.local')['token'];

        $this->assertEquals($rosa, $this->verSesion($deRosa)['usuario']['id']);
        $this->assertEquals($luis, $this->verSesion($deLuis)['usuario']['id']);
    }

    public function testCerrarEnUnTelefonoNoAfectaAlOtro()
    {
        $this->crearUsuario('rosa@prueba.local');
        $uno = $this->entrar('rosa@prueba.local')['token'];
        $otro = $this->entrar('rosa@prueba.local')['token'];

        $this->delete('/mobile/v2/sesion', [], $this->llave($uno));
        $this->assertResponseStatus(204);

        $this->verSesion($uno);
        $this->comprobarError(401, 'sesion_invalida');
        $this->delete('/mobile/v2/sesion', [], $this->llave($uno));
        $this->comprobarError(401, 'sesion_invalida');
        $this->verSesion($otro);
        $this->assertResponseStatus(200);
    }

    public function testSinTokenConUnoInventadoOVencidoNoEntra()
    {
        $this->get('/mobile/v2/sesion');
        $this->comprobarError(401, 'sesion_invalida');

        $this->verSesion('inventado');
        $this->comprobarError(401, 'sesion_invalida');

        $this->crearUsuario('rosa@prueba.local');
        $token = $this->entrar('rosa@prueba.local')['token'];
        DB::table('sesiones_movil')->update(['vence_en' => date('Y-m-d H:i:s', time() - 1)]);
        $this->verSesion($token);
        $this->comprobarError(401, 'sesion_invalida');
    }

    public function testUnaCuentaBorradaPierdeSuSesion()
    {
        $id = $this->crearUsuario('rosa@prueba.local');
        $token = $this->entrar('rosa@prueba.local')['token'];
        DB::table('users')->where('id', $id)->update(['deleted_at' => date('Y-m-d H:i:s')]);

        $this->verSesion($token);
        $this->comprobarError(401, 'sesion_invalida');
    }

    public function testUsarLaAppExtiendeLaSesion()
    {
        $this->crearUsuario('rosa@prueba.local');
        $token = $this->entrar('rosa@prueba.local')['token'];
        DB::table('sesiones_movil')->update(['vence_en' => date('Y-m-d H:i:s', strtotime('+5 days'))]);

        $venceEn = strtotime($this->verSesion($token)['vence_en']);

        $this->assertGreaterThan(strtotime('+29 days'), $venceEn);
        $this->seeInDatabase('sesiones_movil', ['vence_en' => date('Y-m-d H:i:s', $venceEn)]);
    }

    private function crearUsuario($correo, $rol = 6, array $cambios = [])
    {
        return DB::table('users')->insertGetId($cambios + [
            'first_name' => 'Rosa ', 'last_name' => 'López', 'email' => $correo, 'role' => $rol,
            'password' => password_hash(self::CLAVE, PASSWORD_BCRYPT, ['cost' => 4]),
            'fecha_nacimiento' => '1990-01-01', 'genero' => 0,
        ]);
    }

    private function entrar($correo, $clave = self::CLAVE)
    {
        $this->json('POST', '/mobile/v2/sesiones', ['correo' => $correo, 'password' => $clave]);

        return $this->cuerpo();
    }

    private function verSesion($token)
    {
        $this->get('/mobile/v2/sesion', $this->llave($token));

        return $this->cuerpo();
    }

    private function llave($token)
    {
        return ['Authorization' => "Bearer $token"];
    }

    private function cuerpo()
    {
        return json_decode($this->response->getContent(), true);
    }

    private function comprobarError($estado, $codigo)
    {
        $this->assertResponseStatus($estado);
        $this->assertEquals($codigo, $this->cuerpo()['error']['codigo']);
    }
}
