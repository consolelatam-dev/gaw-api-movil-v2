<?php

use App\Movil\Http\TopeDeSubida;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/EntregasDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/**
 * W-14: el alumno ve sus tareas, las entrega y comenta desde la web. Las reglas de entregar y comentar son las de la app y se
 * prueban en EntregasTest, CambiarEntregaTest y ComentariosTest; aquí se comprueba que la web las usa.
 */
class TareasDelAlumnoTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use EntregasDePrueba;
    use FamiliaDePrueba {
        setUp as prepararFamilia;
    }
    use UsuariosDePrueba;

    const GUARDADO = 'http://archivos/gam/tasks/ensayo__1797189815.pdf';

    private $ana;
    private $encargado;
    private $ficha;
    private $curso;
    private $unidad;
    private $tema;

    protected function setUp()
    {
        $this->prepararFamilia();
        $this->usarAlmacenDePrueba();
        list($this->encargado, $this->ana, $this->ficha) = $this->familia();
        $this->curso = $this->curso($this->ficha, 'Lectura');
        $this->unidad = $this->unidad($this->curso);
        $this->tema = $this->tema($this->unidad, 'La célula');
    }

    protected function tearDown()
    {
        $this->borrarTemporales();
        parent::tearDown();
    }

    /** Reglas 3, 4, 6, 7 y 8: con el estado, el orden y si se puede entregar. */
    public function testLaListaJuntaTodosSusCursosEnOrden()
    {
        $ciencias = $this->tema($this->unidad($this->curso($this->ficha, 'Ciencias')), 'El agua');
        $this->crear('Atrasada vieja', ['active_until' => $this->hora('-9 days'), 'accept_delays' => 1]);
        $this->crear('Atrasada', ['active_until' => $this->hora('-1 hour'), 'accept_delays' => 1]);
        $this->crear('Vence después', ['active_until' => $this->hora('+9 days')]);
        $this->crear('Vence antes', ['active_until' => $this->hora('+1 hour')], [], $ciencias);
        $this->crear('Próxima', ['active_since' => $this->hora('+1 day'), 'active_until' => $this->hora('+20 days')]);
        $this->crear('Entregada', ['active_until' => $this->hora('+8 days')], ['status' => 2]);
        $this->crear('Vencida', ['active_until' => $this->hora('-1 day')]);
        $this->crear('Calificada', ['active_until' => $this->hora('-2 days')], ['status' => 3, 'score' => 8.5]);
        $this->tareaAbierta($this->tema, ['title' => 'Sin asignar', 'active_until' => $this->hora('-3 days')]);

        $this->como($this->ana, 'GET', 'tareas');

        $this->assertResponseStatus(200);
        $tareas = $this->cuerpo()['tareas'];
        $this->assertEquals([
            ['Vence antes', 'pendiente', true], ['Vence después', 'pendiente', true],
            ['Atrasada', 'atrasada', true], ['Atrasada vieja', 'atrasada', true],
            ['Próxima', 'proxima', false], ['Entregada', 'entregada', false], ['Vencida', 'vencida', false],
            ['Calificada', 'calificada', false], ['Sin asignar', 'no_asignada', false],
        ], array_map(function ($tarea) {
            return [$tarea['titulo'], $tarea['estado'], $tarea['puede_entregar']];
        }, $tareas));
        $this->assertEquals(['Ciencias', 'Lectura', 8.5, 10], [$tareas[0]['curso'], $tareas[1]['curso'], $tareas[7]['nota'], $tareas[7]['valor']]);
        $this->assertEquals('Tercero A, ' . $this->anio(), $this->cuerpo()['grado']);
        $this->assertEquals(['Ciencias', 'Lectura'], array_column($this->cuerpo()['cursos'], 'nombre'));
        $this->assertEquals($this->curso, $tareas[1]['curso_id']);
    }

    /** Con más tareas no hace más consultas: la lista de un alumno real tiene más de cien. */
    public function testLaListaNoConsultaTareaPorTarea()
    {
        $this->crear('Una');
        $conUna = $this->consultasDeLaLista();
        foreach (range(1, 8) as $numero) {
            $this->crear("Otra $numero");
        }

        $this->assertSame($conUna, $this->consultasDeLaLista());
        $this->assertCount(9, $this->cuerpo()['tareas']);
    }

    private function consultasDeLaLista()
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->como($this->ana, 'GET', 'tareas');
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }

    /** Regla 1: ni las de otra sección, ni las de un curso desactivado, ni las de una unidad cerrada. */
    public function testLaListaTraeSoloLoSuyo()
    {
        $this->tareaAjena();
        $this->tareaAbierta($this->tema($this->unidad($this->curso($this->ficha, 'Desactivado', ['estado' => 0])), 'Tema'));
        $this->tareaAbierta($this->tema($this->unidad($this->curso, 'Cerrada', ['open' => 0]), 'Tema'));
        $suya = $this->crear('Suya');
        $this->asignar($suya, $this->hermano('Luis'), ['status' => 3, 'score' => 2]);

        $this->como($this->ana, 'GET', 'tareas');

        $this->assertEquals([[$suya, null]], array_map(function ($tarea) {
            return [$tarea['id'], $tarea['nota']];
        }, $this->cuerpo()['tareas']));
    }

    /** Regla 2 */
    public function testElInscritoSoloEnElAnioSiguienteVeSusCursos()
    {
        list(, $luis, $ficha) = $this->familia('Luis', $this->anio() + 1);
        $this->curso($ficha, 'Ciencias');

        $this->como($luis, 'GET', 'tareas');

        $this->assertEquals(['Tercero A, ' . ($this->anio() + 1), ['Ciencias']], [$this->cuerpo()['grado'], array_column($this->cuerpo()['cursos'], 'nombre')]);
    }

    /** Regla 9 */
    public function testSinInscripcionNoEsUnError()
    {
        $this->como($this->crearPersona('Nueva', 5), 'GET', 'tareas');

        $this->assertResponseStatus(200);
        $this->assertSame(['grado' => null, 'cursos' => [], 'tareas' => []], $this->cuerpo());
    }

    /** Decisión B */
    public function testLosTemasDeUnaUnidad()
    {
        $this->como($this->ana, 'GET', "unidades/{$this->unidad}/temas");

        $this->assertSame(['temas' => [['titulo' => 'La célula', 'descripcion' => 'Partes', 'creditos' => 30]]], $this->cuerpo());
    }

    /** Reglas 10, 15 y 18: entregada y sin vencer, se puede cambiar. */
    public function testUnaTareaEntregada()
    {
        $this->tope(2000000);
        $tarea = $this->crear('Ensayo', [], ['status' => 2, 'path' => self::GUARDADO, 'delivered_at' => '2026-12-20 09:06:00']);

        $this->como($this->ana, 'GET', "tareas/$tarea");

        $this->assertResponseStatus(200);
        $this->assertArraySubset([
            'id' => $tarea, 'titulo' => 'Ensayo', 'curso' => 'Lectura', 'unidad' => 'Unidad 1', 'tema' => 'La célula', 'instrucciones' => 'Leer',
            'estado' => 'entregada', 'nota' => null, 'puede_entregar' => false, 'puede_cambiar' => true,
            'entregada_el' => '20/12/2026 09:06', 'archivo' => 'ensayo.pdf', 'maximo_bytes' => 2000000,
        ], $this->cuerpo());
        $this->assertNotContains('gam/tasks', $this->response->getContent());

        $this->actingAs(User::find($this->ana))->get('ws/web/entregas/' . $this->cuerpo()['asignacion'] . '/archivo');
        $this->assertResponseStatus(302);
        $this->assertContains('ensayo__1797189815.pdf', $this->response->headers->get('Location'));
    }

    /** Regla 15: aunque acepte atrasos, vencida o calificada ya no se cambia. */
    public function testCuandoNoSePuedeCambiar()
    {
        $vencida = $this->crear('Vencida', ['active_until' => $this->hora('-1 hour'), 'accept_delays' => 1], ['status' => 2]);
        $calificada = $this->crear('Calificada', [], ['status' => 3, 'score' => 0]);

        foreach ([$vencida => 'ya_vencio', $calificada => 'ya_calificada'] as $tarea => $motivo) {
            $this->como($this->ana, 'GET', "tareas/$tarea");
            $this->assertFalse($this->cuerpo()['puede_cambiar']);
            $this->subir($tarea, 'entrega/cambio');
            $this->comprobarError(409, $motivo);
        }
        $this->assertSame([], $this->almacen->guardados);
    }

    /** Reglas 15 y 16: responde con la tarea como quedó. */
    public function testEntregaYDespuesCambia()
    {
        $tarea = $this->crear('Ensayo');

        $this->subir($tarea, 'entrega', 'primero.pdf');
        $this->assertResponseStatus(200);
        $this->assertArraySubset(['estado' => 'entregada', 'archivo' => 'primero.pdf', 'puede_cambiar' => true], $this->cuerpo());

        $this->subir($tarea, 'entrega/cambio', 'segundo.pdf');
        $this->assertResponseStatus(200);
        $this->assertSame('segundo.pdf', $this->cuerpo()['archivo']);
        $this->assertCount(1, $this->almacen->borrados);
        $this->assertContains('primero__', $this->almacen->borrados[0]);

        $this->subir($tarea, 'entrega');
        $this->comprobarError(409, 'ya_entregada');
    }

    /** Reglas 8, 12, 13 y 14 */
    public function testLoQueNoSeEntrega()
    {
        $proxima = $this->crear('Próxima', ['active_since' => $this->hora('+1 hour')]);
        $vencida = $this->crear('Vencida', ['active_until' => $this->hora('-1 hour')]);
        $this->subir($proxima, 'entrega');
        $this->comprobarError(409, 'todavia_no_abre');
        $this->subir($vencida, 'entrega');
        $this->comprobarError(409, 'fuera_de_fecha');

        $tarea = $this->crear('Ensayo');
        $this->subir($tarea, 'entrega', 'foto.pdf', '<?php echo 1;');
        $this->comprobarError(422, 'archivo_no_aceptado');
        $this->tope(10);
        $this->subir($tarea, 'entrega');
        $this->comprobarError(413, 'archivo_muy_grande');
        $this->assertSame(10, $this->cuerpo()['error']['maximo_bytes']);
        $this->assertSame([], $this->almacen->guardados);
    }

    /** Regla 7: se puede leer, pero no entregar ni comentar. */
    public function testUnaTareaSinAsignar()
    {
        $tarea = $this->tareaAbierta($this->tema);

        $this->como($this->ana, 'GET', "tareas/$tarea");
        $this->assertArraySubset(['estado' => 'no_asignada', 'puede_entregar' => false, 'puede_cambiar' => false, 'asignacion' => null], $this->cuerpo());

        $this->subir($tarea, 'entrega');
        $this->comprobarError(404, 'tarea_no_encontrada');
        $this->como($this->ana, 'GET', "tareas/$tarea/comentarios");
        $this->comprobarError(404, 'tarea_no_encontrada');
    }

    /** Regla 19 */
    public function testComentaEnSuTarea()
    {
        $tarea = $this->crear('Ensayo');

        $this->como($this->ana, 'POST', "tareas/$tarea/comentarios", ['texto' => '¿A mano?']);
        $this->assertResponseStatus(201);
        $this->como($this->ana, 'POST', "tareas/$tarea/comentarios", ['texto' => 'Con 😀']);
        $this->comprobarError(422, 'texto_con_emoji');
        $this->como($this->ana, 'GET', "tareas/$tarea/comentarios");
        $this->assertSame([['¿A mano?', false]], array_map(function ($comentario) {
            return [$comentario['texto'], $comentario['es_docente']];
        }, $this->cuerpo()['comentarios']));
    }

    /** Regla 1 (S-18): lo ajeno responde como si no existiera. */
    public function testLoAjenoNoExiste()
    {
        list($unidad, $tarea) = $this->tareaAjena();

        foreach ($this->rutas($unidad, $tarea) as list($metodo, $ruta, $codigo)) {
            $this->como($this->ana, $metodo, $ruta, ['texto' => 'Hola']);
            $this->comprobarError(404, $codigo);
        }
        $this->assertSame(0, DB::table('task_comments')->where('task_id', $tarea)->count());
    }

    /** Regla 1 y decisión C */
    public function testSoloEntraElAlumno()
    {
        $tarea = $this->crear('Ensayo');
        $rutas = $this->rutas($this->unidad, $tarea);
        $rutas[] = ['GET', 'tareas', null];

        foreach ([$this->encargado, $this->crearPersona('Docente', 3), $this->crearPersona('Secretaria', 2)] as $quien) {
            foreach ($rutas as list($metodo, $ruta)) {
                $this->como($quien, $metodo, $ruta, ['texto' => 'Hola']);
                $this->comprobarError(403, 'sin_permiso');
            }
        }
    }

    /** Regla 21 */
    public function testLasRutasViejasYaNoExisten()
    {
        foreach (['topics', 'tasks', 'deliverTask', 'taskComments', 'addTaskComment', 'setScoreTask'] as $ruta) {
            $this->actingAs(User::find($this->ana))->json('POST', "ws/web/$ruta", ['task_id' => 1, 'course_unit_id' => 1]);
            $this->assertResponseStatus(404);
        }
        $this->actingAs(User::find($this->ana))->json('GET', 'ws/web/studentCoursePerCycle');
        $this->assertResponseStatus(404);
    }

    private function rutas($unidad, $tarea)
    {
        return [
            ['GET', "unidades/$unidad/temas", 'unidad_no_encontrada'],
            ['GET', "tareas/$tarea", 'tarea_no_encontrada'],
            ['POST', "tareas/$tarea/entrega", 'tarea_no_encontrada'],
            ['POST', "tareas/$tarea/entrega/cambio", 'tarea_no_encontrada'],
            ['GET', "tareas/$tarea/comentarios", 'tarea_no_encontrada'],
            ['POST', "tareas/$tarea/comentarios", 'tarea_no_encontrada'],
        ];
    }

    /** Una tarea abierta y asignada a Ana. */
    private function crear($titulo, array $cambios = [], array $asignacion = [], $tema = null)
    {
        $tarea = $this->tareaAbierta($tema ?: $this->tema, $cambios + ['title' => $titulo]);
        $this->asignar($tarea, $this->ana, $asignacion);

        return $tarea;
    }

    /** @return array [id de la unidad, id de la tarea] de una sección en la que Ana no está, aunque se la hayan asignado */
    private function tareaAjena()
    {
        list(, , $ficha) = $this->familia('Otra', null, 3);
        $unidad = $this->unidad($this->curso($ficha, 'Ajeno'));
        $tarea = $this->tareaAbierta($this->tema($unidad, 'Ajeno'));
        $this->asignar($tarea, $this->ana);

        return [$unidad, $tarea];
    }

    private function como($usuarioId, $metodo, $ruta, array $datos = [])
    {
        $this->actingAs(User::find($usuarioId))->json($metodo, "ws/web/tareas-alumno/$ruta", $datos);
    }

    private function subir($tarea, $ruta, $nombre = 'tarea.pdf', $contenido = null)
    {
        $archivo = $this->archivo($nombre, $contenido ?: $this->pdf());
        $this->actingAs(User::find($this->ana))->call('POST', "ws/web/tareas-alumno/tareas/$tarea/$ruta", [], [], ['archivo' => $archivo]);
    }

    private function tope($bytes)
    {
        $this->app->instance(TopeDeSubida::class, new class($bytes) extends TopeDeSubida {
            private $bytes;

            public function __construct($bytes)
            {
                $this->bytes = $bytes;
            }

            public function bytes()
            {
                return $this->bytes;
            }
        });
    }
}
