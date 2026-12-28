<?php

use App\Mail\EnlaceDeClave;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

class RecuperarClaveTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    const CORREO = 'rosa@prueba.local';
    const CLAVE = 'la-de-siempre';
    const NUEVA = 'la-que-elegí';
    const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest'];

    protected function setUp()
    {
        parent::setUp();
        Mail::fake();
    }

    public function testPedirElEnlaceNoCambiaLaClave()
    {
        $id = $this->cuenta(3);

        $this->pedir();

        $this->assertTrue($this->sirve($id, self::CLAVE));
        Mail::assertSentTo(self::CORREO, EnlaceDeClave::class);
    }

    public function testLaRespuestaNoDiceSiElCorreoExiste()
    {
        $this->cuenta(3);

        $existe = $this->pedir();

        $this->assertSame(['mensaje' => 'Si el correo está registrado, te enviamos un enlace.'], $existe);
        $this->assertSame($existe, $this->pedir('nadie@prueba.local'));
    }

    public function testSiElCorreoNoSaleLaRespuestaEsIgual()
    {
        $this->cuenta(3);
        $normal = $this->pedir();
        $anterior = $this->token();
        $this->correoRoto();

        $this->assertSame($normal, $this->pedir());
        $this->abrir($anterior);
        $this->see('id="form-clave"');
    }

    public function testComoMaximoTresCorreosPorHora()
    {
        $this->cuenta(3);
        for ($i = 0; $i < 4; $i++) {
            $respuesta = $this->pedir();
        }

        $this->assertCount(3, Mail::sent(EnlaceDeClave::class));
        $this->assertSame($respuesta, $this->pedir('nadie@prueba.local'));
    }

    public function testAlEncargadoNoSeLeEnvia()
    {
        $this->cuenta(6);

        $this->pedir();

        Mail::assertNotSent(EnlaceDeClave::class);
    }

    public function testElEnlaceUsaLaDireccionDelColegio()
    {
        config(['app.url' => 'https://colegio.prueba/']);
        $this->cuenta(3);

        $this->call('POST', 'http://intruso.prueba/clave', ['correo' => self::CORREO]);

        $this->assertRegExp('#^https://colegio\.prueba/clave/[0-9a-f]{64}$#', Mail::sent(EnlaceDeClave::class)->last()->mailable->enlace);
    }

    public function testElegirLaClaveCierraLasSesionesDeLaApp()
    {
        $id = $this->cuenta(5);
        $otro = $this->crearPersona('Luis', 5);
        foreach ([$id, $otro] as $persona) {
            DB::table('sesiones_movil')->insert([
                'user_id' => $persona, 'huella' => hash('sha256', $persona), 'creada_en' => '2026-01-01', 'vence_en' => '2099-01-01',
            ]);
        }
        $this->pedir();
        $this->actingAs(User::find($id));

        $this->elegir($this->token());

        $this->assertResponseStatus(200);
        $this->assertTrue($this->sirve($id, self::NUEVA));
        $this->assertSame([$otro], DB::table('sesiones_movil')->pluck('user_id')->all());
        $this->assertFalse(Auth::check());
    }

    public function testElEnlaceSirveUnaSolaVez()
    {
        $id = $this->cuenta(3);
        $this->pedir();
        $token = $this->token();
        $this->abrir($token);
        $this->abrir($token);

        $this->elegir($token);
        $this->assertResponseStatus(200);
        $this->elegir($token, 'otra-distinta');

        $this->comprobarQueNoSirve($token);
        $this->assertTrue($this->sirve($id, self::NUEVA));
    }

    public function testPedirOtroAnulaElAnterior()
    {
        $this->cuenta(3);
        $this->pedir();
        $anterior = $this->token();
        $this->pedir();

        $this->elegir($anterior);
        $this->comprobarQueNoSirve($anterior);
        $this->elegir($this->token());
        $this->assertResponseStatus(200);
    }

    public function testElEnlaceVenceEnUnaHora()
    {
        $id = $this->cuenta(3);
        $this->pedir();
        $enlace = DB::table('enlaces_de_clave')->where('user_id', $id)->first();
        $this->assertSame(3600, strtotime($enlace->vence_en) - strtotime($enlace->creado_en));

        DB::table('enlaces_de_clave')->where('user_id', $id)->update(['vence_en' => date('Y-m-d H:i:s', time() - 1)]);

        $this->elegir($this->token());
        $this->comprobarQueNoSirve($this->token());
        $this->assertTrue($this->sirve($id, self::CLAVE));
    }

    public function testUnEnlaceInventadoDaElMismoMensaje()
    {
        $this->elegir(str_repeat('a', 64));

        $this->comprobarQueNoSirve(str_repeat('a', 64));
    }

    public function testLaClaveNuevaTieneDeOchoASesentaYCuatro()
    {
        $this->cuenta(3);
        $this->pedir();

        foreach (['1234567' => 'clave_corta', str_repeat('a', 65) => 'clave_larga', '' => 'datos_invalidos'] as $clave => $codigo) {
            $this->elegir($this->token(), (string) $clave);
            $this->assertResponseStatus(422);
            $this->assertSame($codigo, $this->cuerpo()['error']['codigo']);
        }
        $this->elegir($this->token(), '12345678');
        $this->assertResponseStatus(200);
    }

    /** En la base queda la huella, no el enlace: quien la lea no puede usarlo. */
    public function testEnLaBaseNoQuedaElEnlace()
    {
        $this->cuenta(3);
        $this->pedir();

        $this->seeInDatabase('enlaces_de_clave', ['huella' => hash('sha256', $this->token())]);
        $this->dontSeeInDatabase('enlaces_de_clave', ['huella' => $this->token()]);
    }

    public function testElAlumnoSinClaveConsigueUna()
    {
        $id = $this->cuenta(5);
        DB::table('users')->where('id', $id)->update(['password' => null]);
        $this->pedir();

        $this->elegir($this->token());

        $this->assertTrue($this->sirve($id, self::NUEVA));
    }

    public function testSecretariaVePorQueNoSalio()
    {
        $this->cuenta(3);

        $this->pedirComo(2, self::CORREO);
        $this->assertResponseStatus(200);
        Mail::assertSentTo(self::CORREO, EnlaceDeClave::class);

        $this->pedirComo(2, 'nadie@prueba.local');
        $this->assertSame('sin_cuenta_en_la_web', $this->cuerpo()['error']['codigo']);

        $this->correoRoto();
        $this->pedirComo(1, self::CORREO);
        $this->assertSame('correo_no_enviado', $this->cuerpo()['error']['codigo']);

        $this->pedirComo(1, self::CORREO);
        $this->pedirComo(1, self::CORREO);
        $this->assertSame('demasiados_enlaces', $this->cuerpo()['error']['codigo']);
    }

    public function sinPermiso()
    {
        return ['docente' => [3], 'alumno' => [5], 'encargado' => [6], 'asistente' => [7]];
    }

    /**
     * @dataProvider sinPermiso
     */
    public function testLosDemasNoUsanElBotonDeSecretaria($rol)
    {
        $this->cuenta(3);

        $this->pedirComo($rol, self::CORREO);

        $this->assertResponseStatus(403);
        Mail::assertNotSent(EnlaceDeClave::class);
    }

    public function rutasBorradas()
    {
        return [
            'la clave en el acto' => ['POST', 'api/config/solicitarpassword'],
            'crear solicitud' => ['POST', 'api/config/solicitudcredenciales'],
            'consultar solicitud' => ['GET', 'api/config/consultarprocesosolicitudxemail'],
            'editar solicitud' => ['PUT', 'api/config/editarsolicitud/1'],
            'poner clave con una solicitud' => ['POST', 'api/config/asignarpasswordausuariosolicitocredencial'],
        ];
    }

    /**
     * @dataProvider rutasBorradas
     */
    public function testLasRutasViejasYaNoExisten($metodo, $ruta)
    {
        $this->call($metodo, $ruta);

        $this->assertResponseStatus(404);
    }

    private function cuenta($rol)
    {
        $id = $this->crearPersona('Rosa', $rol);
        DB::table('users')->where('id', $id)->update(['email' => self::CORREO, 'password' => bcrypt(self::CLAVE)]);

        return $id;
    }

    private function pedir($correo = self::CORREO)
    {
        $this->call('POST', 'clave', ['correo' => $correo]);
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function pedirComo($rol, $correo)
    {
        $this->comoRol($rol)->call('POST', 'ws/web/enlace-de-clave', ['correo' => $correo], [], [], self::AJAX);
    }

    private function correoRoto()
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('Sin conexión'));
    }

    private function token()
    {
        return substr(Mail::sent(EnlaceDeClave::class)->last()->mailable->enlace, -64);
    }

    private function abrir($token)
    {
        $this->call('GET', "clave/$token");
        $this->assertResponseStatus(200);
    }

    private function elegir($token, $clave = self::NUEVA)
    {
        $this->call('POST', "clave/$token", ['password' => $clave]);
    }

    private function comprobarQueNoSirve($token)
    {
        $this->assertResponseStatus(404);
        $this->assertSame('enlace_no_sirve', $this->cuerpo()['error']['codigo']);
        $this->abrir($token);
        $this->see('Pedir otro enlace')->dontSee('id="form-clave"');
    }

    private function cuerpo()
    {
        return json_decode($this->response->getContent(), true);
    }

    private function sirve($id, $clave)
    {
        return password_verify($clave, DB::table('users')->where('id', $id)->value('password'));
    }
}
