<?php

use App\Movil\Datos\EntregasEnMySql;
use App\Movil\Nucleo\Entregas\Entregas;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';
require_once __DIR__ . '/EntregasDePrueba.php';

/** Reglas 59 a 66 de la etapa 7: el alumno cambia su entrega mientras no esté calificada ni vencida. */
class CambiarEntregaTest extends TestCase
{
    use DatabaseTransactions;
    use CursosDePrueba;
    use EntregasDePrueba;
    use FamiliaDePrueba {
        setUp as prepararFamilia;
    }

    const VIEJO = 'http://archivos/gam/tasks/viejo__1700000000.pdf';

    protected function setUp()
    {
        $this->prepararFamilia();
        $this->usarAlmacenDePrueba();
    }

    protected function tearDown()
    {
        $this->borrarTemporales();
        parent::tearDown();
    }

    public function testCambiaElArchivoYDespuesBorraElAnterior()
    {
        list(, $ana, $ficha) = $this->familia();
        $unidad = $this->unidad($this->curso($ficha, 'Lectura'));
        $tarea = $this->tareaAbierta($this->tema($unidad, 'Tema'));
        $this->asignar($tarea, $ana, $this->entregada());

        $this->cambiar($ana, $tarea, $this->archivo('final.pdf', $this->pdf()));

        $this->assertResponseStatus(200);
        $cuerpo = $this->cuerpo();
        $this->assertEquals(['entregada', null, 'final.pdf'], [$cuerpo['estado'], $cuerpo['nota'], $cuerpo['archivo']]);
        $guardada = DB::table('assigned_tasks')->where('task_id', $tarea)->first();
        $this->assertEquals([2, 'http://archivos/gam/' . $this->almacen->guardados[0], 'application/pdf'], [$guardada->status, $guardada->path, $guardada->mime]);
        // La fecha pasa a ser la del cambio (regla 62)
        $this->assertGreaterThan('2020-01-01 10:00:00', $guardada->delivered_at);
        $this->assertEquals([self::VIEJO], $this->almacen->borrados);

        $this->pedir($ana, "unidades/$unidad/temas");
        $this->assertEquals($cuerpo, $this->cuerpo()['temas'][0]['tareas'][0]['entrega']);
    }

    public function testSoloUnaEntregaSinCalificar()
    {
        list(, $ana, $ficha) = $this->familia();
        $tema = $this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema');
        $casos = [[[], 'sin_entrega'], [['status' => 3, 'score' => 8] + $this->entregada(), 'ya_calificada']];

        foreach ($casos as list($asignacion, $codigo)) {
            $tarea = $this->tareaAbierta($tema);
            $this->asignar($tarea, $ana, $asignacion);
            $this->cambiar($ana, $tarea, $this->archivo('a.pdf', $this->pdf()));
            $this->comprobarError(409, $codigo);
        }
        $this->assertSame([], $this->almacen->guardados);
    }

    public function testDespuesDelVencimientoNoAunqueAcepteAtrasos()
    {
        list(, $ana, $ficha) = $this->familia();
        $tema = $this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema');
        $casos = [
            [['active_until' => $this->hora('-1 minute'), 'accept_delays' => 1], 409],
            [['active_until' => null], 200],
        ];

        foreach ($casos as list($cambios, $estado)) {
            $tarea = $this->tareaAbierta($tema, $cambios);
            $this->asignar($tarea, $ana, $this->entregada());
            $this->cambiar($ana, $tarea, $this->archivo('a.pdf', $this->pdf()));
            $estado === 409 ? $this->comprobarError(409, 'ya_vencio') : $this->assertResponseStatus(200);
        }
        $this->assertCount(1, $this->almacen->guardados);
    }

    public function testLoAjenoNoExisteYSoloElAlumnoCambia()
    {
        list($encargado, $ana, $ficha) = $this->familia();
        $luis = $this->hermano('Luis');
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $luis, $this->entregada());

        $this->cambiar($ana, $tarea, $this->archivo('a.pdf', $this->pdf()));
        $this->comprobarError(404, 'tarea_no_encontrada');
        $this->cambiar($encargado, $tarea, $this->archivo('a.pdf', $this->pdf()));
        $this->comprobarError(403, 'sin_permiso');
        $this->assertEquals(self::VIEJO, DB::table('assigned_tasks')->where('task_id', $tarea)->value('path'));
    }

    public function testElArchivoSeRevisaIgualQueAlEntregar()
    {
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana, $this->entregada());

        $this->cambiar($ana, $tarea, $this->archivo('virus.pdf', "\x00\x01\x02\x03MZ\x90\x00\xff\xfe"));

        $this->comprobarError(422, 'archivo_no_aceptado');
        $this->assertSame([[], []], [$this->almacen->guardados, $this->almacen->borrados]);
    }

    public function testSiLaBaseFallaQuedaElAnterior()
    {
        $this->app->instance(Entregas::class, new class extends EntregasEnMySql {
            public function reemplazarEntrega($asignacionId, $anterior, $nueva, $tipo, DateTimeInterface $ahora)
            {
                throw new RuntimeException('Se cayó MySQL');
            }
        });
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana, $this->entregada());

        $this->cambiar($ana, $tarea, $this->archivo('a.pdf', $this->pdf()));

        $this->comprobarError(500, 'error_interno');
        $this->assertEquals(['http://archivos/gam/' . $this->almacen->guardados[0]], $this->almacen->borrados);
        $this->assertEquals(self::VIEJO, DB::table('assigned_tasks')->where('task_id', $tarea)->value('path'));
    }

    public function testSiLaCalificanMientrasSubeNoSePisaLaNota()
    {
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana, $this->entregada());
        $this->almacen->mientrasSube = function () use ($tarea) {
            DB::table('assigned_tasks')->where('task_id', $tarea)->update(['status' => 3, 'score' => 9]);
        };

        $this->cambiar($ana, $tarea, $this->archivo('a.pdf', $this->pdf()));

        $this->comprobarError(409, 'ya_calificada');
        $this->assertEquals(['http://archivos/gam/' . $this->almacen->guardados[0]], $this->almacen->borrados);
        $guardada = DB::table('assigned_tasks')->where('task_id', $tarea)->first();
        $this->assertEquals([3, self::VIEJO], [$guardada->status, $guardada->path]);
    }

    public function testSiOtroCambioLlegaPrimeroCuentaSoloEse()
    {
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana, $this->entregada());
        $this->almacen->mientrasSube = function () use ($tarea) {
            DB::table('assigned_tasks')->where('task_id', $tarea)->update(['path' => 'http://archivos/gam/primero.pdf']);
        };

        $this->cambiar($ana, $tarea, $this->archivo('segundo.pdf', $this->pdf()));

        $this->comprobarError(409, 'entrega_cambiada');
        $this->assertEquals(['http://archivos/gam/' . $this->almacen->guardados[0]], $this->almacen->borrados);
        $this->assertEquals('http://archivos/gam/primero.pdf', DB::table('assigned_tasks')->where('task_id', $tarea)->value('path'));
    }

    public function testSiElAnteriorNoSePuedeBorrarElCambioVale()
    {
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana, $this->entregada());
        $this->almacen->noSePuedeBorrar = self::VIEJO;
        Log::shouldReceive('warning')->once();

        $this->cambiar($ana, $tarea, $this->archivo('a.pdf', $this->pdf()));

        $this->assertResponseStatus(200);
        $this->assertEquals('http://archivos/gam/' . $this->almacen->guardados[0], DB::table('assigned_tasks')->where('task_id', $tarea)->value('path'));
    }

    private function cambiar($usuarioId, $tareaId, UploadedFile $archivo)
    {
        $this->entregar($usuarioId, $tareaId, $archivo, [], 'entrega/cambio');
    }

    private function entregada()
    {
        return ['status' => 2, 'path' => self::VIEJO, 'mime' => 'application/pdf', 'delivered_at' => '2020-01-01 10:00:00'];
    }
}
