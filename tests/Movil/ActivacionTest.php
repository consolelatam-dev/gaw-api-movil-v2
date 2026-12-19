<?php

use App\Movil\Nucleo\Activacion\Codigo;
use App\Movil\Nucleo\Activacion\GenerarCodigo;
use App\Movil\Nucleo\Rechazo;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ActivacionTest extends TestCase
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

    public function testElCodigoMuestraSoloElNombreCorto()
    {
        $codigo = $this->codigoPara($this->crearUsuario(null));

        $this->assertEquals(['nombre' => 'Rosa L.'], $this->consultar($codigo));
        $this->assertResponseStatus(200);
    }

    public function testActivarDejaEntrarConElCorreoYLaClaveNuevos()
    {
        foreach ([5 => 'alumno', 6 => 'encargado'] as $numero => $rol) {
            $codigo = $this->codigoPara($this->crearUsuario(null, $numero));

            $this->activar($codigo, " $rol@prueba.local ");
            $this->assertResponseStatus(204);

            $this->entrar("$rol@prueba.local");
            $this->assertResponseStatus(201);
        }
    }

    public function testDanIgualLasMinusculasElGuionYLosEspacios()
    {
        $codigo = $this->codigoPara($this->crearUsuario(null));

        foreach ([strtolower($codigo), str_replace('-', '', $codigo), str_replace('-', ' ', $codigo)] as $escrito) {
            $this->consultar($escrito);
            $this->assertResponseStatus(200);
        }
    }

    public function testInventadoUsadoVencidoYReemplazadoRespondenIgual()
    {
        $usado = $this->codigoPara($this->crearUsuario(null));
        $this->activar($usado, 'rosa@prueba.local');
        $this->assertResponseStatus(204);

        $idVencido = $this->crearUsuario(null);
        $vencido = $this->codigoPara($idVencido);
        DB::table('codigos_activacion')->where('user_id', $idVencido)
            ->update(['vence_en' => date('Y-m-d H:i:s', time() - 1)]);

        $id = $this->crearUsuario(null);
        $reemplazado = $this->codigoPara($id);
        $nuevo = $this->codigoPara($id);

        $this->consultar('inventado');
        $esperada = $this->response->getContent();
        foreach ([$usado, $vencido, $reemplazado] as $codigo) {
            $this->consultar($codigo);
            $this->comprobarError(404, 'codigo_no_sirve');
            $this->assertEquals($esperada, $this->response->getContent());
            $this->activar($codigo, 'otra@prueba.local');
            $this->comprobarError(404, 'codigo_no_sirve');
        }
        $this->consultar($nuevo);
        $this->assertResponseStatus(200);
    }

    public function testElCodigoVenceEnTreintaDias()
    {
        $id = $this->crearUsuario(null);
        $this->codigoPara($id);

        $venceEn = strtotime(DB::table('codigos_activacion')->where('user_id', $id)->value('vence_en'));

        $this->assertEquals(strtotime('+30 days'), $venceEn, '', 5);
    }

    public function testEnLaBaseNoQuedaElCodigo()
    {
        $id = $this->crearUsuario(null);
        $codigo = $this->codigoPara($id);

        $huella = DB::table('codigos_activacion')->where('user_id', $id)->value('huella');

        $limpio = str_replace('-', '', $codigo);
        $this->assertNotContains($limpio, $huella);
        // Sin la clave del servidor, probar todos los códigos posibles contra la base no sirve
        $this->assertNotEquals(hash('sha256', $limpio), $huella);
    }

    public function testUnCorreoDeOtraCuentaNoGastaElCodigoNiCambiaNada()
    {
        $this->crearUsuario('ocupado@prueba.local', 3, ['deleted_at' => '2026-01-01 00:00:00']);
        $id = $this->crearUsuario(null);
        $codigo = $this->codigoPara($id);

        $this->activar($codigo, 'OCUPADO@prueba.local');
        $this->comprobarError(409, 'correo_ocupado');
        $this->seeInDatabase('users', ['id' => $id, 'email' => null, 'password' => null]);

        $this->activar($codigo, 'libre@prueba.local');
        $this->assertResponseStatus(204);
    }

    public function testSinUnCodigoValidoNoSeRevelaQueElCorreoExiste()
    {
        $this->crearUsuario('ocupado@prueba.local');

        $this->activar('K7M4-2QXD', 'ocupado@prueba.local');

        $this->comprobarError(404, 'codigo_no_sirve');
    }

    public function testSirveParaCambiarUnaClaveOlvidadaYCierraSoloSusSesiones()
    {
        $vieja = ['password' => password_hash('la-de-antes', PASSWORD_BCRYPT, ['cost' => 4])];
        $id = $this->crearUsuario('rosa@prueba.local', 6, $vieja);
        $this->crearUsuario('luis@prueba.local', 6, $vieja);
        $deRosa = $this->entrar('rosa@prueba.local', 'la-de-antes')['token'];
        $deLuis = $this->entrar('luis@prueba.local', 'la-de-antes')['token'];

        $this->activar($this->codigoPara($id), 'rosa@prueba.local');
        $this->assertResponseStatus(204);

        $this->verSesion($deRosa);
        $this->comprobarError(401, 'sesion_invalida');
        $this->verSesion($deLuis);
        $this->assertResponseStatus(200);
        $this->entrar('rosa@prueba.local', 'la-de-antes');
        $this->comprobarError(401, 'credenciales_incorrectas');
        $this->entrar('rosa@prueba.local');
        $this->assertResponseStatus(201);
    }

    public function testRevisaElCorreoYLaClaveSinGastarElCodigo()
    {
        $codigo = $this->codigoPara($this->crearUsuario(null));

        foreach (['rosa', 'rosa@', str_repeat('a', 95) . '@b.com'] as $correo) {
            $this->activar($codigo, $correo);
            $this->comprobarError(422, 'correo_invalido');
        }
        $this->activar($codigo, 'rosa@prueba.local', '1234567');
        $this->comprobarError(422, 'clave_corta');
        $this->activar($codigo, 'rosa@prueba.local', 'ñandúes');
        $this->comprobarError(422, 'clave_corta');

        $this->activar($codigo, 'rosa@prueba.local', '12345678');
        $this->assertResponseStatus(204);
    }

    public function testFaltanDatosOLleganConOtraForma()
    {
        foreach ([[], ['codigo' => ['a']], ['codigo' => '']] as $datos) {
            $this->json('POST', '/mobile/v2/activaciones/consulta', $datos);
            $this->comprobarError(422, 'datos_invalidos');
        }
        $this->json('POST', '/mobile/v2/activaciones', ['codigo' => 'K7M4-2QXD', 'correo' => 'a@b.com']);
        $this->comprobarError(422, 'datos_invalidos');
    }

    public function testSoloAlumnosYEncargadosExistentesRecibenCodigo()
    {
        $ids = [
            $this->crearUsuario(null, 3),
            $this->crearUsuario(null, 2),
            $this->crearUsuario(null, 6, ['deleted_at' => '2026-01-01 00:00:00']),
            0,
        ];
        foreach ($ids as $id) {
            try {
                $this->codigoPara($id);
                $this->fail("El usuario $id no debía recibir un código");
            } catch (Rechazo $rechazo) {
                $this->assertEquals(Rechazo::SIN_DERECHO_A_CODIGO, $rechazo->motivo());
            }
        }
    }

    public function testUnaCuentaBorradaNoSePuedeActivar()
    {
        $id = $this->crearUsuario(null);
        $codigo = $this->codigoPara($id);
        DB::table('users')->where('id', $id)->update(['deleted_at' => date('Y-m-d H:i:s')]);

        $this->consultar($codigo);
        $this->comprobarError(404, 'codigo_no_sirve');
        $this->activar($codigo, 'rosa@prueba.local');
        $this->comprobarError(404, 'codigo_no_sirve');
    }

    public function testDespuesDeTreintaFallosHayQueEsperarSoloEnEsaConexion()
    {
        $codigo = $this->codigoPara($this->crearUsuario(null));
        for ($i = 0; $i < 30; $i++) {
            $i % 2 ? $this->consultar('inventado') : $this->activar('inventado', 'a@b.com');
            $this->assertResponseStatus(404);
        }

        $this->consultar($codigo);
        $this->comprobarError(429, 'demasiados_intentos');
        $this->activar($codigo, 'rosa@prueba.local');
        $this->comprobarError(429, 'demasiados_intentos');

        $this->consultar($codigo, '10.1.1.1');
        $this->assertResponseStatus(200);
    }

    public function testElCodigoNoUsaLetrasQueSeConfunden()
    {
        for ($i = 0; $i < 200; $i++) {
            $this->assertRegExp('/^[2-9A-HJKMNP-Z]{4}-[2-9A-HJKMNP-Z]{4}$/', Codigo::nuevo());
        }
    }

    private function codigoPara($id)
    {
        return app(GenerarCodigo::class)->ejecutar($id)['codigo'];
    }

    private function crearUsuario($correo, $rol = 6, array $cambios = [])
    {
        return DB::table('users')->insertGetId($cambios + [
            'first_name' => 'Rosa María ', 'last_name' => 'López Díaz', 'email' => $correo, 'role' => $rol,
            'password' => null, 'fecha_nacimiento' => '1990-01-01', 'genero' => 0,
        ]);
    }

    private function consultar($codigo, $ip = '127.0.0.1')
    {
        $this->serverVariables = ['REMOTE_ADDR' => $ip];
        $this->json('POST', '/mobile/v2/activaciones/consulta', ['codigo' => $codigo]);

        return $this->cuerpo();
    }

    private function activar($codigo, $correo, $clave = self::CLAVE)
    {
        $datos = ['codigo' => $codigo, 'correo' => $correo, 'password' => $clave];
        $this->json('POST', '/mobile/v2/activaciones', $datos);
    }

    private function entrar($correo, $clave = self::CLAVE)
    {
        $this->json('POST', '/mobile/v2/sesiones', ['correo' => $correo, 'password' => $clave]);

        return $this->cuerpo();
    }

    private function verSesion($token)
    {
        $this->get('/mobile/v2/sesion', ['Authorization' => "Bearer $token"]);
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
