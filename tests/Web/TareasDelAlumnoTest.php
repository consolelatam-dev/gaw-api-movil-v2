<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/EntregasDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Qué recibe hoy el alumno en la pantalla Tareas. Las que dicen "Defecto" cambian en la W-14. */
class TareasDelAlumnoTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use EntregasDePrueba;
    use FamiliaDePrueba {
        setUp as prepararFamilia;
    }
    use UsuariosDePrueba;

    private $ana;
    private $encargado;
    private $ficha;
    private $unidad;
    private $tema;
    private $tarea;

    protected function setUp()
    {
        $this->prepararFamilia();
        list($this->encargado, $this->ana, $this->ficha) = $this->familia();
        $this->unidad = $this->unidad($this->curso($this->ficha, 'Lectura'));
        $this->tema = $this->tema($this->unidad, 'La célula');
        $this->tarea = $this->tareaAbierta($this->tema);
        $this->asignar($this->tarea, $this->ana);
    }

    public function testVeSusCursosConSusUnidades()
    {
        $this->como($this->ana, 'GET', 'studentCoursePerCycle');

        $this->assertResponseStatus(200);
        $curso = $this->cuerpo()['records'][0]['cursos'][0];
        $this->assertSame('Lectura', $curso['nombre']);
        $this->assertEquals([$this->unidad], array_column($curso['unidades'], 'id'));
    }

    /** Defecto: no hay forma de entrar a sus cursos de 2027. */
    public function testDefectoElInscritoSoloEnElAnioSiguienteNoVeCursos()
    {
        list(, $luis, $ficha) = $this->familia('Luis', $this->anio() + 1);
        $this->curso($ficha, 'Ciencias');

        $this->como($luis, 'GET', 'studentCoursePerCycle');

        $this->assertSame([], $this->cuerpo()['records'][0]['cursos']);
    }

    /** Defecto: la unidad es de otra sección. */
    public function testDefectoLeeTareasDeUnaUnidadAjena()
    {
        list($unidad, $tarea) = $this->tareaAjena();

        $this->como($this->ana, 'POST', 'tasks', ['course_unit_id' => $unidad]);

        $this->assertEquals([$tarea], array_column($this->cuerpo()['records'], 'id'));
    }

    /** Defecto (S-18): también el encargado. */
    public function testDefectoLeeYComentaEnUnaTareaAjena()
    {
        list(, $tarea) = $this->tareaAjena();

        foreach ([$this->ana, $this->encargado] as $quien) {
            $this->como($quien, 'POST', 'addTaskComment', ['task_id' => $tarea, 'content' => 'Hola']);
            $this->assertResponseStatus(200);
            $this->como($quien, 'POST', 'taskComments', ['task_id' => $tarea]);
            $this->assertContains('Hola', array_column($this->cuerpo()['records'], 'content'));
        }
    }

    public function testComentaEnSuTarea()
    {
        $this->como($this->ana, 'POST', 'addTaskComment', ['task_id' => $this->tarea, 'content' => '¿A mano?']);
        $this->como($this->ana, 'POST', 'taskComments', ['task_id' => $this->tarea]);

        $this->assertSame(['¿A mano?'], array_column($this->cuerpo()['records'], 'content'));
    }

    /** Se rechazan antes de subir el archivo. */
    public function testNoEntregaDosVecesNiFueraDeFechaNiSinAsignar()
    {
        $entregada = $this->tareaAbierta($this->tema);
        $this->asignar($entregada, $this->ana, ['status' => 2]);
        $vencida = $this->tarea($this->tema, 'Vencida', ['active_until' => $this->hora('-1 hour')]);
        $this->asignar($vencida, $this->ana);
        $sinAsignar = $this->tareaAbierta($this->tema);

        foreach ([$entregada => 'ya ha sido entregada', $vencida => 'fecha de entrega', $sinAsignar => 'no ha sido asignada'] as $tarea => $motivo) {
            $this->actingAs(User::find($this->ana))->call(
                'POST', 'ws/web/deliverTask', ['grado_id' => 1, 'curso_id' => 1, 'task_id' => $tarea], [],
                ['file_upload' => $this->archivo('tarea.pdf', $this->pdf())]
            );
            $this->assertResponseStatus(404);
            $this->assertContains($motivo, $this->cuerpo()['message']);
        }
        $this->borrarTemporales();
    }

    /** @return array [id de la unidad, id de la tarea] de una sección en la que Ana no está */
    private function tareaAjena()
    {
        list(, , $ficha) = $this->familia('Otra', null, 3);
        $unidad = $this->unidad($this->curso($ficha, 'Ajeno'));

        return [$unidad, $this->tareaAbierta($this->tema($unidad, 'Ajeno'))];
    }

    private function como($usuarioId, $metodo, $ruta, array $datos = [])
    {
        $this->actingAs(User::find($usuarioId))->json($metodo, "ws/web/$ruta", $datos);
    }
}
