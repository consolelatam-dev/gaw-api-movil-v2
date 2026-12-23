<?php

use App\Movil\Nucleo\Activacion\GenerarCodigo;
use App\Movil\Nucleo\Claves\EnlacesDeClave;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** Code review 2, regla 3: cambiar la contraseña, por cualquier camino, cierra todo lo que estaba abierto. */
class CerrarAccesosTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const CLAVE = 'Clave-123';
    const NUEVA = 'Nueva-456';

    public function caminos()
    {
        return [
            'secretaría' => ['desdeSecretaria', 6],
            'código de activación' => ['conCodigo', 6],
            'enlace del correo' => ['conEnlace', 5],
            'Mi cuenta' => ['enMiCuenta', 5],
            'app Flutter' => ['enFlutter', 5],
        ];
    }

    /** @dataProvider caminos */
    public function testCierraTodoYSoloLoDeEsaPersona($camino, $rol)
    {
        list($id, $otro) = [$this->cuenta($rol, 'rosa'), $this->cuenta($rol, 'luis')];
        $this->abrirTodo($id);
        $this->abrirTodo($otro);

        $this->$camino($id);

        $this->assertTrue(password_verify(self::NUEVA, $this->fila($id)->password), $this->response->getContent());
        $this->assertSame([0, 0, false, false], $this->abierto($id));
        $this->assertSame([1, 1, true, true], $this->abierto($otro));
    }

    public function testEnLaAppSigueSoloEsteTelefono()
    {
        $id = $this->cuenta(6, 'rosa');
        $this->abrirTodo($id);
        $este = $this->token($id);
        $this->telefono($id, hash('sha256', $este), 'este');

        $this->json('PUT', '/mobile/v2/perfil/clave', ['clave_actual' => self::CLAVE, 'clave_nueva' => self::NUEVA],
            ['Authorization' => "Bearer $este"]);

        $this->assertResponseStatus(204);
        $this->assertSame([hash('sha256', $este)], DB::table('sesiones_movil')->where('user_id', $id)->pluck('huella')->all());
        $this->assertSame(['este'], DB::table('dispositivos')->where('user_id', $id)->pluck('direccion')->all());
    }

    public function testCambiarElCorreoAnulaElEnlacePeroNoCierraNada()
    {
        $propio = $this->cuenta(5, 'rosa');
        $deSecretaria = $this->cuenta(5, 'luis');
        $deAlumno = $this->cuenta(5, 'ana');
        array_map([$this, 'abrirTodo'], [$propio, $deSecretaria, $deAlumno]);

        $this->actingAs(User::find($propio))
            ->json('POST', 'ws/web/mi-cuenta', ['correo' => 'rosa2@prueba.local', 'clave_actual' => self::CLAVE]);
        $this->assertResponseStatus(200);
        $this->actingAs(User::find($this->crearPersona('Secretaria', 2)));
        $this->json('PUT', 'crud/users/' . Hashids::encode($deSecretaria), ['email' => 'luis2@prueba.local']);
        $this->json('POST', 'ws/web/editar_usuario/' . Hashids::encode($deAlumno), ['email' => 'ana2@prueba.local']);

        foreach (['rosa2' => $propio, 'luis2' => $deSecretaria, 'ana2' => $deAlumno] as $correo => $id) {
            $this->assertSame("$correo@prueba.local", $this->fila($id)->email);
            $this->assertSame([1, 1, false, true], $this->abierto($id));
        }
    }

    public function testEditarOtroDatoNoCierraNada()
    {
        $id = $this->cuenta(5, 'rosa');
        $this->abrirTodo($id);

        $this->actingAs(User::find($this->crearPersona('Secretaria', 2)))
            ->json('PUT', 'crud/users/' . Hashids::encode($id), ['first_name' => 'Rosario', 'email' => 'rosa@prueba.local']);

        $this->assertSame('Rosario', $this->fila($id)->first_name);
        $this->assertSame([1, 1, true, true], $this->abierto($id));
    }

    private function desdeSecretaria($id)
    {
        $this->actingAs(User::find($this->crearPersona('Secretaria', 2)))->json('PUT', 'crud/users/' . Hashids::encode($id), [
            'email' => 'rosa@prueba.local', 'password' => self::NUEVA, 'password_confirmation' => self::NUEVA,
        ]);
    }

    private function conCodigo($id)
    {
        $codigo = app(GenerarCodigo::class)->ejecutar($id)['codigo'];
        $this->json('POST', '/mobile/v2/activaciones',
            ['codigo' => $codigo, 'correo' => 'rosa@prueba.local', 'password' => self::NUEVA]);
    }

    private function conEnlace($id)
    {
        $this->call('POST', 'clave/' . $this->enlace($id), ['password' => self::NUEVA]);
    }

    private function enMiCuenta($id)
    {
        $this->actingAs(User::find($id))
            ->json('POST', 'ws/web/mi-cuenta/clave', ['clave_actual' => self::CLAVE, 'clave_nueva' => self::NUEVA]);
    }

    private function enFlutter()
    {
        config(['movil.apagar_app_anterior' => false]);
        $this->json('POST', '/mobile/change-password',
            ['email' => 'rosa@prueba.local', 'oldPassword' => self::CLAVE, 'newPassword' => self::NUEVA]);
    }

    private function cuenta($rol, $nombre)
    {
        $id = $this->crearPersona($nombre, $rol);
        DB::table('users')->where('id', $id)->update(['email' => "$nombre@prueba.local", 'password' => bcrypt(self::CLAVE)]);

        return $id;
    }

    /** Una sesión de la app con su teléfono, la de Flutter y un enlace sin usar. */
    private function abrirTodo($id)
    {
        $this->telefono($id, hash('sha256', $this->token($id)), "tel-$id");
        DB::table('users')->where('id', $id)->update(['remember_token' => 'flutter']);
        $ahora = new DateTimeImmutable();
        app(EnlacesDeClave::class)->guardar($id, hash('sha256', $this->enlace($id)), $ahora, $ahora->modify('+1 hour'));
    }

    private function enlace($id)
    {
        return hash('sha256', "enlace-$id");
    }

    private function telefono($id, $huella, $direccion)
    {
        DB::table('dispositivos')->insert([
            'user_id' => $id, 'direccion' => $direccion, 'sesion_huella' => $huella, 'visto_en' => date('Y-m-d H:i:s'),
        ]);
    }

    /** @return array sesiones, teléfonos con avisos, si el enlace sirve, y si sigue la sesión de Flutter */
    private function abierto($id)
    {
        return [
            DB::table('sesiones_movil')->where('user_id', $id)->count(),
            DB::table('dispositivos')->where('user_id', $id)->count(),
            app(EnlacesDeClave::class)->sirve(hash('sha256', $this->enlace($id)), new DateTimeImmutable()),
            // Al salir de la web, Laravel no la vacía: pone otra al azar. La de Flutter muere igual
            $this->fila($id)->remember_token === 'flutter',
        ];
    }

    private function fila($id)
    {
        return DB::table('users')->where('id', $id)->first();
    }
}
