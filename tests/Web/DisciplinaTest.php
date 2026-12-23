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
    public function testAlumnoEncargadoYAsistenteNoEntranANada($rol, $comision)
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        $ficha = DB::table('faltas')->where('id', $falta)->value('ficha_inscripcion_id');
        $this->entrar($rol, $comision)->withSession(['ciclosesiondisciplina' => $this->cicloActual()]);

        foreach ([
            ['GET', 'layouts/disciplina'],
            ['GET', 'paginate/getfaltas?estado=1'],
            ['GET', 'ws/web/fichasinscripcionesporciclodisciplina'],
            ['POST', 'ws/web/cambiarciclosesiondisciplina/' . $this->cicloActual()->id],
            ['GET', 'crud/faltas/' . Hashids::encode($falta)],
            ['POST', 'crud/faltas', ['ficha_inscripcion_id' => Hashids::encode($ficha), 'descripcion' => 'Inventada']],
            ['POST', 'ws/web/resolverfalta/' . Hashids::encode($falta), ['sanciones' => '[]', 'resolucion' => 'Aviso', 'estado' => 2]],
        ] as $pedido) {
            $this->call($pedido[0], $pedido[1], isset($pedido[2]) ? $pedido[2] : []);
            $this->assertSame(403, $this->response->getStatusCode(), "$pedido[0] $pedido[1]");
        }

        $this->dontSeeInDatabase('faltas', ['descripcion' => 'Inventada']);
        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => 1, 'resolucion' => null]);
    }

    /** Tampoco un alumno con una falta anotada a su nombre: el autor solo cuenta si es docente. */
    public function testSerElAutorNoAlcanzaSiNoEsDocente()
    {
        $alumno = $this->crearPersona('Alumno', 5);
        $falta = $this->faltaDe($alumno);

        $this->actingAs(User::find($alumno))->abrir($falta);

        $this->assertResponseStatus(403);
    }

    public function testElDocenteNoAbreLaFaltaDeOtro()
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));

        $this->entrar(3)->abrir($falta);

        $this->assertResponseStatus(403);
        $this->assertNotContains('Llegó tarde', $this->response->getContent());
    }

    public function testElDocenteNoResuelveNiLasSuyas()
    {
        $yo = $this->crearPersona('Docente', 3);
        $falta = $this->faltaDe($yo);

        $this->actingAs(User::find($yo))->resolver($falta, ['sanciones' => $this->sanciones($this->sancion())]);

        $this->assertResponseStatus(403);
        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => 1, 'resolucion' => null]);
        $this->dontSeeInDatabase('falta_sanciones', ['falta_id' => $falta]);
    }

    public function testElDocenteNoRecibeElEncargadoNiElHistorialDeSuFalta()
    {
        $yo = $this->crearPersona('Docente', 3);
        $falta = $this->faltaConHistorial($yo);

        $this->actingAs(User::find($yo))->abrir($falta);

        $datos = $this->cuerpo()['records']['informacionestudiante'];
        $this->assertSame(['nombres' => '', 'direccion' => '', 'telefonos' => '', 'email' => ''], $datos['encargado']);
        $this->assertSame([], $datos['historialfaltas']);
        $this->assertNotContains('Encargado de Ana', $this->response->getContent());
    }

    /** Igual que una ajena: así no se puede averiguar cuáles existen. */
    public function testAlDocenteUnaFaltaQueNoExisteTambienLeDa403()
    {
        $this->entrar(3)->abrir(999999999);

        $this->assertResponseStatus(403);
    }

    public function quedoCerrada()
    {
        return ['resuelta' => [2, 'Esta falta ya fue resuelta.'], 'anulada' => [3, 'Esta falta ya fue anulada.']];
    }

    /** @dataProvider quedoCerrada */
    public function testUnaFaltaCerradaNoSeVuelveAResolver($estado, $mensaje)
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        $sanciones = $this->sanciones($this->sancion());
        $this->entrar(2)->resolver($falta, ['sanciones' => $sanciones, 'estado' => $estado]);

        $this->resolver($falta, ['sanciones' => $sanciones, 'resolucion' => 'Otra', 'estado' => 5 - $estado]);

        $this->assertFalse($this->cuerpo()['result']);
        $this->assertSame($mensaje, $this->cuerpo()['message']);
        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => $estado, 'resolucion' => 'Aviso']);
        $this->assertSame(1, DB::table('falta_sanciones')->where('falta_id', $falta)->count());
    }

    public function estadosInvalidos()
    {
        return ['pendiente' => [1], 'inventado' => [9], 'vacío' => [''], 'texto' => ['2x']];
    }

    /** @dataProvider estadosInvalidos */
    public function testSoloSePuedeResolverOAnular($estado)
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));

        $this->entrar(2)->resolver($falta, ['estado' => $estado]);

        $this->assertFalse($this->cuerpo()['result']);
        $this->seeInDatabase('faltas', ['id' => $falta, 'estado' => 1, 'resolucion' => null]);
    }

    public function testLaMismaSancionDosVecesSeGuardaUnaSola()
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        $una = json_decode($this->sanciones($this->sancion()), true);

        $this->entrar(2)->resolver($falta, ['sanciones' => json_encode(array_merge($una, $una))]);

        $this->assertTrue($this->cuerpo()['result']);
        $this->assertSame(1, DB::table('falta_sanciones')->where('falta_id', $falta)->count());
    }

    public function testLaListaTraeSoloLasDelCicloYElEstadoPedidosDeLaMasNuevaALaMasVieja()
    {
        $autor = $this->crearPersona('Otra docente', 3);
        list(, , $ficha) = $this->familia();
        list(, , $deOtroCiclo) = $this->familia('Beto', $this->anio() - 1);
        $this->anotar($ficha, $autor, ['descripcion' => 'Vieja', 'created_at' => '2026-02-01 08:00:00']);
        $this->anotar($ficha, $autor, ['descripcion' => 'Nueva', 'created_at' => '2026-03-01 08:00:00']);
        $this->anotar($ficha, $autor, ['descripcion' => 'Con hora propia', 'created_at' => '2026-01-01 08:00:00', 'fechahora' => '2026-02-15 08:00:00']);
        $this->anotar($ficha, $autor, ['descripcion' => 'Resuelta', 'estado' => 2, 'resolucion' => 'Aviso', 'usuario_resolvio' => $autor]);
        $this->anotar($deOtroCiclo, $autor, ['descripcion' => 'De otro ciclo']);

        $this->entrar(2)->pedirLista();
        $this->assertSame(['Nueva', 'Con hora propia', 'Vieja'], array_column($this->cuerpo()['data'], 'descripcion'));
        $this->assertSame('2026-02-15 08:00:00', $this->cuerpo()['data'][1]['fechahora']);

        $this->pedirLista(2);
        $fila = $this->cuerpo()['data'][0];
        $this->assertSame(['Pérez Ana', 'Pérez Otra docente', 'Aviso', 'Pérez Otra docente'],
            array_map('trim', [$fila['estudiante'], $fila['registro'], $fila['resolucion'], $fila['resolvio']]));
        $this->assertContains('btn-verboleta', $fila['action']);
    }

    /** Un retirado ya no se puede elegir, pero lo que hizo no se borra. */
    public function testLaListaConservaLasFaltasDeUnRetirado()
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        DB::table('ficha_inscripciones')->update(['estado' => 0]);

        $this->entrar(2)->pedirLista();

        $this->assertSame(['Llegó tarde'], array_column($this->cuerpo()['data'], 'descripcion'));
    }

    public function testElBuscadorDeLaListaEncuentraPorAlumnoYPorInfraccion()
    {
        $autor = $this->crearPersona('Otra docente', 3);
        list(, , $ana) = $this->familia('Ana');
        list(, , $beto) = $this->familia('Beto');
        $this->anotar($ana, $autor, ['descripcion' => 'Llegó tarde']);
        $this->anotar($beto, $autor, ['descripcion' => 'Rompió un vidrio']);
        $this->entrar(2);

        foreach (['beto' => 'Rompió un vidrio', 'TARDE' => 'Llegó tarde'] as $busqueda => $esperada) {
            $this->pedirLista(1, $busqueda);
            $this->assertSame([$esperada], array_column($this->cuerpo()['data'], 'descripcion'));
        }
    }

    public function testParaCrearSoloSeOfrecenAlumnosActivos()
    {
        list(, , $ana) = $this->familia('Ana');
        list(, , $retirado) = $this->familia('Beto');
        DB::table('ficha_inscripciones')->where('id', $retirado)->update(['estado' => 0]);

        $this->entrar(3)->withSession(['ciclosesiondisciplina' => $this->cicloActual()])
            ->get('ws/web/fichasinscripcionesporciclodisciplina');

        $this->assertSame([Hashids::encode($ana)], array_column($this->cuerpo()['records'], 'ficha_id'));
        $this->assertContains('Ana', $this->cuerpo()['records'][0]['estudiante']);
    }

    public function descripcionesInvalidas()
    {
        return ['vacía' => ['', 'Escribe la descripción'], 'espacios' => ['   ', 'Escribe la descripción'], 'emoji' => ['Se rió 😀', 'Quita los emojis']];
    }

    /** @dataProvider descripcionesInvalidas */
    public function testNoSeCreaSinUnaDescripcionValida($descripcion, $mensaje)
    {
        list(, , $ficha) = $this->familia();

        $this->entrar(3)->crear($ficha, $descripcion);

        $this->noSeCreo($mensaje);
    }

    public function testNoSeCreaSinAlumno()
    {
        $this->familia();

        $this->entrar(3)->post('crud/faltas', ['descripcion' => 'Llegó tarde']);

        $this->noSeCreo('Elige un alumno.');
    }

    public function testNoSeCreaUnaFaltaAUnRetirado()
    {
        list(, , $ficha) = $this->familia();
        DB::table('ficha_inscripciones')->where('id', $ficha)->update(['estado' => 0]);

        $this->entrar(3)->crear($ficha);

        $this->noSeCreo('no tiene una inscripción activa');
    }

    public function testNoSeCreaUnaFaltaEnUnCicloQueNoEsElElegido()
    {
        list(, , $ficha) = $this->familia('Ana', $this->anio() - 1);

        $this->entrar(3)->withSession(['ciclosesiondisciplina' => $this->cicloActual() ?: $this->nuevoCiclo()])->crear($ficha);

        $this->noSeCreo('no tiene una inscripción activa');
    }

    /** Lo que se eligió en la pantalla manda, aunque no sea el ciclo de este año. */
    public function testSeCreaUnaFaltaEnOtroCicloSiEsElElegido()
    {
        list(, , $ficha) = $this->familia('Ana', $this->anio() - 1);
        $ciclo = Ciclos::where('ciclo', $this->anio() - 1)->first();

        $this->entrar(3)->withSession(['ciclosesiondisciplina' => $ciclo])->crear($ficha);

        $this->assertTrue($this->cuerpo()['result']);
    }

    /** Si no, el navegador lo ejecutaría. */
    public function testLaListaMandaComoTextoLoQueAlguienEscribio()
    {
        $this->faltaDe($this->crearPersona('Otra docente', 3), ['descripcion' => '<img src=x onerror=alert(1)>']);

        $this->entrar(2)->pedirLista();

        $this->assertSame('&lt;img src=x onerror=alert(1)&gt;', $this->cuerpo()['data'][0]['descripcion']);
    }

    public function testMasAlumnosNoSonMasConsultas()
    {
        $autor = $this->crearPersona('Otra docente', 3);
        $this->faltaDe($autor);
        $this->entrar(2);
        $antes = [$this->consultas([$this, 'pedirLista']), $this->consultas([$this, 'pedirAlumnos'])];
        for ($i = 0; $i < 5; $i++) {
            $this->faltaDe($autor);
        }

        $this->assertSame($antes, [$this->consultas([$this, 'pedirLista']), $this->consultas([$this, 'pedirAlumnos'])]);
    }

    public function testLaListaDeAlumnosNoTraeDatosDelEncargado()
    {
        $this->familia();

        $this->entrar(3)->pedirAlumnos();

        $this->assertSame(['ficha_id', 'carnet', 'estudiante'], array_keys($this->cuerpo()['records'][0]));
    }

    public function testElTelefonoSigueSiendoUnEnlaceYNoEjecutaLoQueAlguienEscribio()
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));
        DB::table('users')->where('role', 5)->update(['telefonos' => '5555-1234,<img src=x>']);

        $this->entrar(2)->abrir($falta);

        $this->assertSame([
            ['phone' => '<a href="tel:55551234">55551234</a>'],
            ['phone' => '<a href="tel:&lt;img src=x&gt;">&lt;img src=x&gt;</a>'],
        ], $this->cuerpo()['records']['informacionestudiante']['estudiante']['telefonos']);
    }

    /** Antes, si faltaba quien resolvió otra falta del alumno, no se abría ninguna de las suyas. */
    public function testAbreLaFaltaAunqueNoSeSepaQuienResolvioOtra()
    {
        $falta = $this->faltaConHistorial($this->crearPersona('Otra docente', 3));
        DB::table('faltas')->where('id', '<>', $falta)->update(['estado' => 2, 'usuario_resolvio' => null]);

        $this->entrar(2)->abrir($falta);

        $this->assertSame('RESUELTO', $this->cuerpo()['records']['informacionestudiante']['historialfaltas'][0]['resolve']);
    }

    /** Cerrar sin escribir nada se permite: la pantalla pregunta antes (decisión A de la W-19). */
    public function testSePuedeCerrarSinResolucionNiSanciones()
    {
        $falta = $this->faltaDe($this->crearPersona('Otra docente', 3));

        $this->entrar(2)->resolver($falta, ['resolucion' => '']);

        $this->assertTrue($this->cuerpo()['result']);
    }

    private function noSeCreo($mensaje)
    {
        $this->assertFalse($this->cuerpo()['result']);
        $this->assertContains($mensaje, $this->cuerpo()['message']);
        $this->assertSame(0, DB::table('faltas')->count());
    }

    private function consultas(callable $pedido)
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $pedido();
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }

    private function pedirAlumnos()
    {
        $this->withSession(['ciclosesiondisciplina' => $this->cicloActual()])->get('ws/web/fichasinscripcionesporciclodisciplina');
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

    /** Con $busqueda, manda lo mismo que DataTables cuando alguien escribe en "Buscar". */
    private function pedirLista($estado = 1, $busqueda = null)
    {
        $datos = ['estado' => $estado];
        if ($busqueda !== null) {
            $datos += ['draw' => 1, 'start' => 0, 'length' => 10, 'search' => ['value' => $busqueda, 'regex' => 'false']];
            foreach (['estudiante', 'registro', 'descripcion'] as $columna) {
                $datos['columns'][] = ['data' => $columna, 'name' => $columna, 'searchable' => 'true', 'orderable' => 'false',
                    'search' => ['value' => '', 'regex' => 'false']];
            }
        }
        // La biblioteca de tablas lee el pedido de $_GET y se queda con el primero: sin esto, la búsqueda no le llegaría
        $_GET = $datos;
        $this->app->forgetInstance('datatables');
        $this->withSession(['ciclosesiondisciplina' => $this->cicloActual()])->get('paginate/getfaltas?' . http_build_query($datos));
        $_GET = [];
    }

    private function crear($ficha, $descripcion = 'Llegó tarde')
    {
        $this->post('crud/faltas', ['ficha_inscripcion_id' => Hashids::encode($ficha), 'descripcion' => $descripcion]);
    }

    private function nuevoCiclo()
    {
        $this->familia('Otra persona');

        return $this->cicloActual();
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
