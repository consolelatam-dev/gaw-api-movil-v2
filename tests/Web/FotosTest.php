<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';
require_once __DIR__ . '/FotosDePrueba.php';

/** Los siete lugares que guardan fotos (S-20, reglas de la W-03 en R-64). */
class FotosTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba {
        setUp as prepararBase;
        cuerpo as cuerpoComoLlego;
    }
    use FotosDePrueba;
    use UsuariosDePrueba;

    protected function setUp()
    {
        $this->prepararBase();
        $this->usarCarpetaPublicaDePrueba();
    }

    protected function tearDown()
    {
        $this->borrarCarpetaPublicaDePrueba();
        parent::tearDown();
    }

    public function lugares()
    {
        return [
            'Mi cuenta' => ['enMiCuenta', 'usuarios'],
            'editar estudiante' => ['alEditarEstudiante', 'usuarios'],
            'editar usuario' => ['alEditarUsuario', 'usuarios'],
            'crear usuario' => ['alCrearUsuario', 'usuarios'],
            'crear usuario del sistema' => ['alCrearUsuarioDelSistema', 'usuarios'],
            'falta' => ['alCrearFalta', 'disciplina'],
        ];
    }

    public function lugaresQueCambianLaFoto()
    {
        return array_slice($this->lugares(), 0, 3);
    }

    /** @dataProvider lugares */
    public function testGuardaUnaFoto($lugar, $carpeta)
    {
        $this->$lugar($this->png());

        $this->assertTrue($this->cuerpo()['result'], $this->response->getContent());
        $this->assertCount(1, $this->guardadas($carpeta));
        $this->assertSame($this->guardadas($carpeta)[0], $this->anotada($carpeta));
    }

    /** El contenido es una imagen, así que se acepta, pero queda con un nombre que el servidor no ejecuta. @dataProvider lugares */
    public function testElNombreYLaExtensionLosPoneGaw($lugar, $carpeta)
    {
        $this->$lugar($this->imagenConPhp());

        $this->assertCount(1, $this->guardadas($carpeta));
        $this->assertRegExp('/^[A-Za-z0-9]{40}\.png$/', $this->guardadas($carpeta)[0]);
    }

    /** @dataProvider lugares */
    public function testLoQueNoEsUnaFotoSeRechazaYNoGuardaNada($lugar, $carpeta)
    {
        $this->$lugar($this->archivo('foto.jpg', '<?php echo "ejecutado";'));

        $this->rechazada('Solo se aceptan fotos JPG o PNG.', $carpeta);
        $this->assertSame(0, DB::table('faltas')->count());
        $this->dontSeeInDatabase('users', ['first_name' => 'Nueva']);
    }

    /** Junto con la foto se manda otro dato: si se rechaza la foto, ese tampoco cambia. @dataProvider lugaresQueCambianLaFoto */
    public function testSiLaFotoSeRechazaQuedaTodoComoEstaba($lugar)
    {
        file_put_contents('usuarios/vieja.jpg', 'x');

        $this->$lugar($this->archivo('foto.gif', $this->dibujo('imagegif')), 'vieja.jpg');

        $this->assertFalse($this->cuerpo()['result']);
        $this->assertSame(['vieja.jpg'], $this->guardadas('usuarios'));
        $this->seeInDatabase('users', ['foto' => 'vieja.jpg', 'first_name' => 'Antes']);
        $this->dontSeeInDatabase('users', ['direccion' => 'Zona nueva']);
    }

    public function testLaExtensionSaleDelContenido()
    {
        $this->enMiCuenta($this->jpg('foto.png'));

        $this->assertStringEndsWith('.jpg', $this->anotada('usuarios'));
    }

    public function testUnaFotoDeMasDeCincoMegasSeRechaza()
    {
        $this->topeDelServidor(10485760);
        $this->enMiCuenta($this->png('foto.png', 5242881));
        $this->rechazada('La foto es muy grande. El máximo es 5 MB.');

        $this->enMiCuenta($this->png('foto.png', 5242880));
        $this->assertTrue($this->cuerpo()['result']);
    }

    public function testElTopeDelServidorMandaSiEsMenor()
    {
        $this->topeDelServidor(2097152);

        $this->enMiCuenta($this->archivo('foto.png', '', UPLOAD_ERR_INI_SIZE));

        $this->rechazada('La foto es muy grande. El máximo es 2 MB.');
    }

    /** PHP vacía el pedido entero: sin esto, Mi cuenta diría "se actualizó" sin haber cambiado nada. */
    public function testSiElPedidoPasaElTopeTambienAvisa()
    {
        $this->topeDelServidor(2097152, true);

        $this->enMiCuenta(null);

        $this->rechazada('La foto es muy grande. El máximo es 2 MB.');
    }

    public function testSiLaBaseFallaLaFotoNuevaNoQuedaSuelta()
    {
        file_put_contents('usuarios/vieja.jpg', 'x');
        $cuentas = $this->getMockBuilder(App\Movil\Datos\CuentasEnMySql::class)->setMethods(['guardarDatos'])->getMock();
        $cuentas->method('guardarDatos')->willThrowException(new Exception('falla a propósito'));
        $this->app->instance(App\Movil\Nucleo\Sesiones\Cuentas::class, $cuentas);

        $this->enMiCuenta($this->png(), 'vieja.jpg');

        $this->assertResponseStatus(500);
        $this->assertSame(['vieja.jpg'], $this->guardadas('usuarios'));
    }

    public function testBorrarSoloTocaFotosDeSuCarpeta()
    {
        file_put_contents('index.php', 'x');

        $this->app->make(App\Fotos\Fotos::class)->borrar('usuarios', '../index.php');

        $this->assertFileExists('index.php');
    }

    /** @dataProvider lugaresQueCambianLaFoto */
    public function testLaFotoNuevaReemplazaALaVieja($lugar)
    {
        file_put_contents('usuarios/vieja.jpg', 'x');

        $this->$lugar($this->png(), 'vieja.jpg');

        $this->assertCount(1, $this->guardadas('usuarios'));
        $this->assertNotContains('vieja.jpg', $this->guardadas('usuarios'));
    }

    /** @dataProvider lugaresQueCambianLaFoto */
    public function testSinFotoNuevaQuedaLaQueEstaba($lugar)
    {
        file_put_contents('usuarios/vieja.jpg', 'x');

        $this->$lugar(null, 'vieja.jpg');

        $this->assertTrue($this->cuerpo()['result'], $this->response->getContent());
        $this->assertSame(['vieja.jpg'], $this->guardadas('usuarios'));
        $this->assertSame('vieja.jpg', $this->anotada('usuarios'));
    }

    public function testMiCuentaCambiaLaFotoAunqueLaViejaYaNoEste()
    {
        $this->enMiCuenta($this->png(), 'perdida.jpg');

        $this->assertTrue($this->cuerpo()['result']);
        $this->assertCount(1, $this->guardadas('usuarios'));
    }

    public function testUnaFaltaGuardaDosFotosComoMaximo()
    {
        $this->alCrearFalta([$this->png(), $this->png(), $this->png()]);
        $this->rechazada('Se pueden subir 2 fotos como máximo.', 'disciplina');
        $this->assertSame(0, DB::table('faltas')->count());

        $this->alCrearFalta([$this->png(), $this->jpg()]);
        $this->assertTrue($this->cuerpo()['result']);
        $this->assertCount(2, $this->guardadas('disciplina'));
        $this->assertSame(2, DB::table('faltadetalles')->count());
    }

    public function testUnaFaltaSinElCampoDeFotosSeGuarda()
    {
        $this->alCrearFalta(null);

        $this->assertTrue($this->cuerpo()['result']);
    }

    /** Así llega del navegador cuando no se elige ninguna. */
    public function testUnaFaltaConElCampoDeFotosVacioSeGuarda()
    {
        $this->alCrearFalta(['name' => [''], 'type' => [''], 'tmp_name' => [''], 'error' => [UPLOAD_ERR_NO_FILE], 'size' => [0]]);

        $this->assertTrue($this->cuerpo()['result']);
    }

    public function testUnTextoNoEsUnaFoto()
    {
        $this->comoRol(2)->call('POST', 'ws/web/registrarestudiante', $this->datos() + ['foto' => '../index.php']);

        $this->assertTrue($this->cuerpo()['result'], $this->response->getContent());
        $this->assertNull($this->anotada('usuarios'));
    }

    // Cada lugar, como lo pide su pantalla. $vieja es la foto que ya tenía el usuario

    private function enMiCuenta($foto, $vieja = null)
    {
        $id = $this->conFoto(5, $vieja);
        $this->actingAs(App\User::find($id));
        $this->mandar('ws/web/mi-cuenta', ['direccion' => 'Zona nueva'], $foto);
    }

    /** Mi cuenta responde como las rutas nuevas. Se lleva a la forma de las demás para compartir las pruebas. */
    private function cuerpo()
    {
        $cuerpo = $this->cuerpoComoLlego();
        if (isset($cuerpo['mensaje'])) {
            return ['result' => true, 'message' => $cuerpo['mensaje']];
        }

        return isset($cuerpo['error']) ? ['result' => false, 'message' => $cuerpo['error']['mensaje']] : $cuerpo;
    }

    private function alEditarEstudiante($foto, $vieja = null)
    {
        $id = Hashids::encode($this->conFoto(5, $vieja));
        $this->comoRol(2)->mandar("ws/web/editar_usuario/$id", ['first_name' => 'Ana'], $foto);
    }

    private function alEditarUsuario($foto, $vieja = null)
    {
        $id = Hashids::encode($this->conFoto(3, $vieja));
        $this->comoRol(1)->mandar("crud/users/$id", ['_method' => 'PUT', 'first_name' => 'Ana'], $foto);
    }

    private function alCrearUsuario($foto)
    {
        $this->comoRol(1)->mandar('crud/users', $this->datos(), $foto);
    }

    private function alCrearUsuarioDelSistema($foto)
    {
        $this->comoRol(1)->mandar('ws/web/registrarusuariosistema', $this->datos(), $foto);
    }

    private function alCrearFalta($fotos)
    {
        list(, , $ficha) = $this->familia();
        $datos = ['ficha_inscripcion_id' => Hashids::encode($ficha), 'descripcion' => 'Llegó tarde'];
        $this->comoRol(3)->call('POST', 'crud/faltas', $datos, [], $fotos ? ['archivos' => is_array($fotos) ? $fotos : [$fotos]] : []);
    }

    private function mandar($ruta, array $datos, $foto)
    {
        $this->call('POST', $ruta, $datos, [], $foto ? ['foto' => $foto] : []);
    }

    private function conFoto($rol, $foto)
    {
        $id = $this->crearPersona('Antes', $rol);
        DB::table('users')->where('id', $id)->update(['foto' => $foto, 'email' => "ana$id@demo.test"]);

        return $id;
    }

    private function datos()
    {
        $pais = DB::table('paises')->insertGetId(['descripcion' => 'Guatemala']);
        $departamento = DB::table('departamentos')->insertGetId(['pais_id' => $pais, 'nombre' => 'Guatemala']);

        return [
            'municipio_id' => DB::table('municipios')->insertGetId(['departamento_id' => $departamento, 'descripcion' => 'Mixco']), 'first_name' => 'Nueva', 'last_name' => 'Persona', 'email' => 'nueva@demo.test',
            'password' => 'Demo1234', 'password_confirmation' => 'Demo1234', 'fecha_nacimiento' => '01-01-1990',
            'telefonos' => '55555555', 'direccion' => 'Zona 1', 'cui' => '1234567890123', 'no_igss' => '1234567890123',
            'genero' => 0, 'religion' => 'Ninguna', 'role' => 3,
        ];
    }

    private function rechazada($mensaje, $carpeta = 'usuarios')
    {
        $this->assertFalse($this->cuerpo()['result']);
        $this->assertSame($mensaje, $this->cuerpo()['message']);
        $this->assertSame([], $this->guardadas($carpeta));
    }

    /** Para no depender de la configuración de PHP del contenedor. */
    private function topeDelServidor($bytes, $descartado = false)
    {
        $tope = $this->getMockBuilder(App\Movil\Http\TopeDeSubida::class)->setMethods(['bytes', 'pedidoDescartado'])->getMock();
        $tope->method('bytes')->willReturn($bytes);
        $tope->method('pedidoDescartado')->willReturn($descartado);
        $this->app->instance(App\Movil\Http\TopeDeSubida::class, $tope);
    }

    /** El nombre que quedó en la base, para el usuario o la falta de esta prueba. */
    private function anotada($carpeta)
    {
        return $carpeta === 'usuarios'
            ? DB::table('users')->whereNotNull('foto')->where('foto', '<>', '')->orderBy('id', 'desc')->value('foto')
            : DB::table('faltadetalles')->orderBy('id', 'desc')->value('archivo');
    }
}
