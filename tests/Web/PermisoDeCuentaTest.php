<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Code review 2, regla 1: solo un administrador maneja las cuentas de administrador y de secretaría, y cambia roles. */
class PermisoDeCuentaTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    public function quienesRegistran()
    {
        return ['secretaría' => [2], 'asistente' => [7]];
    }

    /** @dataProvider quienesRegistran */
    public function testNadieSeVuelveAdministrador($rol)
    {
        $yo = $this->usuario($rol);

        $this->actingAs($yo)->editar($yo->id, ['role' => 1]);

        $this->rechazado();
        $this->assertSame($rol, $this->rolDe($yo->id));
    }

    /** @dataProvider quienesRegistran */
    public function testNoTocanCuentasDeAdministradorNiDeSecretaria($rol)
    {
        foreach ([1, 2] as $reservado) {
            $otro = $this->usuario($reservado)->id;
            $this->comoRol($rol);

            $this->editar($otro, ['email' => 'mio@prueba.local']);
            $this->rechazado();
            $this->json('POST', 'ws/web/editar_usuario/' . Hashids::encode($otro), ['email' => 'mio@prueba.local']);
            $this->rechazado();
            $this->json('DELETE', 'crud/users/' . Hashids::encode($otro));
            $this->rechazado();

            $this->seeInDatabase('users', ['id' => $otro, 'email' => null, 'deleted_at' => null]);
        }
    }

    /** Sin rol, la columna pone 2: secretaría. @dataProvider quienesRegistran */
    public function testNoCreanCuentasReservadasNiSinRol($rol)
    {
        $antes = DB::table('users')->count() + 1;
        $this->comoRol($rol);
        foreach (['1', '2'] as $reservado) {
            $this->json('POST', 'ws/web/registrarusuariosistema', $this->datos(['role' => $reservado]));
            $this->rechazado();
            $this->json('POST', 'crud/users', $this->datos(['role' => $reservado]));
            $this->rechazado();
        }

        $this->json('POST', 'crud/users', $this->datos());

        $this->rechazado();
        $this->assertSame($antes, DB::table('users')->count());
    }

    /** @dataProvider quienesRegistran */
    public function testNoCambianElRolDeNadie($rol)
    {
        $docente = $this->usuario(3)->id;

        $this->comoRol($rol)->editar($docente, ['role' => 5]);

        $this->rechazado();
        $this->assertSame(3, $this->rolDe($docente));
    }

    /** La pantalla de docentes siempre manda role=3: el mismo rol no es un cambio. @dataProvider quienesRegistran */
    public function testSiguenEditandoDocentesAlumnosYEncargados($rol)
    {
        $this->comoRol($rol);
        foreach ([3 => ['role' => '3'], 5 => [], 6 => []] as $deQuien => $extra) {
            $id = $this->usuario($deQuien)->id;

            $this->editar($id, $extra + ['first_name' => 'Corregido']);

            $this->assertResponseStatus(200);
            $this->seeInDatabase('users', ['id' => $id, 'first_name' => 'Corregido', 'role' => $deQuien]);
        }
    }

    /** @dataProvider quienesRegistran */
    public function testSiguenCreandoDocentes($rol)
    {
        $this->comoRol($rol)->json('POST', 'ws/web/registrarusuariosistema', $this->datos(['role' => '3']));

        $this->assertResponseStatus(200);
        $this->seeInDatabase('users', ['email' => 'nueva@prueba.local', 'role' => 3]);
    }

    public function testElAdministradorPuedeTodo()
    {
        $secretaria = $this->usuario(2)->id;
        $this->comoRol(1);

        $this->json('POST', 'ws/web/registrarusuariosistema', $this->datos(['role' => '1']));
        $this->assertResponseStatus(200);
        $this->editar($secretaria, ['first_name' => 'Corregida', 'role' => 3]);
        $this->assertResponseStatus(200);

        $this->seeInDatabase('users', ['email' => 'nueva@prueba.local', 'role' => 1]);
        $this->seeInDatabase('users', ['id' => $secretaria, 'first_name' => 'Corregida', 'role' => 3]);
    }

    private function editar($id, array $datos)
    {
        $this->json('PUT', 'crud/users/' . Hashids::encode($id), $datos);
    }

    private function rolDe($id)
    {
        return (int) DB::table('users')->where('id', $id)->value('role');
    }

    private function rechazado()
    {
        $this->assertResponseStatus(403);
        $this->assertFalse($this->cuerpo()['result']);
    }

    private function datos(array $cambios = [])
    {
        $pais = DB::table('paises')->insertGetId(['descripcion' => 'Guatemala']);
        $departamento = DB::table('departamentos')->insertGetId(['pais_id' => $pais, 'nombre' => 'Guatemala']);

        return $cambios + [
            'municipio_id' => DB::table('municipios')->insertGetId(['departamento_id' => $departamento, 'descripcion' => 'Mixco']),
            'first_name' => 'Nueva', 'last_name' => 'Persona', 'email' => 'nueva@prueba.local',
            'password' => 'Demo1234', 'password_confirmation' => 'Demo1234', 'fecha_nacimiento' => '01-01-1990',
            'telefonos' => '55555555', 'direccion' => 'Zona 1', 'cui' => '1234567890123', 'no_igss' => '1234567890123',
            'genero' => 0, 'religion' => 'Ninguna',
        ];
    }
}
