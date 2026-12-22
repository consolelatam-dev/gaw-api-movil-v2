<?php

use App\Ciclos;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Quién ve, crea y resuelve una falta en la web (S-21, reglas de la W-04 en R-65). */
class DisciplinaTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    public function quienesVenTodo()
    {
        return ['administrador' => [1, 0], 'secretaría' => [2, 0], 'docente de la comisión' => [3, 1]];
    }

    public function quienesCrean()
    {
        return $this->quienesVenTodo() + ['docente' => [3, 0]];
    }

    /** Con disciplina_tempt en 1 a propósito: ese permiso solo vale para un docente. */
    public function quienesNoEntran()
    {
        return ['alumno' => [5, 1], 'encargado' => [6, 1], 'asistente' => [7, 1]];
    }

    /** @dataProvider quienesVenTodo */
    public function testVeTodasLasFaltasDeLaLista($rol, $comision)
    {
        $this->faltaDe($this->crearPersona('Otra docente', 3));

        $this->entrar($rol, $comision)->pedirLista();

        $this->assertSame(['Llegó tarde'], array_column($this->cuerpo()['data'], 'descripcion'));
        $this->assertContains('btn-darseguimieno', $this->cuerpo()['data'][0]['action']);
    }

    public function testElDocenteSoloVeEnLaListaLasQueCreo()
    {
        $yo = $this->crearPersona('Docente', 3);
        $this->faltaDe($this->crearPersona('Otra docente', 3), ['descripcion' => 'De otra']);
        $this->faltaDe($yo, ['descripcion' => 'Mía']);

        $this->actingAs(User::find($yo))->pedirLista();

        $this->assertSame(['Mía'], array_column($this->cuerpo()['data'], 'descripcion'));
        $this->assertNotContains('btn-darseguimieno', $this->cuerpo()['data'][0]['action']);
    }

    /** @dataProvider quienesCrean */
    public function testCreaUnaFaltaASuNombre($rol, $comision)
    {
        list(, , $ficha) = $this->familia();
        $this->entrar($rol, $comision);

        $this->crear($ficha);

        $this->assertTrue($this->cuerpo()['result']);
        $this->seeInDatabase('faltas', ['ficha_inscripcion_id' => $ficha, 'user_id' => Auth::id(), 'estado' => 1]);
    }

    /** @dataProvider quienesCrean */
    public function testUsaLaPantallaLaListaDeAlumnosYElCiclo($rol, $comision)
    {
        list(, , $ficha) = $this->familia();
        $this->entrar($rol, $comision)->get('layouts/disciplina');
        $this->assertResponseOk();

        $this->get('ws/web/fichasinscripcionesporciclodisciplina');
        $this->assertSame([Hashids::encode($ficha)], array_column($this->cuerpo()['records'], 'ficha_id'));

        $this->post('ws/web/cambiarciclosesiondisciplina/' . $this->cicloActual()->id);
        $this->assertTrue($this->cuerpo()['result']);
    }

    /** @dataProvider quienesVenTodo */
    public function testAbreCualquierFaltaConElEncargadoYElHistorial($rol, $comision)
    {
        $falta = $this->faltaConHistorial($this->crearPersona('Otra docente', 3));

        $this->entrar($rol, $comision)->abrir($falta);

        $datos = $this->cuerpo()['records']['informacionestudiante'];
        $this->assertContains('Encargado de Ana', $datos['encargado']['nombres']);
        $this->assertSame(['Otra falta'], array_column($datos['historialfaltas'], 'foul'));
    }

    /** @dataProvider quienesVenTodo */
    public function testResuelveUnaFaltaDeOtraPersona($rol, $comision)
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        $this->entrar($rol, $comision);

        $this->resolver($falta, ['es_reincidente' => 1, 'sanciones' => $this->sanciones($this->sancion())]);

        $this->assertTrue($this->cuerpo()['result']);
        $this->seeInDatabase('faltas', [
            'id' => $falta, 'estado' => 2, 'resolucion' => 'Aviso', 'es_reincidente' => 1, 'usuario_resolvio' => Auth::id(),
        ]);
        $this->assertSame(1, DB::table('falta_sanciones')->where('falta_id', $falta)->count());
    }

    /** @dataProvider quienesVenTodo */
    public function testAnulaUnaFalta($rol, $comision)
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));

        $this->entrar($rol, $comision)->resolver($falta, ['estado' => 3]);

        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => 3]);
    }

    /** Lo que su pantalla usa para la boleta. */
    public function testElDocenteAbreLaBoletaDeUnaFaltaSuya()
    {
        $yo = $this->crearPersona('Docente', 3);
        $falta = $this->faltaDe($yo, ['estado' => 2, 'resolucion' => 'Aviso', 'usuario_resolvio' => $yo]);

        $this->actingAs(User::find($yo))->abrir($falta);

        $datos = $this->cuerpo()['records'];
        $this->assertContains('Ana', $datos['informacionestudiante']['estudiante']['nombres']);
        $this->assertSame('Aviso', $datos['informacionfalta']['resolucion']);
        $this->assertArrayHasKey('asignadas', $datos['tiposanciones']);
    }

    /** @dataProvider quienesNoEntran */
    public function testDefectoAlumnoEncargadoYAsistenteEntranATodo($rol, $comision)
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        $ficha = DB::table('faltas')->where('id', $falta)->value('ficha_inscripcion_id');
        $this->entrar($rol, $comision)->get('layouts/disciplina');
        $this->assertResponseOk();

        $this->get('ws/web/fichasinscripcionesporciclodisciplina');
        $this->assertCount(1, $this->cuerpo()['records']);

        $this->crear($ficha);
        $this->seeInDatabase('faltas', ['ficha_inscripcion_id' => $ficha, 'user_id' => Auth::id()]);
    }

    public function testDefectoElDocenteRecibeElEncargadoYElHistorialDeSuFalta()
    {
        $yo = $this->crearPersona('Docente', 3);
        $falta = $this->faltaConHistorial($yo);

        $this->actingAs(User::find($yo))->abrir($falta);

        $datos = $this->cuerpo()['records']['informacionestudiante'];
        $this->assertContains('Encargado de Ana', $datos['encargado']['nombres']);
        $this->assertCount(1, $datos['historialfaltas']);
    }

    public function testDefectoResolverDosVecesRepiteLasSancionesYPisaLaResolucion()
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        $sanciones = $this->sanciones($this->sancion());
        $this->entrar(2)->resolver($falta, ['sanciones' => $sanciones]);

        $this->resolver($falta, ['sanciones' => $sanciones, 'resolucion' => 'Otra', 'estado' => 3]);

        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => 3, 'resolucion' => 'Otra']);
        $this->assertSame(2, DB::table('falta_sanciones')->where('falta_id', $falta)->count());
    }

    public function testDefectoAceptaCualquierEstado()
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));

        $this->entrar(2)->resolver($falta, ['estado' => 9]);

        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => 9]);
    }

    private function entrar($rol, $comision = 0)
    {
        $id = $this->crearPersona('Persona', $rol);
        DB::table('users')->where('id', $id)->update(['disciplina_tempt' => $comision]);

        return $this->actingAs(User::find($id));
    }

    private function cicloActual()
    {
        return Ciclos::where('ciclo', $this->anio())->first();
    }

    private function pedirLista($estado = 1)
    {
        $this->withSession(['ciclosesiondisciplina' => $this->cicloActual()])->get("paginate/getfaltas?estado=$estado");
    }

    private function crear($ficha)
    {
        $this->post('crud/faltas', ['ficha_inscripcion_id' => Hashids::encode($ficha), 'descripcion' => 'Llegó tarde']);
    }

    private function abrir($falta)
    {
        $this->get('crud/faltas/' . Hashids::encode($falta));
    }

    private function resolver($falta, array $cambios = [])
    {
        $this->post('ws/web/resolverfalta/' . Hashids::encode($falta), $cambios + ['sanciones' => '[]', 'resolucion' => 'Aviso', 'estado' => 2]);
    }

    private function sancion()
    {
        return DB::table('tipofaltas')->insertGetId(['descripcion' => 'Impuntualidad', 'sancion' => 'Aviso', 'nivel' => 1]);
    }

    private function sanciones($id)
    {
        return json_encode([['id' => Hashids::encode($id)]]);
    }

    private function faltaDe($autor, array $cambios = [])
    {
        list(, , $ficha) = $this->familia();

        return $this->anotar($ficha, $autor, $cambios);
    }

    private function faltaConHistorial($autor)
    {
        list(, , $ficha) = $this->familia();
        $this->anotar($ficha, $this->crearPersona('Un tercero', 3), ['descripcion' => 'Otra falta']);

        return $this->anotar($ficha, $autor);
    }

    private function anotar($ficha, $autor, array $cambios = [])
    {
        return DB::table('faltas')->insertGetId($cambios + [
            'ficha_inscripcion_id' => $ficha, 'user_id' => $autor, 'descripcion' => 'Llegó tarde', 'estado' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
