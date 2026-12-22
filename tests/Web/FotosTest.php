<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';
require_once __DIR__ . '/FotosDePrueba.php';

/** Los siete lugares que guardan fotos (S-20). "Defecto" en el nombre: hoy está mal, y lo cambia la W-03. */
class FotosTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba {
        setUp as prepararBase;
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
            'falta desde /movil' => ['alCrearFaltaDesdeMovil', 'disciplina'],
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

    /** @dataProvider lugares */
    public function testDefectoS20GuardaUnArchivoQueElServidorEjecutaria($lugar, $carpeta)
    {
        $this->$lugar($this->imagenConPhp());

        $this->assertStringEndsWith('.php', $this->guardadas($carpeta)[0]);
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

    public function testDefectoUnaFaltaGuardaTresFotos()
    {
        $this->alCrearFalta([$this->png(), $this->png(), $this->png()]);

        $this->assertCount(3, $this->guardadas('disciplina'));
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

    public function testDefectoLaFotoSePuedeEscribirComoTexto()
    {
        $this->comoRol(2)->call('POST', 'ws/web/registrarestudiante', $this->datos() + ['foto' => '../index.php']);

        $this->assertTrue($this->cuerpo()['result'], $this->response->getContent());
        $this->assertSame('../index.php', $this->anotada('usuarios'));
    }

    // Cada lugar, como lo pide su pantalla. $vieja es la foto que ya tenía el usuario

    private function enMiCuenta($foto, $vieja = null)
    {
        $id = $this->conFoto(5, $vieja);
        $this->actingAs(App\User::find($id));
        $this->mandar('ws/web/editarperfil', ['first_name' => 'Ana', 'last_name' => 'Pérez'], $foto);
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

    /** No pide sesión (S-01). El aviso que manda después no sale: el contenedor no llega a Google. */
    private function alCrearFaltaDesdeMovil($foto)
    {
        list(, $alumno) = $this->familia();
        DB::table('users')->where('id', $alumno)->update(['carnet' => 'C-0001']);
        $datos = ['carnet' => 'C-0001', 'user_id' => $this->crearPersona('Docente', 3), 'descripcion' => 'Llegó tarde'];
        $this->call('POST', 'movil/disciplina/crearfalta', $datos, [], $foto ? ['archivos' => $foto] : []);
    }

    private function mandar($ruta, array $datos, $foto)
    {
        $this->call('POST', $ruta, $datos, [], $foto ? ['foto' => $foto] : []);
    }

    private function conFoto($rol, $foto)
    {
        $id = $this->crearPersona('Ana', $rol);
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

    /** El nombre que quedó en la base, para el usuario o la falta de esta prueba. */
    private function anotada($carpeta)
    {
        return $carpeta === 'usuarios'
            ? DB::table('users')->whereNotNull('foto')->where('foto', '<>', '')->orderBy('id', 'desc')->value('foto')
            : DB::table('faltadetalles')->orderBy('id', 'desc')->value('archivo');
    }
}
