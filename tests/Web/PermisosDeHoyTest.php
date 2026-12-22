<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/**
 * Pruebas de caracterización: fijan quién entra HOY a cada ruta de la web, también donde está mal.
 * "Defecto" en el nombre: lo cambia una rebanada, y esa rebanada cambia la prueba. Las demás no se tocan.
 */
class PermisosDeHoyTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    public function roles()
    {
        return ['administrador' => [1], 'secretaría' => [2], 'docente' => [3], 'alumno' => [5], 'asistente' => [7]];
    }

    /** @dataProvider roles */
    public function testTodosRecibenLosParametrosEnSuSesion($rol)
    {
        $this->parametro('DECIMALES_REPORTE_NOTAS', 'TRUE');

        $this->comoRol($rol)->post('ws/web/parametros');

        // Los paneles y reportes los leen de la sesión: esto tiene que seguir igual al cerrar S-21
        $this->assertSame('TRUE', session('PARAMETROS')['DECIMALES_REPORTE_NOTAS']);
    }

    /** @dataProvider roles */
    public function testTodosRecibenLaDireccionDelChat($rol)
    {
        $this->parametro('URL_SOCKET', 'http://chat.prueba');

        $this->comoRol($rol)->post('ws/web/parametros');

        $this->assertSame('http://chat.prueba', $this->cuerpo()['records']['URL_SOCKET']);
    }

    /** @dataProvider roles */
    public function testDefectoS21TodosRecibenLasLlavesDeFacturacion($rol)
    {
        $this->parametro('CERTIFICADOR.INFILE.LLAVE_WS', 'llave-inventada');

        $this->comoRol($rol)->post('ws/web/parametros');

        $this->assertSame('llave-inventada', $this->cuerpo()['records']['CERTIFICADOR.INFILE.LLAVE_WS']);
    }

    /** @dataProvider roles */
    public function testDefectoS21TodosCambianParametros($rol)
    {
        $this->parametro('IMPRIMIR_RECIBO', 'FALSE');

        $this->comoRol($rol)->post('ws/web/parametros-update', ['parametro' => 'IMPRIMIR_RECIBO', 'valor' => 'TRUE']);

        $this->seeInDatabase('parametros', ['parametro' => 'IMPRIMIR_RECIBO', 'valor' => 'TRUE']);
    }

    /** Alumno y docente la usan en su panel y en Disciplina: tiene que seguir abierta. @dataProvider roles */
    public function testTodosVenLosCiclosActivos($rol)
    {
        $this->ciclo(2049);

        $this->comoRol($rol)->get('crud/ciclos');

        $this->assertTrue($this->cuerpo()['result']);
        $this->assertContains(2049, array_column($this->cuerpo()['records'], 'ciclo'));
    }

    /** @dataProvider roles */
    public function testDefectoS21TodosEditanUnCiclo($rol)
    {
        $id = $this->ciclo(2049);

        $this->comoRol($rol)->put('crud/ciclos/' . Hashids::encode($id), ['ciclo' => 2048, 'activo' => 1]);

        $this->seeInDatabase('ciclos', ['id' => $id, 'ciclo' => 2048]);
    }

    /** @dataProvider roles */
    public function testDefectoS21TodosBorranUnCicloVacio($rol)
    {
        $id = $this->ciclo(2049);

        $this->comoRol($rol)->delete('crud/ciclos/' . Hashids::encode($id));

        $this->assertNotNull(DB::table('ciclos')->where('id', $id)->value('deleted_at'));
    }

    /** @dataProvider roles */
    public function testDefectoS21TodosCreanFrases($rol)
    {
        $this->comoRol($rol)->post('crud/frases', ['frase' => 'Frase de prueba', 'autor' => 'Nadie']);

        $this->seeInDatabase('frases', ['frase' => 'Frase de prueba']);
    }

    /** @dataProvider roles */
    public function testDefectoS21TodosCreanLasUnidadesDeUnCiclo($rol)
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $ciclo = DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->value('ciclo_id');
        DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->update(['estado' => 1]);

        $this->comoRol($rol)->post("ws/web/load-course-unit/$ciclo");

        $this->assertSame(4, DB::table('course_units')->where('teacher_course_id', $clase)->count());
    }

    /** @dataProvider roles */
    public function testDefectoS21TodosLeenYResuelvenCualquierFalta($rol)
    {
        list(, , $ficha) = $this->familia();
        $falta = DB::table('faltas')->insertGetId([
            'ficha_inscripcion_id' => $ficha, 'user_id' => $this->crearPersona('Otra docente', 3), 'descripcion' => 'Llegó tarde',
        ]);
        $this->comoRol($rol);

        $this->get('crud/faltas/' . Hashids::encode($falta));
        $this->assertSame('Llegó tarde', $this->cuerpo()['records']['informacionfalta']['descripcion']);

        $this->post('ws/web/resolverfalta/' . Hashids::encode($falta), ['sanciones' => '[]', 'resolucion' => 'Aviso', 'estado' => 2]);
        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => 2, 'resolucion' => 'Aviso']);
    }

    /** @dataProvider roles */
    public function testDefectoS22TodosListanALosAlumnosDeUnCiclo($rol)
    {
        list(, $alumno, $ficha) = $this->familia();
        DB::table('users')->where('id', $alumno)->update(['carnet' => 'C-0001']);
        $ciclo = DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->value('ciclo_id');

        $this->comoRol($rol)->get("ws/web/buscarestudiante?tipobusqueda=2&busqueda=C-0001&idciclo=$ciclo");

        $this->assertSame('C-0001', $this->cuerpo()['records'][0]['carnet']);
    }

    /** No se ejecuta, porque certifica ante la SAT: solo se mira qué controles tiene la ruta. */
    public function testDefectoS21CertificarUnReciboSoloPideSesion()
    {
        $ruta = $this->app['router']->getRoutes()->match(Illuminate\Http\Request::create('ws/web/certificar-recibo/1', 'POST'));

        $this->assertEquals(['web', 'auth'], array_values($ruta->middleware()));
    }

    private function parametro($nombre, $valor)
    {
        DB::table('parametros')->insert(['parametro' => $nombre, 'valor' => $valor]);
    }

    private function ciclo($anio)
    {
        return DB::table('ciclos')->insertGetId(['ciclo' => $anio, 'activo' => 1]);
    }
}
