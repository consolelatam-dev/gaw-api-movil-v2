<?php

use App\Movil\Datos\CalificacionesEnMySql;
use App\Movil\Nucleo\Docencia\Calificaciones;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 69 a 79 de la etapa 7: el docente califica una entrega o corrige su nota. */
class CalificarTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const DIRECCION = 'https://archivos.invalid/tasks/ensayo__1797189815.pdf';

    public function testCalificaUnaEntregaAunqueHayaVencido()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada();

        $this->calificar($mario, $tarea, $ana, ['nota' => 8.5]);

        $this->assertResponseStatus(200);
        $this->assertEquals([
            'estado' => 'calificada', 'nota' => 8.5, 'entregada_el' => $this->fecha('2026-12-10 09:06:00'),
            'archivo' => 'ensayo.pdf', 'direccion' => self::DIRECCION,
        ], $this->cuerpo());
        $fila = $this->fila($tarea, $ana);
        $this->assertEquals([3, 8.5], [$fila->status, $fila->score]);
        // Calificar no toca el archivo ni la fecha de entrega (regla 79)
        $this->assertEquals([self::DIRECCION, '2026-12-10 09:06:00'], [$fila->path, $fila->delivered_at]);
    }

    public function testCorrigeLaNotaConLaQueVeia()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada(['status' => 3, 'score' => 8.33]);

        // 8.33 guardado en la base debe ser igual a 8.33 en el pedido
        $this->calificar($mario, $tarea, $ana, ['nota' => 10, 'nota_anterior' => 8.33]);

        $this->assertResponseStatus(200);
        $this->assertEquals(10, $this->cuerpo()['nota']);
        $this->assertEquals(10, $this->fila($tarea, $ana)->score);
    }

    public function testLaMismaNotaOtraVezNoCambiaNada()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada(['status' => 3, 'score' => 7, 'updated_at' => '2026-12-11 10:00:00']);

        // Como si el primer intento hubiera llegado y se cortara la respuesta: el teléfono todavía cree que no tenía nota
        $this->calificar($mario, $tarea, $ana, ['nota' => 7, 'nota_anterior' => null]);

        $this->assertResponseStatus(200);
        $this->assertEquals(7, $this->cuerpo()['nota']);
        $this->assertEquals('2026-12-11 10:00:00', $this->fila($tarea, $ana)->updated_at);
    }

    public function testNoPisaUnaNotaQueCambioMientrasTanto()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada(['status' => 3, 'score' => 6]);

        foreach ([['nota' => 9], ['nota' => 9, 'nota_anterior' => 5]] as $pedido) {
            $this->calificar($mario, $tarea, $ana, $pedido);

            $this->comprobarError(409, 'nota_cambiada');
            $this->assertEquals(6, $this->cuerpo()['error']['nota_actual']);
            $this->assertEquals(6, $this->fila($tarea, $ana)->score);
        }
    }

    public function testSiCambiaJustoAntesDelUpdateTampocoLaPisa()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada();
        $this->cambiarAntesDeGuardar($tarea, $ana, 4);

        $this->calificar($mario, $tarea, $ana, ['nota' => 9]);

        $this->comprobarError(409, 'nota_cambiada');
        $this->assertEquals(4, $this->cuerpo()['error']['nota_actual']);
        $this->assertEquals(4, $this->fila($tarea, $ana)->score);
    }

    public function testDosToquesALaVezConLaMismaNotaDanBien()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada();
        $this->cambiarAntesDeGuardar($tarea, $ana, 9);

        $this->calificar($mario, $tarea, $ana, ['nota' => 9]);

        $this->assertResponseStatus(200);
        $this->assertEquals(9, $this->cuerpo()['nota']);
    }

    public function testQuienNoEntregoNoSeCalifica()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada(['status' => 0, 'path' => null, 'delivered_at' => null]);

        $this->calificar($mario, $tarea, $ana, ['nota' => 5]);

        $this->comprobarError(409, 'alumno_sin_entrega');
        $this->assertNull($this->fila($tarea, $ana)->score);
    }

    public function testLaNotaVaDeCeroAlValorConDosDecimales()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada();

        foreach ([-1, 10.01, 8.333, '8', null, true] as $mala) {
            $this->calificar($mario, $tarea, $ana, ['nota' => $mala]);
            $this->comprobarError(422, 'nota_invalida');
            $this->assertEquals('nota', $this->cuerpo()['error']['campo']);
        }
        $this->calificar($mario, $tarea, $ana, ['nota' => 5, 'nota_anterior' => 'nada']);
        $this->comprobarError(422, 'datos_invalidos');
        $this->assertNull($this->fila($tarea, $ana)->score);

        foreach ([0, 10, 0.25] as $buena) {
            $anterior = $this->fila($tarea, $ana)->score;
            $this->calificar($mario, $tarea, $ana, ['nota' => $buena, 'nota_anterior' => $anterior === null ? null : (float) $anterior]);
            $this->assertResponseStatus(200);
        }
    }

    public function testLoAjenoRespondeIgualQueLoQueNoExiste()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada();
        list($rosa, $deRosa) = $this->tareaEntregada([], 'Luis');

        $this->calificar($mario, 999999999, $ana, ['nota' => 5]);
        $this->comprobarError(404, 'tarea_no_encontrada');
        $noExiste = $this->response->getContent();
        $this->calificar($mario, $deRosa, $ana, ['nota' => 5]);
        $this->assertEquals($noExiste, $this->response->getContent());

        // De otra sección, retirado o sin la tarea asignada: como un alumno que no existe
        $deOtraSeccion = $this->familia('Eva', null, 3)[1];
        $this->asignar($tarea, $deOtraSeccion, ['status' => 2]);
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);
        $this->asignar($tarea, $retirado, ['status' => 2]);
        $sinAsignar = $this->hermano('Zoe');
        foreach ([999999999, $deOtraSeccion, $retirado, $sinAsignar] as $otro) {
            $this->calificar($mario, $tarea, $otro, ['nota' => 5]);
            $this->comprobarError(404, 'alumno_no_encontrado');
        }
        $this->assertNull($this->fila($tarea, $deOtraSeccion)->score);

        $this->calificar($rosa, $deRosa, $this->alumnoDe($deRosa), ['nota' => 5]);
        $this->assertResponseStatus(200);
    }

    public function testSoloElDocenteCalifica()
    {
        list(, $tarea, $ana) = $this->tareaEntregada();
        $ruta = "/mobile/v2/docente/tareas/$tarea/entregas/$ana/nota";

        $this->json('PUT', $ruta, ['nota' => 5]);
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([$ana, $this->crearPersona('Encargado', 6)] as $otro) {
            $this->calificar($otro, $tarea, $ana, ['nota' => 5]);
            $this->comprobarError(403, 'sin_permiso');
        }
        $this->assertNull($this->fila($tarea, $ana)->score);
    }

    public function testElUpdateExigeLaNotaDeAntes()
    {
        list(, $tarea, $ana) = $this->tareaEntregada(['status' => 3, 'score' => 8.33]);
        $id = $this->fila($tarea, $ana)->id;
        $calificaciones = new CalificacionesEnMySql();
        $ahora = new DateTimeImmutable();

        $this->assertFalse($calificaciones->ponerNota($id, null, 5, $ahora));
        $this->assertFalse($calificaciones->ponerNota($id, 834, 5, $ahora));
        $this->assertTrue($calificaciones->ponerNota($id, 833, 5, $ahora));
    }

    /** Antes de que CalificarEntrega guarde, alguien pone otra nota, como desde la web. */
    private function cambiarAntesDeGuardar($tarea, $alumno, $otraNota)
    {
        $this->app->instance(Calificaciones::class, new class($tarea, $alumno, $otraNota) extends CalificacionesEnMySql {
            private $donde;
            private $otraNota;

            public function __construct($tarea, $alumno, $otraNota)
            {
                $this->donde = ['task_id' => $tarea, 'user_id' => $alumno];
                $this->otraNota = $otraNota;
            }

            public function ponerNota($asignacionId, $centavosAntes, $nota, DateTimeInterface $ahora)
            {
                DB::table('assigned_tasks')->where($this->donde)->update(['status' => 3, 'score' => $this->otraNota]);

                return parent::ponerNota($asignacionId, $centavosAntes, $nota, $ahora);
            }
        });
    }

    /** @return array [docente, tarea suya, alumno que la entregó] */
    private function tareaEntregada(array $cambios = [], $alumno = 'Ana')
    {
        $docente = $this->crearPersona('Mario', 3);
        list(, $alumnoId, $ficha) = $this->familia($alumno);
        $unidad = $this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $docente]));
        $tarea = $this->tarea($this->tema($unidad, 'Tema'), 'Ensayo');
        $this->asignar($tarea, $alumnoId, $cambios + [
            'status' => 2, 'path' => self::DIRECCION, 'delivered_at' => '2026-12-10 09:06:00',
        ]);

        return [$docente, $tarea, $alumnoId];
    }

    private function alumnoDe($tarea)
    {
        return DB::table('assigned_tasks')->where('task_id', $tarea)->value('user_id');
    }

    private function fila($tarea, $alumno)
    {
        return DB::table('assigned_tasks')->where(['task_id' => $tarea, 'user_id' => $alumno])->first();
    }

    private function calificar($docente, $tarea, $alumno, array $pedido)
    {
        $this->json('PUT', "/mobile/v2/docente/tareas/$tarea/entregas/$alumno/nota", $pedido, [
            'Authorization' => 'Bearer ' . $this->token($docente),
        ]);
    }
}
