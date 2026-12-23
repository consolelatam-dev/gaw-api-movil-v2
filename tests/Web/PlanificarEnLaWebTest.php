<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Lo que hacen hoy las rutas viejas de crear, editar y asignar. Las marcadas "Defecto" cambian en la W-12. */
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
        $this->enviar($this->docente, 'addTopic', ['course_unit_id' => $this->unidad, 'title' => 'La célula', 'description' => 'Partes', 'credits' => 30]);
        $this->assertResponseStatus(200);
        $tema = DB::table('topics')->where('course_unit_id', $this->unidad)->first();
        $this->assertEquals(['La célula', 'Partes', 30], [$tema->title, $tema->description, $tema->credits]);

        $this->enviar($this->docente, 'updateTopic', ['topic' => [
            'id' => $tema->id, 'course_unit_id' => $this->unidad, 'title' => 'Renovado', 'description' => 'Otra', 'credits' => 40,
        ]]);
        $this->assertResponseStatus(200);
        $tema = DB::table('topics')->where('id', $tema->id)->first();
        $this->assertEquals(['Renovado', 'Otra', 40], [$tema->title, $tema->description, $tema->credits]);
    }

    public function testLosTemasNoPasanDelValorDeLaUnidad()
    {
        $this->tema($this->unidad, 'Tema', ['credits' => 60]);

        $this->enviar($this->docente, 'addTopic', ['course_unit_id' => $this->unidad, 'title' => 'Otro', 'credits' => 41]);

        $this->assertResponseStatus(404);
        $this->assertSame(1, DB::table('topics')->where('course_unit_id', $this->unidad)->count());
    }

    public function testCreaUnaTareaYLaAsignaALosActivos()
    {
        $tema = $this->tema($this->unidad, 'Tema');
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);

        $this->enviar($this->docente, 'addTask', $this->pedidoDeTarea($tema));

        $this->assertResponseStatus(200);
        $tarea = DB::table('tasks')->where('topic_id', $tema)->first();
        $this->assertEquals(['Ensayo', 5, 1], [$tarea->title, $tarea->value, $tarea->accept_delays]);
        $this->assertEquals([$this->ana], $this->asignados($tarea->id));
    }

    public function testLasTareasNoPasanDelTema()
    {
        $tema = $this->tema($this->unidad, 'Tema', ['credits' => 4]);

        $this->enviar($this->docente, 'addTask', $this->pedidoDeTarea($tema));

        $this->assertResponseStatus(404);
        $this->assertSame(0, DB::table('tasks')->where('topic_id', $tema)->count());
    }

    /** Defecto S-11: no revisa de quién es la clase. */
    public function testDefectoOtroDocenteCreaYEditaEnUnaClaseAjena()
    {
        $otro = $this->usuario(3);
        $tema = $this->tema($this->unidad, 'Tema');
        $tarea = $this->tarea($tema, 'Mapa');

        $this->enviar($otro, 'addTopic', ['course_unit_id' => $this->unidad, 'title' => 'Ajeno', 'credits' => 1]);
        $this->assertResponseStatus(200);
        $this->enviar($otro, 'updateTopic', ['topic' => ['id' => $tema, 'course_unit_id' => $this->unidad, 'title' => 'Pisado', 'credits' => 30]]);
        $this->assertResponseStatus(200);
        $this->enviar($otro, 'addTask', $this->pedidoDeTarea($tema));
        $this->assertResponseStatus(200);
        $this->enviar($otro, 'updateTask', ['task' => ['id' => $tarea, 'title' => 'Pisada', 'active_since' => '2026-12-01 08:00:00'] + $this->pedidoDeTarea($tema)]);
        $this->assertResponseStatus(200);
        $this->assertSame('Pisada', DB::table('tasks')->where('id', $tarea)->value('title'));
    }

    /** Defecto S-12: un alumno ve la lista de la sección y asigna, también a alguien de otra sección. */
    public function testDefectoUnAlumnoVeLaListaYAsigna()
    {
        $tarea = $this->tarea($this->tema($this->unidad, 'Tema'), 'Mapa');
        $deOtraSeccion = $this->familia('Eva', null, 3)[1];
        $alumno = App\User::find($this->ana);

        $this->enviar($alumno, 'listOfStudentsByCourse', ['task_id' => $tarea]);
        $this->assertResponseStatus(200);
        $this->enviar($alumno, 'manualTaskAssignment', ['task_id' => $tarea, 'user_id' => $deOtraSeccion]);
        $this->assertResponseStatus(200);
        $this->assertEquals([$deOtraSeccion], $this->asignados($tarea));
    }

    /** Defecto: al pasar una tarea a otro tema resta su valor del tema nuevo, y el tema queda excedido. */
    public function testDefectoPasarUnaTareaAOtroTemaLoDejaExcedido()
    {
        $tarea = $this->tarea($this->tema($this->unidad, 'Uno'), 'Mapa', ['value' => 10]);
        $lleno = $this->tema($this->unidad, 'Lleno', ['credits' => 10]);
        $this->tarea($lleno, 'Ensayo', ['value' => 10]);

        $this->enviar($this->docente, 'updateTask', ['task' => ['id' => $tarea, 'title' => 'Mapa', 'value' => 10, 'active_since' => '2026-12-01 08:00:00'] + $this->pedidoDeTarea($lleno)]);

        $this->assertResponseStatus(200);
        $this->assertEquals(20, DB::table('tasks')->where('topic_id', $lleno)->sum('value'));
    }

    /** Defecto: acepta créditos negativos, títulos repetidos, un tema menor que sus tareas y una tarea que vence antes de abrir. */
    public function testDefectoAceptaDatosSinSentido()
    {
        $tema = $this->tema($this->unidad, 'Tema');
        $this->tarea($tema, 'Mapa', ['value' => 10]);

        $this->enviar($this->docente, 'addTopic', ['course_unit_id' => $this->unidad, 'title' => 'Tema', 'credits' => -5]);
        $this->assertResponseStatus(200);
        $this->enviar($this->docente, 'updateTopic', ['topic' => ['id' => $tema, 'course_unit_id' => $this->unidad, 'title' => 'Tema', 'credits' => 1]]);
        $this->assertResponseStatus(200);
        $otro = $this->tema($this->unidad, 'Otro');
        $this->enviar($this->docente, 'addTask', ['active_since' => '2037-01-01 08:00:00', 'active_until' => '2020-01-01 08:00:00'] + $this->pedidoDeTarea($otro));
        $this->assertResponseStatus(200);
    }

    private function enviar($quien, $ruta, array $datos)
    {
        $this->actingAs($quien)->post("ws/web/$ruta", $datos);
    }

    private function pedidoDeTarea($tema)
    {
        return [
            'topic_id' => $tema, 'title' => 'Ensayo', 'description' => 'Una página', 'value' => 5,
            'active_since' => date('Y-m-d H:i'), 'active_until' => date('Y-m-d H:i', strtotime('+7 days')), 'accept_delays' => 1,
        ];
    }

    private function asignados($tarea)
    {
        return DB::table('assigned_tasks')->where('task_id', $tarea)->orderBy('user_id')->pluck('user_id')->all();
    }
}
