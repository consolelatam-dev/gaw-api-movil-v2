<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Las rutas de siempre de la pantalla Tareas. Las usan el detalle y calificar hasta la W-13, y el alumno hasta la W-14. */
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

    public function testElDetalleRecibeLoQueMuestra()
    {
        $tarea = $this->tareas($this->docente)[0];

        $this->assertEquals(
            [$this->tarea, $this->tema, 'Ensayo', 'Leer ', 10, '2026-12-01 08:00:00', '2026-12-18 23:59:59', false],
            [$tarea['id'], $tarea['topic_id'], $tarea['title'], $tarea['description'], $tarea['value'],
                $tarea['active_since'], $tarea['active_until'], $tarea['accept_delays']]
        );
        $entrega = $tarea['assigned'][0];
        $this->assertEquals(
            [$this->tarea, $this->ana, 3, 8, 'pdf', '2026-12-10 09:06:00', 'Ana', 'Pérez'],
            [$entrega['task_id'], $entrega['user_id'], $entrega['status'], $entrega['score'], $entrega['mime'],
                $entrega['delivered_at'], $entrega['user']['first_name'], $entrega['user']['last_name']]
        );
        $this->assertArrayHasKey('id', $entrega);
    }

    public function testLaUnidadAjenaRespondeIgualQueLaQueNoExiste()
    {
        $this->actingAs($this->usuario(3))->post('ws/web/tasks', ['course_unit_id' => $this->unidad]);
        $this->assertResponseStatus(404);
        $ajena = $this->cuerpo();

        $this->post('ws/web/tasks', ['course_unit_id' => 999999999]);

        $this->assertResponseStatus(404);
        $this->assertSame($ajena, $this->cuerpo());
        $this->assertSame([], $ajena['records']);
    }

    public function testDelAlumnoLlegaSoloElNombreYSuEntrega()
    {
        DB::table('users')->where('id', $this->ana)->update(['cui' => '1234567890101', 'direccion' => 'Zona 1']);

        $entrega = $this->tareas($this->docente)[0]['assigned'][0];

        $this->assertSame(['id', 'task_id', 'user_id', 'status', 'score', 'mime', 'delivered_at', 'user'], array_keys($entrega));
        $this->assertSame(['id', 'first_name', 'last_name'], array_keys($entrega['user']));
    }

    public function testElRetiradoNoSaleEnLasEntregas()
    {
        DB::table('ficha_inscripciones')->where('id', $this->ficha)->update(['estado' => 2]);

        $this->assertCount(0, $this->tareas($this->docente)[0]['assigned']);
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
