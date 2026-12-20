<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

/** Quien entra por v2 pide una llave de /mobile para lo que todavía se guarda ahí. */
class LlaveAnteriorTest extends TestCase
{
    use DatabaseTransactions;

    const RUTA = '/mobile/v2/sesion/llave-anterior';

    protected function setUp()
    {
        parent::setUp();
        if (DB::connection()->getDatabaseName() !== 'gam_pruebas') {
            $this->fail('Estas pruebas solo corren en gam_pruebas. Usa backend/probar.sh');
        }
    }

    /** @dataProvider rolesConLlave */
    public function testLaLlaveAbreMobileConSuPropiaCuenta($rol)
    {
        DB::table('ciclos')->where('ciclo', date('Y'))->exists()
            ?: DB::table('ciclos')->insert(['ciclo' => date('Y'), 'activo' => 1]);
        $this->crearUsuario('luis@prueba.local', $rol);
        $ana = $this->crearUsuario('ana@prueba.local', $rol);

        $llave = $this->pedirLlave($this->entrar('ana@prueba.local'))['token'];
        $this->assertResponseStatus(200);

        $this->get('/mobile/logged', ['Authorization' => "Bearer $llave"]);
        $this->assertResponseStatus(200);
        $this->assertEquals($ana, $this->cuerpo()['records']['usuario']['id']);
    }

    public function rolesConLlave()
    {
        return ['alumno' => [5], 'docente' => [3]];
    }

    public function testPedirLaLlaveNoCambiaElTelefonoDeLosAvisos()
    {
        $id = $this->crearUsuario('ana@prueba.local', 5, ['token_device' => 'telefono']);
        $this->pedirLlave($this->entrar('ana@prueba.local'));
        $this->seeInDatabase('users', ['id' => $id, 'token_device' => 'telefono']);
    }

    public function testElEncargadoNoLaRecibe()
    {
        $id = $this->crearUsuario('rosa@prueba.local', 6);
        $this->pedirLlave($this->entrar('rosa@prueba.local'));
        $this->comprobarError(403, 'sin_permiso');
        $this->seeInDatabase('users', ['id' => $id, 'remember_token' => null]);
    }

    public function testSinSesionVigenteNoHayLlave()
    {
        $this->pedirLlave('inventado');
        $this->comprobarError(401, 'sesion_invalida');
    }

    private function crearUsuario($correo, $rol, array $cambios = [])
    {
        return DB::table('users')->insertGetId($cambios + [
            'first_name' => 'Ana', 'last_name' => 'López', 'email' => $correo, 'role' => $rol,
            'password' => password_hash('Clave-123', PASSWORD_BCRYPT, ['cost' => 4]),
            'fecha_nacimiento' => '2012-01-01', 'genero' => 0,
        ]);
    }

    private function entrar($correo)
    {
        $this->json('POST', '/mobile/v2/sesiones', ['correo' => $correo, 'password' => 'Clave-123']);

        return $this->cuerpo()['token'];
    }

    private function pedirLlave($token)
    {
        $this->json('POST', self::RUTA, [], ['Authorization' => "Bearer $token"]);

        return $this->cuerpo();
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
