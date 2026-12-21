<?php

use App\Movil\Nucleo\Docencia\VerGrados;
use App\Movil\Nucleo\Sesiones\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 14 a 22 de la etapa 7: qué cursos, tareas y entregas ve un docente. */
class DocenteTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testVeSoloSusCursosActivosPorGrado()
    {
        $mario = $this->crearPersona('Mario', 3);
        list(, , $tercero) = $this->familia();
        list(, , $otraSeccion) = $this->familia('Luis', null, 3);
        $mate = $this->curso($tercero, 'Matemática ', ['user_id' => $mario]);
        $lectura = $this->curso($tercero, 'Lectura', ['user_id' => $mario]);
        $arte = $this->curso($otraSeccion, 'Arte', ['user_id' => $mario]);
        $this->curso($tercero, 'De otro docente', ['user_id' => $this->crearPersona('Rosa', 3)]);
        $this->curso($tercero, 'Desactivado', ['user_id' => $mario, 'estado' => 0]);
        $this->curso($tercero, 'Borrado', ['user_id' => $mario, 'deleted_at' => '2026-01-01 00:00:00']);
        $unidad = $this->unidad($mate, 'Unidad 1 ');
        $this->unidad($mate, 'Cerrada', ['open' => 0]);

        $this->pedir($mario, 'docente/cursos');

        $this->assertResponseStatus(200);
        $this->assertSame([
            'ciclo' => $this->anio(),
            'grados' => [
                ['id' => $this->seccionDe($tercero), 'nombre' => 'Tercero A', 'cursos' => [
                    ['id' => $this->cursoDe($lectura), 'nombre' => 'Lectura', 'unidades' => [], 'clase' => $lectura],
                    ['id' => $this->cursoDe($mate), 'nombre' => 'Matemática', 'unidades' => [
                        ['id' => $unidad, 'nombre' => 'Unidad 1'],
                    ], 'clase' => $mate],
                ]],
                ['id' => $this->seccionDe($otraSeccion), 'nombre' => 'Tercero A', 'cursos' => [
                    ['id' => $this->cursoDe($arte), 'nombre' => 'Arte', 'unidades' => [], 'clase' => $arte],
                ]],
            ],
        ], $this->cuerpo());
    }

    public function testElAnioSiguienteSoloSiEnEsteNoDaNada()
    {
        $mario = $this->crearPersona('Mario', 3);
        $ciclo = function ($dia) use ($mario) {
            $usuario = new Usuario($mario, 'Mario', 'Ruiz', 'mario@prueba.local', 3);

            return app(VerGrados::class)->ejecutar($usuario, new DateTimeImmutable($dia))['ciclo'];
        };
        $this->curso($this->familia('Ana', 2027)[2], 'Lectura', ['user_id' => $mario]);
        $this->assertNull($ciclo('2025-12-31'));
        $this->assertSame(2027, $ciclo('2026-12-31'));

        $de2026 = $this->familia('Luis', 2026)[2];
        $this->curso($de2026, 'Desactivado', ['user_id' => $mario, 'estado' => 0]);
        $this->assertSame(2027, $ciclo('2026-12-31'));

        $this->curso($de2026, 'Lectura', ['user_id' => $mario]);
        $this->assertSame(2026, $ciclo('2026-12-31'));
        $this->assertSame(2027, $ciclo('2027-01-01'));
    }

    public function testSinCursosNoEsUnError()
    {
        $this->pedir($this->crearPersona('Mario', 3), 'docente/cursos');

        $this->assertResponseStatus(200);
        $this->assertSame(['ciclo' => null, 'grados' => []], $this->cuerpo());
    }

    public function testCadaTareaDiceCuantosEntregaron()
    {
        list($mario, $unidad, $ana) = $this->docenteConUnidad();
        $luis = $this->hermano('Luis');
        $sara = $this->hermano('Sara');
        $tema = $this->tema($unidad, 'La célula ');
        $vacio = $this->tema($unidad, 'Sin tareas');
        $ensayo = $this->tarea($tema, 'Ensayo ');
        $this->asignar($ensayo, $ana, ['status' => 3, 'score' => 8]);
        $this->asignar($ensayo, $luis, ['status' => 2]);
        $this->asignar($ensayo, $sara);
        $sinAsignar = $this->tarea($tema, 'Mapa', ['accept_delays' => 1]);
        $this->tarea($tema, 'Borrada', ['deleted_at' => '2026-01-01 00:00:00']);

        $this->pedir($mario, "docente/unidades/$unidad/temas");

        $this->assertResponseStatus(200);
        $comun = [
            'instrucciones' => 'Leer', 'valor' => 10,
            'abre' => $this->fecha('2026-12-01 08:00:00'), 'vence' => $this->fecha('2026-12-18 23:59:59'),
        ];
        $this->assertEquals(['temas' => [
            ['id' => $tema, 'titulo' => 'La célula', 'descripcion' => 'Partes', 'puntos' => 30, 'tareas' => [
                $comun + ['id' => $ensayo, 'titulo' => 'Ensayo', 'acepta_atrasos' => false, 'asignados' => 3, 'entregaron' => 2],
                $comun + ['id' => $sinAsignar, 'titulo' => 'Mapa', 'acepta_atrasos' => true, 'asignados' => 0, 'entregaron' => 0],
            ]],
            ['id' => $vacio, 'titulo' => 'Sin tareas', 'descripcion' => 'Partes', 'puntos' => 30, 'tareas' => []],
        ]], $this->cuerpo());
    }

    public function testLasEntregasTraenSoloElNombreYLoEntregado()
    {
        list($mario, $unidad, $zoe) = $this->docenteConUnidad('Zoe');
        $oscar = $this->hermano('Óscar ');
        DB::table('users')->where('id', $oscar)->update(['cui' => '1234567890101', 'direccion' => 'Zona 1']);
        $tarea = $this->tarea($this->tema($unidad, 'Tema'), 'Ensayo');
        $this->asignar($tarea, $zoe);
        $direccion = 'http://archivos/gam/mi_cuaderno__1797189815.pdf';
        $this->asignar($tarea, $oscar, [
            'status' => 3, 'score' => 8.5, 'delivered_at' => '2026-12-10 09:06:00', 'path' => $direccion,
        ]);

        $this->pedir($mario, "docente/tareas/$tarea/entregas");

        $this->assertResponseStatus(200);
        $this->assertEquals(['entregas' => [
            ['alumno' => ['id' => $oscar, 'nombres' => 'Óscar', 'apellidos' => 'Pérez'], 'entrega' => [
                'estado' => 'calificada', 'nota' => 8.5, 'entregada_el' => $this->fecha('2026-12-10 09:06:00'),
                'archivo' => 'mi_cuaderno.pdf', 'direccion' => $direccion,
            ]],
            ['alumno' => ['id' => $zoe, 'nombres' => 'Zoe', 'apellidos' => 'Pérez'], 'entrega' => [
                'estado' => 'sin_entregar', 'nota' => null, 'entregada_el' => null, 'archivo' => null, 'direccion' => null,
            ]],
        ]], $this->cuerpo());
    }

    public function testQuienNoEstaActivoEnLaSeccionNoSaleNiSeCuenta()
    {
        list($mario, $unidad, $ana) = $this->docenteConUnidad();
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);
        $borrado = $this->crearPersona('Borrado', 5);
        $ficha = $this->inscribir($borrado, $this->anio());
        DB::table('ficha_inscripciones')->where('id', $ficha)->update(['deleted_at' => '2026-01-01 00:00:00']);
        $deOtraSeccion = $this->familia('Luis', null, 3)[1];
        // Con dos inscripciones activas en la misma sección, cuenta una vez
        $this->inscribir($ana, $this->anio());
        $tarea = $this->tarea($this->tema($unidad, 'Tema'), 'Ensayo');
        foreach ([$ana, $retirado, $borrado, $deOtraSeccion] as $alumno) {
            $this->asignar($tarea, $alumno, ['status' => 2]);
        }

        $this->pedir($mario, "docente/unidades/$unidad/temas");
        $resumen = $this->cuerpo()['temas'][0]['tareas'][0];
        $this->assertSame([1, 1], [$resumen['asignados'], $resumen['entregaron']]);
        $this->pedir($mario, "docente/tareas/$tarea/entregas");
        $this->assertEquals([$ana], array_column(array_column($this->cuerpo()['entregas'], 'alumno'), 'id'));
    }

    public function testLoAjenoRespondeIgualQueLoQueNoExiste()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $propia = $this->tarea($this->tema($unidad, 'Tema'), 'Ensayo');
        list($rosa, $deRosa) = $this->docenteConUnidad('Luis');
        $viejo = $this->curso($this->familia('Eva', $this->anio() - 1)[2], 'Viejo', ['user_id' => $mario]);
        $inscrita = $this->familia('Sol')[2];
        $desactivado = $this->curso($inscrita, 'Desactivado', ['user_id' => $mario, 'estado' => 0]);
        $activo = $this->curso($inscrita, 'Activo', ['user_id' => $mario]);
        $unidades = [
            $deRosa, $this->unidad($viejo), $this->unidad($desactivado), $this->unidad($activo, 'Cerrada', ['open' => 0]),
        ];

        $noExisten = [];
        foreach (['unidad' => 'docente/unidades/999999999/temas', 'tarea' => 'docente/tareas/999999999/entregas'] as $que => $ruta) {
            $this->pedir($mario, $ruta);
            $this->comprobarError(404, $que . '_no_encontrada');
            $noExisten[$que] = $this->response->getContent();
        }
        foreach ($unidades as $otra) {
            $tarea = $this->tarea($this->tema($otra, 'Tema'), 'Ensayo');
            $this->pedir($mario, "docente/unidades/$otra/temas");
            $this->assertResponseStatus(404);
            $this->assertEquals($noExisten['unidad'], $this->response->getContent());
            $this->pedir($mario, "docente/tareas/$tarea/entregas");
            $this->assertResponseStatus(404);
            $this->assertEquals($noExisten['tarea'], $this->response->getContent());
        }

        // Lo mismo, pedido por su dueño, sí se ve
        $this->pedir($rosa, "docente/unidades/$deRosa/temas");
        $this->assertResponseStatus(200);
        $this->pedir($mario, "docente/tareas/$propia/entregas");
        $this->assertResponseStatus(200);
    }

    public function testLaTareaBorradaYLaDeUnTemaBorradoNoExisten()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $borrado = ['deleted_at' => '2026-01-01 00:00:00'];
        $tareas = [
            $this->tarea($this->tema($unidad, 'Tema'), 'Borrada', $borrado),
            $this->tarea($this->tema($unidad, 'Borrado', $borrado), 'Ensayo'),
        ];
        foreach ($tareas as $tarea) {
            $this->pedir($mario, "docente/tareas/$tarea/entregas");
            $this->comprobarError(404, 'tarea_no_encontrada');
        }
    }

    public function testSoloElDocenteEntra()
    {
        list(, $unidad, $ana) = $this->docenteConUnidad();
        $tarea = $this->tarea($this->tema($unidad, 'Tema'), 'Ensayo');
        $encargado = $this->crearPersona('Encargado', 6);
        foreach (['docente/cursos', "docente/unidades/$unidad/temas", "docente/tareas/$tarea/entregas"] as $ruta) {
            $this->json('GET', "/mobile/v2/$ruta");
            $this->comprobarError(401, 'sesion_invalida');
            foreach ([$ana, $encargado] as $otro) {
                $this->pedir($otro, $ruta);
                $this->comprobarError(403, 'sin_permiso');
            }
        }
    }

    public function testNoUsaMasDeCincoConsultas()
    {
        list($mario, $unidad, $ana) = $this->docenteConUnidad();
        $alumnos = [$ana];
        for ($i = 0; $i < 10; $i++) {
            $alumnos[] = $this->hermano("Alumno $i");
        }
        $tema = $this->tema($unidad, 'Tema');
        foreach (range(1, 5) as $numero) {
            $tarea = $this->tarea($tema, "Tarea $numero");
            foreach ($alumnos as $alumno) {
                $this->asignar($tarea, $alumno);
            }
        }
        foreach (['docente/cursos', "docente/unidades/$unidad/temas", "docente/tareas/$tarea/entregas"] as $ruta) {
            $token = $this->token($mario);
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->json('GET', "/mobile/v2/$ruta", [], ['Authorization' => "Bearer $token"]);
            $this->assertResponseStatus(200);
            $this->assertLessThanOrEqual(5, count(DB::getQueryLog()), $ruta);
        }
    }

    /** @return array [id del docente, id de una unidad suya, id de un alumno de esa sección] */
    private function docenteConUnidad($alumno = 'Ana')
    {
        $docente = $this->crearPersona('Mario', 3);
        list(, $alumnoId, $ficha) = $this->familia($alumno);

        return [$docente, $this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $docente])), $alumnoId];
    }
}
