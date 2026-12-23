<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/**
 * W-12: el docente crea, edita y asigna desde la web. Las reglas son las de la app y se prueban en PlanificacionTest;
 * aquí se comprueba que la web las usa, y lo que es solo de la web.
 */
class PlanificarEnLaWebTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    private $docente;
    private $ana;
    private $ficha;
    private $unidad;

    public function setUp()
    {
        parent::setUp();
        $this->docente = $this->usuario(3);
        list(, $this->ana, $this->ficha) = $this->familia();
        $this->unidad = $this->unidad($this->curso($this->ficha, 'Lectura', ['user_id' => $this->docente->id]));
    }

    public function testCreaYEditaUnTema()
    {
        $this->enviar('POST', "unidades/{$this->unidad}/temas", ['titulo' => 'La célula', 'descripcion' => 'Partes', 'puntos' => 30]);
        $this->assertResponseStatus(201);
        $tema = DB::table('topics')->where('id', $this->cuerpo()['id'])->first();
        $this->assertEquals([$this->unidad, 'La célula', 'Partes', 30], [$tema->course_unit_id, $tema->title, $tema->description, $tema->credits]);

        // Decisión A: sin descripción, y con un título de menos de 4 letras
        $this->enviar('PUT', "temas/{$tema->id}", ['titulo' => 'ADN', 'descripcion' => '', 'puntos' => 40]);
        $this->assertResponseStatus(204);
        $tema = DB::table('topics')->where('id', $tema->id)->first();
        $this->assertEquals(['ADN', null, 40], [$tema->title, $tema->description, $tema->credits]);
    }

    public function testLosTemasNoPasanDelValorDeLaUnidad()
    {
        $this->tema($this->unidad, 'Tema', ['credits' => 60]);

        $this->enviar('POST', "unidades/{$this->unidad}/temas", ['titulo' => 'Otro', 'puntos' => 41]);

        $this->comprobarRechazo(409, 'unidad_sin_espacio', 'puntos');
        $this->assertSame(1, DB::table('topics')->where('course_unit_id', $this->unidad)->count());
    }

    public function testCreaUnaTareaYLaAsignaALosActivos()
    {
        $tema = $this->tema($this->unidad, 'Tema');
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);

        $this->enviar('POST', "temas/$tema/tareas", $this->pedidoDeTarea());

        $this->assertResponseStatus(201);
        $tarea = DB::table('tasks')->where('id', $this->cuerpo()['id'])->first();
        $this->assertEquals([$tema, 'Ensayo', 5, 1], [$tarea->topic_id, $tarea->title, $tarea->value, $tarea->accept_delays]);
        $this->assertEquals([$this->ana], $this->asignados($tarea->id));
    }

    public function testLasTareasNoPasanDelTema()
    {
        $tema = $this->tema($this->unidad, 'Tema', ['credits' => 4]);

        $this->enviar('POST', "temas/$tema/tareas", $this->pedidoDeTarea());

        $this->comprobarRechazo(409, 'tema_sin_espacio', 'valor');
        $this->assertSame(0, DB::table('tasks')->where('topic_id', $tema)->count());
    }

    /** S-11 */
    public function testOtroDocenteNoTocaUnaClaseAjena()
    {
        $tema = $this->tema($this->unidad, 'Tema');
        $tarea = $this->tarea($tema, 'Mapa');
        $deTema = ['titulo' => 'Pisado', 'puntos' => 1];
        $otro = $this->usuario(3);

        foreach ([
            ['POST', "unidades/{$this->unidad}/temas", $deTema, 'unidad_no_encontrada'],
            ['PUT', "temas/$tema", $deTema, 'tema_no_encontrado'],
            ['POST', "temas/$tema/tareas", $this->pedidoDeTarea(), 'tema_no_encontrado'],
            ['PUT', "tareas/$tarea", ['tema_id' => $tema] + $this->pedidoDeTarea(), 'tarea_no_encontrada'],
            ['GET', "tareas/$tarea/alumnos", [], 'tarea_no_encontrada'],
            ['PUT', "tareas/$tarea/alumnos", [], 'tarea_no_encontrada'],
            ['PUT', "tareas/$tarea/alumnos/{$this->ana}", [], 'tarea_no_encontrada'],
        ] as list($metodo, $ruta, $datos, $motivo)) {
            $this->enviar($metodo, $ruta, $datos, $otro);
            $this->comprobarRechazo(404, $motivo);
        }

        $this->assertSame(1, DB::table('topics')->where('course_unit_id', $this->unidad)->count());
        $this->assertSame(['Mapa'], DB::table('tasks')->where('topic_id', $tema)->pluck('title')->all());
        $this->assertSame([], $this->asignados($tarea));
    }

    /** S-12: ni el alumno ni los demás roles, y sin sesión tampoco. */
    public function testSoloEntraElDocente()
    {
        $tema = $this->tema($this->unidad, 'Tema');
        $tarea = $this->tarea($tema, 'Mapa');
        $rutas = [
            ['POST', "unidades/{$this->unidad}/temas"], ['PUT', "temas/$tema"], ['POST', "temas/$tema/tareas"], ['PUT', "tareas/$tarea"],
            ['GET', "tareas/$tarea/alumnos"], ['PUT', "tareas/$tarea/alumnos"], ['PUT', "tareas/$tarea/alumnos/{$this->ana}"],
        ];
        foreach ($rutas as list($metodo, $ruta)) {
            $this->json($metodo, "ws/web/tareas-docente/$ruta");
            $this->assertResponseStatus(401);
        }
        foreach ([1, 2, 5, 6, 7] as $rol) {
            foreach ($rutas as list($metodo, $ruta)) {
                $this->enviar($metodo, $ruta, [], $this->usuario($rol));
                $this->assertResponseStatus(403);
            }
        }
        $this->assertSame([], $this->asignados($tarea));
    }

    public function testLasRutasViejasYaNoExisten()
    {
        $this->actingAs($this->docente);
        foreach (['addTopic', 'updateTopic', 'addTask', 'updateTask', 'listOfStudentsByCourse', 'manualTaskAssignment'] as $ruta) {
            $this->json('POST', "ws/web/$ruta");
            $this->assertResponseStatus(404);
        }
    }

    public function testPasarUnaTareaAOtroTemaNoLoDejaExcedido()
    {
        $tema = $this->tema($this->unidad, 'Uno');
        $tarea = $this->tarea($tema, 'Mapa', ['value' => 10]);
        $lleno = $this->tema($this->unidad, 'Lleno', ['credits' => 10]);
        $this->tarea($lleno, 'Ensayo', ['value' => 10]);

        $this->enviar('PUT', "tareas/$tarea", ['tema_id' => $lleno, 'valor' => 10] + $this->pedidoDeTarea());

        $this->comprobarRechazo(409, 'tema_sin_espacio', 'valor');
        $this->assertEquals($tema, DB::table('tasks')->where('id', $tarea)->value('topic_id'));
    }

    public function testRechazaDatosSinSentidoYDiceElCampo()
    {
        $tema = $this->tema($this->unidad, 'Tema');
        $this->tarea($tema, 'Mapa', ['value' => 10]);
        $temas = "unidades/{$this->unidad}/temas";

        $this->enviar('POST', $temas, ['titulo' => 'Otro', 'puntos' => -5]);
        $this->comprobarRechazo(422, 'puntos_invalidos', 'puntos');
        $this->enviar('POST', $temas, ['titulo' => 'TEMA', 'puntos' => 5]);
        $this->comprobarRechazo(409, 'titulo_repetido', 'titulo');
        $this->enviar('POST', $temas, ['titulo' => 'Mapa 😀', 'puntos' => 5]);
        $this->comprobarRechazo(422, 'texto_con_emoji', 'titulo');
        $this->enviar('PUT', "temas/$tema", ['titulo' => 'Tema', 'puntos' => 9]);
        $this->comprobarRechazo(409, 'menos_que_sus_tareas', 'puntos');
        $this->enviar('POST', "temas/$tema/tareas", ['vence' => '2020-01-01T08:00:00'] + $this->pedidoDeTarea());
        $this->comprobarRechazo(422, 'vence_en_el_pasado', 'vence');
    }

    /** Regla 15: la ventana recibe las fechas con segundos, y al devolverlas igual una tarea vencida se puede corregir. */
    public function testCorrigeUnaTareaVencidaConLoQueRecibioLaVentana()
    {
        $tema = $this->tema($this->unidad, 'Tema');
        $tarea = $this->tarea($tema, 'Mapa', ['active_until' => '2020-02-01 23:59:59', 'active_since' => '2020-01-01 08:00:00']);
        $this->asignar($tarea, $this->ana, ['status' => 3, 'score' => 8]);
        $this->asignar($tarea, $this->hermano('Luis'), ['status' => 2]);

        $edicion = $this->ver("unidades/{$this->unidad}/temas")['temas'][0]['tareas'][0]['edicion'];
        $this->assertSame([
            'instrucciones' => 'Leer', 'acepta_atrasos' => false,
            'abre' => '2020-01-01T08:00:00', 'vence' => '2020-02-01T23:59:59', 'calificadas' => 1,
        ], $edicion);

        // Decisión C: el valor sube aunque ya haya notas, y la nota no cambia
        unset($edicion['calificadas']);
        $this->enviar('PUT', "tareas/$tarea", ['tema_id' => $tema, 'titulo' => 'Corregida', 'valor' => 20] + $edicion);
        $this->assertResponseStatus(204);
        $guardada = DB::table('tasks')->where('id', $tarea)->first();
        $this->assertEquals(['Corregida', 20, '2020-02-01 23:59:59'], [$guardada->title, $guardada->value, $guardada->active_until]);
        $this->assertEquals(8, DB::table('assigned_tasks')->where('task_id', $tarea)->where('user_id', $this->ana)->value('score'));

        $this->enviar('PUT', "tareas/$tarea", ['tema_id' => $tema, 'titulo' => 'Corregida', 'valor' => 7] + $edicion);
        $this->comprobarRechazo(409, 'menos_que_una_nota', 'valor');
    }

    /** Regla 19: la hora de inicio que se propone es la del servidor. */
    public function testDiceLaHoraDelColegio()
    {
        $ahora = $this->ver("unidades/{$this->unidad}/temas")['ahora'];

        $this->assertRegExp('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d$/', $ahora);
        $this->assertEquals(time(), strtotime($ahora), '', 5);
    }

    /** Decisión B */
    public function testAsignaDeAUnoYATodosLosQueFaltan()
    {
        $tarea = $this->tarea($this->tema($this->unidad, 'Tema'), 'Mapa');
        $luis = $this->hermano('Luis');
        $sara = $this->hermano('Sara');
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);
        $deOtraSeccion = $this->familia('Eva', null, 3)[1];
        $this->asignar($tarea, $this->ana, ['status' => 3, 'score' => 8]);
        $persona = function ($id, $nombre) {
            return ['id' => $id, 'nombre' => "$nombre Pérez"];
        };

        $this->assertSame(
            ['faltan' => [$persona($luis, 'Luis'), $persona($sara, 'Sara')], 'asignados' => [$persona($this->ana, 'Ana')]],
            $this->ver("tareas/$tarea/alumnos")
        );
        foreach ([$retirado, $deOtraSeccion] as $otro) {
            $this->enviar('PUT', "tareas/$tarea/alumnos/$otro");
            $this->comprobarRechazo(404, 'alumno_no_encontrado');
        }
        $this->enviar('PUT', "tareas/$tarea/alumnos/$sara");
        $this->assertResponseStatus(204);
        $this->assertSame([$persona($luis, 'Luis')], $this->ver("tareas/$tarea/alumnos")['faltan']);

        // Repetirlo no asigna dos veces ni toca lo que ya estaba
        foreach ([1, 2] as $vez) {
            $this->enviar('PUT', "tareas/$tarea/alumnos");
            $this->assertResponseStatus(204);
        }
        $esperados = [$this->ana, $luis, $sara];
        sort($esperados);
        $this->assertEquals($esperados, $this->asignados($tarea));
        $this->assertSame([], $this->ver("tareas/$tarea/alumnos")['faltan']);
        $this->assertEquals(8, DB::table('assigned_tasks')->where('task_id', $tarea)->where('user_id', $this->ana)->value('score'));
    }

    private function enviar($metodo, $ruta, array $datos = [], $quien = null)
    {
        $this->actingAs($quien ?: $this->docente)->json($metodo, "ws/web/tareas-docente/$ruta", $datos);
    }

    private function ver($ruta)
    {
        $this->enviar('GET', $ruta);
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function comprobarRechazo($estado, $motivo, $campo = null)
    {
        $this->comprobarError($estado, $motivo);
        $error = $this->cuerpo()['error'];
        $this->assertSame($campo, isset($error['campo']) ? $error['campo'] : null);
    }

    private function pedidoDeTarea()
    {
        return [
            'titulo' => 'Ensayo', 'instrucciones' => 'Una página', 'valor' => 5, 'abre' => date('Y-m-d\\TH:i:s'),
            'vence' => date('Y-m-d\\TH:i:s', strtotime('+7 days')), 'acepta_atrasos' => true,
        ];
    }

    private function asignados($tarea)
    {
        return DB::table('assigned_tasks')->where('task_id', $tarea)->orderBy('user_id')->pluck('user_id')->all();
    }
}
