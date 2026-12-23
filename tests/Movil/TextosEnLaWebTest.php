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
        $titulo = str_repeat('á', 128);
        $descripcion = str_repeat('ñ', 2000);
        $datos = ['titulo' => $titulo, 'descripcion' => $descripcion, 'puntos' => 10];

        $this->enviar($mario, 'POST', "unidades/$unidad/temas", $datos);
        $this->assertResponseStatus(201);
        $tema = $this->cuerpo()['id'];
        $this->assertSame($descripcion, DB::table('topics')->where('id', $tema)->value('description'));

        $this->enviar($mario, 'POST', "unidades/$unidad/temas", ['titulo' => $titulo . 'a'] + $datos);
        $this->comprobarError(422, 'texto_largo');
        $this->enviar($mario, 'PUT', "temas/$tema", ['titulo' => 'Corto', 'descripcion' => $descripcion . 'a'] + $datos);
        $this->comprobarError(422, 'texto_largo');
        $this->assertSame($titulo, DB::table('topics')->where('id', $tema)->value('title'));
        // El rechazo de arriba era por el largo: con un carácter menos, sí guarda
        $this->enviar($mario, 'PUT', "temas/$tema", ['titulo' => 'Corto'] + $datos);
        $this->assertResponseStatus(204);
        $this->assertSame('Corto', DB::table('topics')->where('id', $tema)->value('title'));
    }

    public function testCreaYEditaTareasConTextosLargos()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $tema = $this->tema($unidad, 'Tema');
        $titulo = str_repeat('á', 128);
        $datos = [
            'tema_id' => $tema, 'titulo' => $titulo, 'instrucciones' => str_repeat('ñ', 2000), 'valor' => 5, 'abre' => null,
            'vence' => date('Y-m-d\\TH:i:s', strtotime('+7 days')), 'acepta_atrasos' => true,
        ];

        $this->enviar($mario, 'POST', "temas/$tema/tareas", $datos);
        $this->assertResponseStatus(201);
        $tarea = $this->cuerpo()['id'];
        $guardada = DB::table('tasks')->where('id', $tarea)->first();
        $this->assertSame([$titulo, 2000], [$guardada->title, mb_strlen($guardada->description, 'UTF-8')]);

        $this->enviar($mario, 'POST', "temas/$tema/tareas", ['titulo' => $titulo . 'a'] + $datos);
        $this->comprobarError(422, 'texto_largo');
        $this->enviar($mario, 'PUT', "tareas/$tarea", ['titulo' => $titulo . 'a'] + $datos);
        $this->comprobarError(422, 'texto_largo');
        $this->assertSame($titulo, DB::table('tasks')->where('id', $tarea)->value('title'));
        $this->enviar($mario, 'PUT', "tareas/$tarea", ['titulo' => 'Corto'] + $datos);
        $this->assertResponseStatus(204);
        $this->assertSame('Corto', DB::table('tasks')->where('id', $tarea)->value('title'));
    }

    private function enviar($docenteId, $metodo, $ruta, array $datos)
    {
        $this->actingAs(User::find($docenteId))->json($metodo, "ws/web/tareas-docente/$ruta", $datos);
    }

    /** @return array [id del docente, id de una unidad suya] */
    private function docenteConUnidad()
    {
        $docente = $this->crearPersona('Mario', 3);
        list(, , $ficha) = $this->familia('Ana');

        return [$docente, $this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $docente]))];
    }
}