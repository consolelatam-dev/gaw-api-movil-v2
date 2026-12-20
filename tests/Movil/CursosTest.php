<?php

use App\Movil\Nucleo\Cursos\VerCursos;
use App\Movil\Nucleo\Sesiones\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 1 a 13 de la etapa 7: qué cursos, temas y tareas ve un alumno. */
class CursosTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testElAlumnoVeSusCursosConSusUnidades()
    {
        list(, $ana, $ficha) = $this->familia();
        $grado = DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->value('grado_id');
        $mate = $this->curso($ficha, 'Matemática ');
        $lectura = $this->curso($ficha, 'Lectura');
        $primera = $this->unidad($mate, 'Unidad 1 ');
        $segunda = $this->unidad($mate, 'Unidad 2');
        $this->unidad($mate, 'Cerrada', ['open' => 0]);
        $this->unidad($mate, 'Borrada', ['deleted_at' => '2026-01-01 00:00:00']);

        $this->pedir($ana, 'cursos');

        $this->assertResponseStatus(200);
        $this->assertSame([
            'ciclo' => $this->anio(),
            'grado' => ['id' => $grado, 'nombre' => 'Tercero A'],
            'cursos' => [
                ['id' => $this->cursoDe($lectura), 'nombre' => 'Lectura', 'unidades' => []],
                ['id' => $this->cursoDe($mate), 'nombre' => 'Matemática', 'unidades' => [
                    ['id' => $primera, 'nombre' => 'Unidad 1'], ['id' => $segunda, 'nombre' => 'Unidad 2'],
                ]],
            ],
        ], $this->cuerpo());
    }

    public function testNoSalenLosCursosDesactivadosNiSePuedenAbrir()
    {
        list(, $ana, $ficha) = $this->familia();
        $cerrado = $this->unidad($this->curso($ficha, 'Cerrado', ['estado' => 0]));
        $borrado = $this->unidad($this->curso($ficha, 'Borrado', ['deleted_at' => '2026-01-01 00:00:00']));

        $this->pedir($ana, 'cursos');
        $this->assertSame([], $this->cuerpo()['cursos']);
        foreach ([$cerrado, $borrado] as $unidad) {
            $this->pedir($ana, "unidades/$unidad/temas");
            $this->comprobarError(404, 'unidad_no_encontrada');
        }
    }

    public function testLaUnidadDeCuatroSaleAunqueElGradoUseTres()
    {
        list(, $ana, $ficha) = $this->familia('Ana', null, 3);
        $curso = $this->curso($ficha, 'Lectura');
        foreach (range(1, 4) as $numero) {
            $this->unidad($curso, "Unidad $numero");
        }

        $this->pedir($ana, 'cursos');

        $this->assertCount(4, $this->cuerpo()['cursos'][0]['unidades']);
    }

    public function testElAnioEnCursoVaPrimeroYElSiguienteSoloSiNoHayOtro()
    {
        list(, $ana, $de2027) = $this->familia('Ana', 2027);
        $ver = function ($dia) use ($ana) {
            $usuario = new Usuario($ana, 'Ana', 'Pérez', 'ana@prueba.local', 5);

            return app(VerCursos::class)->ejecutar($usuario, new DateTimeImmutable($dia))['inscripcion'];
        };
        $this->assertNull($ver('2025-12-31'));
        $this->assertEquals($de2027, $ver('2026-12-31')->id);

        $de2026 = $this->inscribir($ana, 2026);
        $this->assertEquals($de2026, $ver('2026-12-31')->id);
        $this->assertEquals($de2027, $ver('2027-01-01')->id);
        $this->assertNull($ver('2028-01-01'));

        // Dos inscripciones del mismo año: la más nueva. Una retirada no cuenta
        $masNueva = $this->inscribir($ana, 2026);
        $this->inscribir($ana, 2026, 2);
        $this->assertEquals($masNueva, $ver('2026-12-31')->id);
    }

    public function testSinInscripcionNoEsUnError()
    {
        $ana = $this->crearPersona('Ana', 5);

        $this->pedir($ana, 'cursos');

        $this->assertResponseStatus(200);
        $this->assertSame(['ciclo' => null, 'grado' => null, 'cursos' => []], $this->cuerpo());
        $this->pedir($ana, 'unidades/1/temas');
        $this->comprobarError(404, 'unidad_no_encontrada');
    }

    public function testVeLosTemasConSusTareasYSoloSuEntrega()
    {
        list(, $ana, $ficha) = $this->familia();
        $luis = $this->hermano('Luis');
        $unidad = $this->unidad($this->curso($ficha, 'Lectura'));
        $tema = $this->tema($unidad, 'La célula ');
        $vacio = $this->tema($unidad, 'Sin tareas', ['description' => null]);
        $ensayo = $this->tarea($tema, 'Ensayo ');
        $mapa = $this->tarea($tema, 'Mapa', ['accept_delays' => 1]);
        $this->asignar($ensayo, $luis, ['status' => 3, 'score' => 1, 'path' => 'http://archivos/ajeno.pdf']);
        $this->asignar($ensayo, $ana, [
            'status' => 3, 'score' => 8.5, 'delivered_at' => '2026-12-10 09:06:00',
            'path' => 'http://archivos/gam/mi_cuaderno__1797189815.pdf',
        ]);

        $this->pedir($ana, "unidades/$unidad/temas");

        $this->assertResponseStatus(200);
        $comun = ['instrucciones' => 'Leer', 'abre' => $this->fecha('2026-12-01 08:00:00'), 'vence' => $this->fecha('2026-12-18 23:59:59')];
        $this->assertEquals(['temas' => [
            ['id' => $tema, 'titulo' => 'La célula', 'descripcion' => 'Partes', 'puntos' => 30, 'tareas' => [
                $comun + ['id' => $ensayo, 'titulo' => 'Ensayo', 'valor' => 10, 'acepta_atrasos' => false, 'entrega' => [
                    'estado' => 'calificada', 'nota' => 8.5, 'entregada_el' => $this->fecha('2026-12-10 09:06:00'),
                    'archivo' => 'mi_cuaderno.pdf',
                ]],
                $comun + ['id' => $mapa, 'titulo' => 'Mapa', 'valor' => 10, 'acepta_atrasos' => true, 'entrega' => null],
            ]],
            ['id' => $vacio, 'titulo' => 'Sin tareas', 'descripcion' => '', 'puntos' => 30, 'tareas' => []],
        ]], $this->cuerpo());
        $this->assertNotContains('ajeno', $this->response->getContent());
    }

    public function testDiceEnQueVaCadaEntrega()
    {
        list(, $ana, $ficha) = $this->familia();
        $unidad = $this->unidad($this->curso($ficha, 'Lectura'));
        $tema = $this->tema($unidad, 'Tema');
        foreach ([0, 2, 3] as $estado) {
            $this->asignar($this->tarea($tema, "Tarea $estado"), $ana, ['status' => $estado]);
        }

        $this->pedir($ana, "unidades/$unidad/temas");

        $vacia = ['nota' => null, 'entregada_el' => null, 'archivo' => null];
        $this->assertEquals(
            [['estado' => 'sin_entregar'] + $vacia, ['estado' => 'entregada'] + $vacia, ['estado' => 'calificada'] + $vacia],
            array_column($this->cuerpo()['temas'][0]['tareas'], 'entrega')
        );
    }

    public function testLoBorradoNoSale()
    {
        list(, $ana, $ficha) = $this->familia();
        $unidad = $this->unidad($this->curso($ficha, 'Lectura'));
        $borrado = ['deleted_at' => '2026-01-01 00:00:00'];
        $this->tarea($this->tema($unidad, 'Tema borrado', $borrado), 'Tarea');
        $this->tarea($this->tema($unidad, 'Tema'), 'Tarea borrada', $borrado);

        $this->pedir($ana, "unidades/$unidad/temas");

        $this->assertEquals(['Tema'], array_column($this->cuerpo()['temas'], 'titulo'));
        $this->assertSame([], $this->cuerpo()['temas'][0]['tareas']);
    }

    public function testUnaUnidadAjenaRespondeIgualQueUnaQueNoExiste()
    {
        list(, $ana, $ficha) = $this->familia();
        list(, , $deOtroAnio) = $this->familia('Luis', $this->anio() - 1);
        $ajena = $this->unidad($this->curso($deOtroAnio, 'Ajeno'));
        $cerrada = $this->unidad($this->curso($ficha, 'Lectura'), 'Cerrada', ['open' => 0]);

        $this->pedir($ana, 'unidades/999999999/temas');
        $this->comprobarError(404, 'unidad_no_encontrada');
        $esperada = $this->response->getContent();
        foreach ([$ajena, $cerrada] as $unidad) {
            $this->pedir($ana, "unidades/$unidad/temas");
            $this->assertResponseStatus(404);
            $this->assertEquals($esperada, $this->response->getContent());
        }
    }

    public function testSoloElAlumnoEntra()
    {
        list($encargado, , $ficha) = $this->familia();
        $unidad = $this->unidad($this->curso($ficha, 'Lectura'));
        foreach (['cursos', "unidades/$unidad/temas"] as $ruta) {
            $this->json('GET', "/mobile/v2/$ruta");
            $this->comprobarError(401, 'sesion_invalida');
            foreach ([$encargado, $this->crearPersona('Mario', 3)] as $otro) {
                $this->pedir($otro, $ruta);
                $this->comprobarError(403, 'sin_permiso');
            }
        }
    }

    public function testUnCobroVencidoNoBloqueaLosCursos()
    {
        list(, $ana, $ficha) = $this->familia();
        $unidad = $this->unidad($this->curso($ficha, 'Lectura'));
        $this->cobrar($ficha, $this->dia('-1 day'));

        $this->pedir($ana, 'cursos');
        $this->assertCount(1, $this->cuerpo()['cursos']);
        $this->pedir($ana, "unidades/$unidad/temas");
        $this->assertResponseStatus(200);
    }

    public function testNoUsaMasDeCincoConsultas()
    {
        list(, $ana, $ficha) = $this->familia();
        for ($i = 0; $i < 12; $i++) {
            $unidad = $this->unidad($this->curso($ficha, "Curso $i"));
            $tema = $this->tema($unidad, "Tema $i");
            foreach (range(1, 5) as $numero) {
                $this->asignar($this->tarea($tema, "Tarea $numero"), $ana);
            }
        }
        foreach (['cursos', "unidades/$unidad/temas"] as $ruta) {
            $token = $this->token($ana);
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->json('GET', "/mobile/v2/$ruta", [], ['Authorization' => "Bearer $token"]);
            $this->assertResponseStatus(200);
            $this->assertLessThanOrEqual(5, count(DB::getQueryLog()), $ruta);
        }
    }

    private function fecha($texto)
    {
        return (new DateTimeImmutable($texto))->format(DATE_ATOM);
    }

    private function seccionDe($fichaId)
    {
        return DB::table('ficha_inscripciones')->where('id', $fichaId)->value('ciclo_grado_id');
    }

    private function cursoDe($docenteCursoId)
    {
        return DB::table('docente_cursos')->where('id', $docenteCursoId)->value('curso_id');
    }

    /** El alumno queda en un curso por su fila de notas, aunque esté vacía. */
    private function curso($fichaId, $nombre, array $cambios = [])
    {
        $docenteCurso = DB::table('docente_cursos')->insertGetId($cambios + [
            'ciclo_grado_id' => $this->seccionDe($fichaId), 'estado' => 1, 'periodo' => 1,
            'curso_id' => DB::table('cursos')->insertGetId(['nombre' => $nombre, 'afecta_promedio' => 1]),
        ]);
        DB::table('notas')->insert([
            'ficha_inscripcion_id' => $fichaId, 'docente_curso_id' => $docenteCurso, 'finalizar_ingreso_recuperaciones' => 0,
        ]);

        return $docenteCurso;
    }

    private function unidad($docenteCursoId, $nombre = 'Unidad 1', array $cambios = [])
    {
        return DB::table('course_units')->insertGetId($cambios + [
            'teacher_course_id' => $docenteCursoId, 'name' => $nombre, 'value' => 100, 'percentage' => 25, 'open' => 1,
        ]);
    }

    private function tema($unidadId, $titulo, array $cambios = [])
    {
        return DB::table('topics')->insertGetId($cambios + [
            'course_unit_id' => $unidadId, 'title' => $titulo, 'description' => 'Partes ', 'credits' => 30,
        ]);
    }

    private function tarea($temaId, $titulo, array $cambios = [])
    {
        return DB::table('tasks')->insertGetId($cambios + [
            'topic_id' => $temaId, 'title' => $titulo, 'description' => 'Leer ', 'value' => 10,
            'active_since' => '2026-12-01 08:00:00', 'active_until' => '2026-12-18 23:59:59', 'accept_delays' => 0,
        ]);
    }

    private function asignar($tareaId, $alumnoId, array $cambios = [])
    {
        DB::table('assigned_tasks')->insert($cambios + ['task_id' => $tareaId, 'user_id' => $alumnoId, 'status' => 0]);
    }
}
