<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/EntregasDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/**
 * W-13: el docente ve las entregas de una tarea, las califica y comenta desde la web. Las reglas son las de la app y se
 * prueban en CalificarTest, ComentariosTest y AbrirArchivoTest; aquí se comprueba que la web las usa.
 */
class EntregasEnLaWebTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use EntregasDePrueba;
    use FamiliaDePrueba {
        setUp as prepararFamilia;
    }
    use UsuariosDePrueba;

    const GUARDADO = 'http://archivos/gam/tasks/ensayo__1797189815.pdf';

    private $docente;
    private $ana;
    private $ficha;
    private $unidad;
    private $tarea;

    protected function setUp()
    {
        $this->prepararFamilia();
        $this->usarAlmacenDePrueba();
        $this->docente = $this->usuario(3);
        list(, $this->ana, $this->ficha) = $this->familia();
        $this->unidad = $this->unidad($this->curso($this->ficha, 'Lectura', ['user_id' => $this->docente->id]));
        $this->tarea = $this->tarea($this->tema($this->unidad, 'La célula'), 'Ensayo');
        $this->asignar($this->tarea, $this->ana, ['status' => 2, 'path' => self::GUARDADO, 'delivered_at' => '2026-12-20 09:06:00']);
    }

    /** Reglas 2, 3, 5 y 9 */
    public function testLaTareaConLoQueEntregoCadaUno()
    {
        $luis = $this->hermano('Luis');
        $this->asignar($this->tarea, $luis);
        $this->hermano('Sin Asignar');
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);
        $this->asignar($this->tarea, $retirado, ['status' => 2]);

        $this->enviar('GET', '');

        $this->assertResponseStatus(200);
        $this->assertEquals([
            'tarea' => [
                'id' => $this->tarea, 'unidad' => $this->unidad, 'titulo' => 'Ensayo', 'instrucciones' => 'Leer', 'valor' => 10,
                'abre' => '01/12/2026 08:00', 'vence' => '18/12/2026 23:59',
            ],
            'entregas' => [
                [
                    'alumno' => ['id' => $this->ana, 'nombres' => 'Ana', 'apellidos' => 'Pérez'],
                    'entrega' => ['estado' => 'entregada', 'nota' => null, 'entregada_el' => '20/12/2026 09:06', 'archivo' => 'ensayo.pdf'],
                ],
                [
                    'alumno' => ['id' => $luis, 'nombres' => 'Luis', 'apellidos' => 'Pérez'],
                    'entrega' => ['estado' => 'sin_entregar', 'nota' => null, 'entregada_el' => null, 'archivo' => null],
                ],
            ],
        ], $this->cuerpo());
    }

    /** Reglas 11, 12 y 14: la tarea ya venció, y se corrige. */
    public function testCalificaCorrigeYRepite()
    {
        $this->calificar(8.5, null);
        $this->assertResponseStatus(200);
        $this->assertEquals(
            ['estado' => 'calificada', 'nota' => 8.5, 'entregada_el' => '20/12/2026 09:06', 'archivo' => 'ensayo.pdf'],
            $this->cuerpo()
        );
        foreach ([1, 2] as $vez) {
            $this->calificar(0, 8.5);
            $this->assertResponseStatus(200);
        }
        $this->assertEquals(0, $this->nota());
    }

    /** Regla 10 */
    public function testLaNotaVaDeCeroAlValor()
    {
        foreach ([-1, 10.01, 8.333, '8'] as $mala) {
            $this->calificar($mala, null);
            $this->comprobarError(422, 'nota_invalida');
        }
        $this->assertNull($this->nota());
    }

    /** Regla 13 */
    public function testNoPisaLaNotaQueCambioEnOtroLado()
    {
        $this->calificar(6, null);
        $this->calificar(9, null);

        $this->comprobarError(409, 'nota_cambiada');
        $this->assertEquals(6, $this->cuerpo()['error']['nota_actual']);
        $this->assertEquals(6, $this->nota());
    }

    /** Regla 9 */
    public function testQuienNoEntregoNoSeCalifica()
    {
        $luis = $this->hermano('Luis');
        $this->asignar($this->tarea, $luis);

        $this->enviar('PUT', "/entregas/$luis/nota", ['nota' => 5, 'nota_anterior' => null]);

        $this->comprobarError(409, 'alumno_sin_entrega');
    }

    public function testElArchivoSeAbreConUnEnlaceQueVence()
    {
        $this->enviar('GET', "/entregas/{$this->ana}/archivo");

        $this->assertResponseStatus(302);
        $this->assertStringStartsWith(self::GUARDADO . '?vence=', $this->response->headers->get('Location'));
    }

    /** Reglas 17 a 21 */
    public function testComentaYVeLosComentarios()
    {
        DB::table('task_comments')->insert([
            ['task_id' => $this->tarea, 'user_id' => $this->ana, 'content' => '¿A mano?', 'status' => 0, 'created_at' => '2026-12-10 14:10:00'],
            ['task_id' => $this->tarea, 'user_id' => $this->ana, 'content' => 'Oculto', 'status' => 1, 'created_at' => '2026-12-10 14:11:00'],
        ]);

        $this->enviar('POST', '/comentarios', ['texto' => ' Sí, a mano. ', 'user_id' => $this->ana]);
        $this->assertResponseStatus(201);
        $this->assertSame('Sí, a mano.', $this->cuerpo()['texto']);
        foreach (['  ' => 'comentario_vacio', str_repeat('a', 256) => 'texto_largo', 'Bien 😀' => 'texto_con_emoji'] as $texto => $motivo) {
            $this->enviar('POST', '/comentarios', ['texto' => $texto]);
            $this->comprobarError(422, $motivo);
        }

        $this->enviar('GET', '/comentarios');
        $this->assertFalse($this->cuerpo()['hay_mas']);
        $this->assertSame([['¿A mano?', 'Ana Pérez', false], ['Sí, a mano.', 'Persona Pérez', true]], array_map(function ($uno) {
            return [$uno['texto'], $uno['autor'], $uno['es_docente']];
        }, $this->cuerpo()['comentarios']));
        $this->assertSame('10/12/2026 14:10', $this->cuerpo()['comentarios'][0]['fecha']);
    }

    /** Regla 19 */
    public function testLosComentariosLleganDeATreinta()
    {
        foreach (range(1, 31) as $numero) {
            DB::table('task_comments')->insert([
                'task_id' => $this->tarea, 'user_id' => $this->ana, 'content' => "C$numero", 'status' => 0, 'created_at' => '2026-12-10 14:10:00',
            ]);
        }
        $this->enviar('GET', '/comentarios');
        $pagina = $this->cuerpo();
        $this->assertTrue($pagina['hay_mas']);
        $this->assertCount(30, $pagina['comentarios']);

        $this->enviar('GET', '/comentarios?antes_de=' . $pagina['comentarios'][0]['id']);
        $this->assertSame(['C1'], array_column($this->cuerpo()['comentarios'], 'texto'));
        $this->assertFalse($this->cuerpo()['hay_mas']);
    }

    /** Regla 1 (S-13) */
    public function testOtroDocenteNoVeNiTocaNada()
    {
        $otro = $this->usuario(3);
        foreach ($this->rutas() as list($metodo, $ruta, $datos)) {
            $this->enviar($metodo, $ruta, $datos, $otro);
            $this->comprobarError(404, 'tarea_no_encontrada');
        }
        $this->assertNull($this->nota());
        $this->assertSame(0, DB::table('task_comments')->where('task_id', $this->tarea)->count());
    }

    public function testSoloEntraElDocente()
    {
        foreach ($this->rutas() as list($metodo, $ruta, $datos)) {
            $this->json($metodo, "ws/web/tareas-docente/tareas/{$this->tarea}$ruta", $datos);
            $this->assertResponseStatus(401);
        }
        foreach ([1, 2, 5, 6, 7] as $rol) {
            foreach ($this->rutas() as list($metodo, $ruta, $datos)) {
                $this->enviar($metodo, $ruta, $datos, $this->usuario($rol));
                $this->assertResponseStatus(403);
            }
        }
        $this->assertNull($this->nota());
    }

    /** Reglas 23 y 24 */
    public function testLasRutasViejasYaNoSonDelDocente()
    {
        $this->actingAs($this->docente)->json('POST', 'ws/web/setScoreTask');
        $this->assertResponseStatus(404);
        foreach (['tasks', 'taskComments', 'addTaskComment'] as $ruta) {
            $this->actingAs($this->docente)->json('POST', "ws/web/$ruta", ['task_id' => $this->tarea, 'content' => 'Hola']);
            $this->assertResponseStatus(403);
        }
    }

    /** Hasta la W-14, la pantalla del alumno sigue con sus rutas. */
    public function testElAlumnoSigueComentandoComoSiempre()
    {
        $ana = App\User::find($this->ana);
        $this->actingAs($ana)->json('POST', 'ws/web/addTaskComment', ['task_id' => $this->tarea, 'content' => '¿A mano?']);
        $this->assertResponseStatus(200);
        $this->actingAs($ana)->json('POST', 'ws/web/taskComments', ['task_id' => $this->tarea]);
        $this->assertSame(['¿A mano?'], array_column($this->cuerpo()['records'], 'content'));
    }

    private function rutas()
    {
        return [
            ['GET', '', []], ['PUT', "/entregas/{$this->ana}/nota", ['nota' => 5, 'nota_anterior' => null]],
            ['GET', "/entregas/{$this->ana}/archivo", []], ['GET', '/comentarios', []], ['POST', '/comentarios', ['texto' => 'Hola']],
        ];
    }

    private function enviar($metodo, $ruta, array $datos = [], $quien = null)
    {
        $this->actingAs($quien ?: $this->docente)->json($metodo, "ws/web/tareas-docente/tareas/{$this->tarea}$ruta", $datos);
    }

    private function calificar($nota, $anterior)
    {
        $this->enviar('PUT', "/entregas/{$this->ana}/nota", ['nota' => $nota, 'nota_anterior' => $anterior]);
    }

    private function nota()
    {
        return DB::table('assigned_tasks')->where('task_id', $this->tarea)->where('user_id', $this->ana)->value('score');
    }
}
