<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Las rutas de siempre de la pantalla Tareas. Las usa el alumno hasta la W-14; el docente ya no (W-13). */
class TareasDelDocenteTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    private $docente;
    private $ana;
    private $ficha;
    private $unidad;
    private $tema;
    private $tarea;

    public function setUp()
    {
        parent::setUp();
        $this->docente = $this->usuario(3);
        list(, $this->ana, $this->ficha) = $this->familia();
        $this->unidad = $this->unidad($this->curso($this->ficha, 'Lectura', ['user_id' => $this->docente->id]));
        $this->tema = $this->tema($this->unidad, 'La célula');
        $this->tarea = $this->tarea($this->tema, 'Ensayo');
        $this->asignar($this->tarea, $this->ana, ['status' => 3, 'score' => 8, 'mime' => 'pdf', 'delivered_at' => '2026-12-10 09:06:00']);
    }

    public function testLosTemasAjenosNoSalen()
    {
        $this->assertCount(1, $this->temas($this->docente));
        $this->assertCount(0, $this->temas($this->usuario(3)));
    }

    /** La pantalla del alumno se cambia en la W-14: hasta entonces recibe lo mismo. */
    public function testElAlumnoRecibeSusTareasSoloConSuEntrega()
    {
        $luis = $this->hermano('Luis');
        $this->asignar($this->tarea, $luis);
        $sinAsignar = $this->tarea($this->tema, 'Mapa');

        $tareas = $this->tareas(App\User::find($this->ana));

        $this->assertEquals([$this->tarea, $sinAsignar], array_column($tareas, 'id'));
        $this->assertEquals([$this->ana], array_column($tareas[0]['assigned'], 'user_id'));
        $this->assertSame([], $tareas[1]['assigned']);
        $this->assertCount(1, $this->temas(App\User::find($this->ana)));
    }

    private function tareas($quien)
    {
        $this->actingAs($quien)->post('ws/web/tasks', ['course_unit_id' => $this->unidad]);
        $this->assertResponseStatus(200);

        return $this->cuerpo()['records'];
    }

    private function temas($quien)
    {
        $this->actingAs($quien)->post('ws/web/topics', ['course_unit_id' => $this->unidad]);

        return $this->cuerpo()['records'];
    }
}
