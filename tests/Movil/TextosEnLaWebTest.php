<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** B-21b, regla 4: la web de gaw acepta los mismos topes que v2, al crear y al editar. */
class TextosEnLaWebTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testCreaYEditaTemasConTextosLargos()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $this->actingAs(User::find($mario));
        $titulo = str_repeat('á', 128);
        $descripcion = str_repeat('ñ', 2000);

        $this->post('ws/web/addTopic', ['course_unit_id' => $unidad, 'title' => $titulo, 'description' => $descripcion, 'credits' => 10]);
        $this->assertResponseStatus(200);
        $tema = DB::table('topics')->where('course_unit_id', $unidad)->where('title', $titulo)->first();
        $datosDelTema = ['course_unit_id' => $unidad, 'credits' => 10];
        $this->assertSame($descripcion, $tema->description);

        $this->post('ws/web/addTopic', ['course_unit_id' => $unidad, 'title' => $titulo . 'a', 'credits' => 10]);
        $this->assertResponseStatus(404);
        $this->post('ws/web/updateTopic', ['topic' => ['id' => $tema->id, 'title' => 'Corto', 'description' => $descripcion . 'a'] + $datosDelTema]);
        $this->assertResponseStatus(404);
        $this->assertSame($titulo, DB::table('topics')->where('id', $tema->id)->value('title'));
        // El rechazo de arriba era por el largo: con un carácter menos, sí guarda
        $this->post('ws/web/updateTopic', ['topic' => ['id' => $tema->id, 'title' => 'Corto', 'description' => $descripcion] + $datosDelTema]);
        $this->assertResponseStatus(200);
        $this->assertSame('Corto', DB::table('topics')->where('id', $tema->id)->value('title'));
    }

    public function testCreaYEditaTareasConTextosLargos()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $this->actingAs(User::find($mario));
        $tema = $this->tema($unidad, 'Tema');
        $titulo = str_repeat('á', 128);
        $tarea = ['topic_id' => $tema, 'value' => 5, 'active_until' => date('Y-m-d H:i:s', strtotime('+7 days')), 'accept_delays' => 1];

        $this->post('ws/web/addTask', $tarea + ['title' => $titulo, 'description' => str_repeat('ñ', 2000)]);
        $this->assertResponseStatus(200);
        $guardada = DB::table('tasks')->where('topic_id', $tema)->first();
        $this->assertSame([$titulo, 2000], [$guardada->title, mb_strlen($guardada->description, 'UTF-8')]);

        $this->post('ws/web/addTask', $tarea + ['title' => $titulo . 'a']);
        $this->assertResponseStatus(404);
        $this->post('ws/web/updateTask', ['task' => ['id' => $guardada->id, 'title' => $titulo . 'a'] + $tarea]);
        $this->assertResponseStatus(404);
        $this->assertSame($titulo, DB::table('tasks')->where('id', $guardada->id)->value('title'));
        $this->post('ws/web/updateTask', ['task' => ['id' => $guardada->id, 'title' => 'Corto', 'active_since' => $guardada->active_since] + $tarea]);
        $this->assertResponseStatus(200);
        $this->assertSame('Corto', DB::table('tasks')->where('id', $guardada->id)->value('title'));
    }

    /** @return array [id del docente, id de una unidad suya] */
    private function docenteConUnidad()
    {
        $docente = $this->crearPersona('Mario', 3);
        list(, , $ficha) = $this->familia('Ana');

        return [$docente, $this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $docente]))];
    }
}
