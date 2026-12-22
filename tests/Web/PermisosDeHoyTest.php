<?php

use App\Movil\Http\SoloSecretaria;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/**
 * Fijan quién entra a cada ruta de la web. "Defecto" en el nombre: hoy está mal, y lo cambia una rebanada
 * junto con su prueba. Las demás no se tocan. La W-02 cerró las rutas de administración.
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

    public function rolesConPermiso()
    {
        return ['administrador' => [1], 'secretaría' => [2]];
    }

    /** El asistente (7) solo pasa asistencia: el filtro viejo lo dejaba entrar a casi todo. */
    public function rolesSinPermiso()
    {
        return ['docente' => [3], 'alumno' => [5], 'encargado' => [6], 'asistente' => [7]];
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

    /** Las llaves de facturación (FEL) no salen del servidor, tampoco para administración. @dataProvider roles */
    public function testAlNavegadorSoloLeLleganLosParametrosQueUsa($rol)
    {
        $this->parametro('CERTIFICADOR.INFILE.LLAVE_WS', 'llave-inventada');
        $this->parametro('URL_SOCKET', 'http://chat.prueba');
        $this->parametro('PIE_PAGINA', 'COLEGIO');

        $this->comoRol($rol)->post('ws/web/parametros');

        $this->assertEquals(['URL_SOCKET' => 'http://chat.prueba', 'PIE_PAGINA' => 'COLEGIO'], $this->cuerpo()['records']);
        $this->assertSame('llave-inventada', session('PARAMETROS')['CERTIFICADOR.INFILE.LLAVE_WS']);
    }

    public function testLaFichaDelAlumnoNoLlevaLasLlaves()
    {
        $this->parametro('CERTIFICADOR.INFILE.LLAVE_WS', 'llave-inventada');
        $this->parametro('DECIMALES_REPORTE_NOTAS', 'TRUE');
        list(, $alumno) = $this->familia();
        $this->comoRol(2)->post('ws/web/parametros');

        $this->get('ws/web/datosestudiante/' . Hashids::encode($alumno));

        // La pantalla de inscripción usa los decimales
        $this->assertEquals(['DECIMALES_REPORTE_NOTAS' => 'TRUE'], $this->cuerpo()['records']['parametros']);
    }

    /** @dataProvider rolesConPermiso */
    public function testAdministracionYSecretariaCambianUnAjuste($rol)
    {
        $this->parametro('IMPRIMIR_RECIBO', 'FALSE');

        $this->comoRol($rol)->desdeLaPantalla('POST', 'ws/web/parametros-update', ['parametro' => 'IMPRIMIR_RECIBO', 'valor' => 'TRUE']);

        $this->assertTrue($this->cuerpo()['result']);
        $this->seeInDatabase('parametros', ['parametro' => 'IMPRIMIR_RECIBO', 'valor' => 'TRUE']);
        $this->assertSame('TRUE', session('PARAMETROS')['IMPRIMIR_RECIBO']);
    }

    /** Los nueve de la ventana "Editar ajustes". Si se agrega uno a la ventana, va también en ParametroUpdateRequest. */
    public function testSeCambianTodosLosAjustesDeLaVentana()
    {
        preg_match_all('/parametro: "([A-Z_]+)"/', file_get_contents(resource_path('views/script.blade.php')), $enLaVentana);
        $ajustes = array_unique($enLaVentana[1]);
        $this->assertCount(9, $ajustes);
        $this->comoRol(2);

        foreach ($ajustes as $ajuste) {
            $this->parametro($ajuste, '"antes"');
            $this->desdeLaPantalla('POST', 'ws/web/parametros-update', ['parametro' => $ajuste, 'valor' => '"ahora"']);
            $this->seeInDatabase('parametros', ['parametro' => $ajuste, 'valor' => '"ahora"']);
        }
    }

    public function testNadieCambiaUnParametroQueNoEsUnAjuste()
    {
        $this->parametro('CERTIFICADOR.INFILE.LLAVE_WS', 'llave-inventada');

        $this->comoRol(1)->desdeLaPantalla('POST', 'ws/web/parametros-update', ['parametro' => 'CERTIFICADOR.INFILE.LLAVE_WS', 'valor' => 'otra']);

        $this->assertFalse($this->cuerpo()['result']);
        $this->seeInDatabase('parametros', ['parametro' => 'CERTIFICADOR.INFILE.LLAVE_WS', 'valor' => 'llave-inventada']);
    }

    /** Alumno y docente la usan en su panel y en Disciplina: tiene que seguir abierta. @dataProvider roles */
    public function testTodosVenLosCiclosActivos($rol)
    {
        $this->ciclo(2049);

        $this->comoRol($rol)->get('crud/ciclos');

        $this->assertTrue($this->cuerpo()['result']);
        $this->assertContains(2049, array_column($this->cuerpo()['records'], 'ciclo'));
    }

    /** @dataProvider rolesConPermiso */
    public function testAdministracionYSecretariaVenEditanYBorranUnCiclo($rol)
    {
        $id = $this->ciclo(2049);
        $ruta = 'crud/ciclos/' . Hashids::encode($id);
        $this->comoRol($rol);

        $this->get($ruta);
        $this->assertSame(2049, $this->cuerpo()['records']['ciclo']);

        $this->desdeLaPantalla('PUT', $ruta, ['ciclo' => 2048, 'activo' => 1]);
        $this->seeInDatabase('ciclos', ['id' => $id, 'ciclo' => 2048]);

        $this->desdeLaPantalla('DELETE', $ruta);
        $this->assertNotNull(DB::table('ciclos')->where('id', $id)->value('deleted_at'));
    }

    /** Es de un programa de escritorio y no pide sesión: solo puede leer (S-24). */
    public function testDesdeElEscritorioLosCiclosSoloSeLeen()
    {
        $id = $this->ciclo(2049);
        $ruta = 'desktop/pos/ciclos/' . Hashids::encode($id);

        $this->get('desktop/pos/ciclos');
        $this->assertContains(2049, array_column($this->cuerpo()['records'], 'ciclo'));
        $this->get($ruta);
        $this->assertSame(2049, $this->cuerpo()['records']['ciclo']);

        $this->put($ruta, ['ciclo' => 2048, 'activo' => 1]);
        $this->assertResponseStatus(405);
        $this->delete($ruta);
        $this->assertResponseStatus(405);
        $this->seeInDatabase('ciclos', ['id' => $id, 'ciclo' => 2049, 'deleted_at' => null]);
    }

    /** @dataProvider rolesConPermiso */
    public function testAdministracionYSecretariaCreanFrases($rol)
    {
        $this->comoRol($rol)->desdeLaPantalla('POST', 'crud/frases', ['frase' => 'Frase de prueba', 'autor' => 'Nadie']);

        $this->seeInDatabase('frases', ['frase' => 'Frase de prueba']);
    }

    /** @dataProvider rolesConPermiso */
    public function testAdministracionYSecretariaCreanLasUnidadesDeUnCiclo($rol)
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $ciclo = DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->value('ciclo_id');
        DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->update(['estado' => 1]);

        $this->comoRol($rol)->desdeLaPantalla('POST', "ws/web/load-course-unit/$ciclo");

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

    /** @dataProvider rolesConPermiso */
    public function testAdministracionYSecretariaBuscanUnAlumno($rol)
    {
        list(, $alumno, $ficha) = $this->familia();
        DB::table('users')->where('id', $alumno)->update(['carnet' => 'C-0001']);
        $ciclo = DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->value('ciclo_id');

        $this->comoRol($rol)->get("ws/web/buscarestudiante?tipobusqueda=2&busqueda=C-0001&idciclo=$ciclo");

        $this->assertSame('C-0001', $this->cuerpo()['records'][0]['carnet']);
    }

    /** @dataProvider rolesSinPermiso */
    public function testNadieMasEntraALasRutasDeAdministracion($rol)
    {
        $this->parametro('IMPRIMIR_RECIBO', 'FALSE');
        $ciclo = $this->ciclo(2049);
        $id = Hashids::encode($ciclo);
        $this->comoRol($rol);

        foreach ([
            ['POST', 'ws/web/parametros-update', ['parametro' => 'IMPRIMIR_RECIBO', 'valor' => 'TRUE']],
            ['POST', 'ws/web/parametros-ajustes'],
            ['GET', "crud/ciclos/$id"],
            ['PUT', "crud/ciclos/$id", ['ciclo' => 2048, 'activo' => 1]],
            ['DELETE', "crud/ciclos/$id"],
            ['GET', 'layouts/frases'],
            ['GET', 'paginate/getfrases'],
            ['GET', 'crud/frases'],
            ['POST', 'crud/frases', ['frase' => 'Frase de prueba', 'autor' => 'Nadie']],
            ['PUT', "crud/frases/$id", ['frase' => 'Otra']],
            ['DELETE', "crud/frases/$id"],
            ['POST', "ws/web/load-course-unit/$ciclo"],
            ['GET', "ws/web/buscarestudiante?tipobusqueda=2&busqueda=C-0001&idciclo=$ciclo"],
        ] as $pedido) {
            $this->desdeLaPantalla($pedido[0], $pedido[1], isset($pedido[2]) ? $pedido[2] : []);
            $this->assertSame(403, $this->response->getStatusCode(), "$pedido[0] $pedido[1]");
        }

        $this->seeInDatabase('parametros', ['parametro' => 'IMPRIMIR_RECIBO', 'valor' => 'FALSE']);
        $this->seeInDatabase('ciclos', ['id' => $ciclo, 'ciclo' => 2049, 'deleted_at' => null]);
        $this->dontSeeInDatabase('frases', ['frase' => 'Frase de prueba']);
    }

    /** No se ejecuta, porque certifica ante la SAT: solo se mira qué controles tiene la ruta. */
    public function testCertificarUnReciboPideAdministracionOSecretaria()
    {
        $ruta = $this->app['router']->getRoutes()->match(Illuminate\Http\Request::create('ws/web/certificar-recibo/1', 'POST'));

        $this->assertEquals(['web', 'auth', SoloSecretaria::class], array_values($ruta->middleware()));
    }

    /** Certificaban y anulaban recibos fijos ante la SAT, y "welcome" mandaba un correo sin pedir sesión. No se piden: se buscan. */
    public function testYaNoExistenLasRutasDePrueba()
    {
        $rutas = array_map(function ($ruta) {
            return $ruta->getUri();
        }, $this->app['router']->getRoutes()->getRoutes());

        $this->assertContains('ws/web/certificar-recibo/{id}', $rutas);
        $this->assertNotContains('ws/web/test-fel', $rutas);
        $this->assertNotContains('ws/web/test-fel-anulacion', $rutas);
        $this->assertNotContains('welcome', $rutas);
    }

    /** Como lo pide jQuery en las pantallas. Sin este encabezado, SoloSecretaria rechaza los cambios. */
    private function desdeLaPantalla($metodo, $ruta, array $datos = [])
    {
        $this->call($metodo, $ruta, $datos, [], [], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);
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
