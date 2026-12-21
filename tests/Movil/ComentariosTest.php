<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 81 a 97 de la etapa 7: los comentarios de una tarea, para el alumno y el docente. */
class ComentariosTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testElAlumnoVeLosDeTodaLaClaseDelMasViejoAlMasNuevo()
    {
        list($mario, $tarea, $ana) = $this->tareaConAlumna();
        $luis = $this->companero($tarea);
        $this->comentarioGuardado($tarea, $ana, '¿Puede ser a color?', '2026-12-10 14:10:00');
        $this->comentarioGuardado($tarea, $mario, 'Sí, como prefieran.', '2026-12-10 14:32:00');
        $this->comentarioGuardado($tarea, $luis, 'Gracias', '2026-12-10 15:00:00');
        // Ocultos o borrados desde la web: no salen (regla 86)
        $this->comentarioGuardado($tarea, $luis, 'Oculto', '2026-12-10 15:01:00', ['status' => 1]);
        $this->comentarioGuardado($tarea, $luis, 'Borrado', '2026-12-10 15:02:00', ['deleted_at' => '2026-12-10 15:03:00']);

        $this->pedir($ana, "tareas/$tarea/comentarios");

        $this->assertResponseStatus(200);
        $cuerpo = $this->cuerpo();
        $this->assertFalse($cuerpo['hay_mas']);
        $this->assertEquals([
            ['¿Puede ser a color?', 'Ana Pérez', false, $this->fecha('2026-12-10 14:10:00')],
            ['Sí, como prefieran.', 'Mario Pérez', true, $this->fecha('2026-12-10 14:32:00')],
            ['Gracias', 'Luis Pérez', false, $this->fecha('2026-12-10 15:00:00')],
        ], $this->resumen($cuerpo['comentarios']));

        $this->pedir($mario, "docente/tareas/$tarea/comentarios");
        $this->assertResponseStatus(200);
        $this->assertEquals($cuerpo, $this->cuerpo());
    }

    public function testLleganDeATreintaYLosAnterioresConAntesDe()
    {
        list(, $tarea, $ana) = $this->tareaConAlumna();
        foreach (range(1, 35) as $numero) {
            $this->comentarioGuardado($tarea, $ana, "Comentario $numero", '2026-12-10 10:00:00');
        }

        $this->pedir($ana, "tareas/$tarea/comentarios");
        $primera = $this->cuerpo();
        $this->assertTrue($primera['hay_mas']);
        $this->assertCount(30, $primera['comentarios']);
        $this->assertEquals(['Comentario 6', 'Comentario 35'], [
            $primera['comentarios'][0]['texto'], $primera['comentarios'][29]['texto'],
        ]);

        $this->pedir($ana, "tareas/$tarea/comentarios?antes_de=" . $primera['comentarios'][0]['id']);
        $segunda = $this->cuerpo();
        $this->assertFalse($segunda['hay_mas']);
        $this->assertEquals(['Comentario 1', 'Comentario 5'], [
            $segunda['comentarios'][0]['texto'], $segunda['comentarios'][4]['texto'],
        ]);
        $this->assertCount(5, $segunda['comentarios']);
    }

    public function testAntesDeTieneQueSerUnId()
    {
        list(, $tarea, $ana) = $this->tareaConAlumna();

        foreach (['abc', '0', '-1', '1.5', '', '99999999999'] as $malo) {
            $this->pedir($ana, "tareas/$tarea/comentarios?antes_de=" . urlencode($malo));
            $this->comprobarError(422, 'datos_invalidos');
            $this->assertEquals('antes_de', $this->cuerpo()['error']['campo']);
        }
    }

    public function testElAutorSaleDeLaSesionYNoDelPedido()
    {
        list($mario, $tarea, $ana) = $this->tareaConAlumna();

        $this->comentar($ana, $tarea, ['texto' => '  ¿Cuántas páginas?  ']);

        $this->assertResponseStatus(201);
        $cuerpo = $this->cuerpo();
        $this->assertEquals(['¿Cuántas páginas?', 'Ana Pérez', false], [
            $cuerpo['texto'], $cuerpo['autor']['nombre'], $cuerpo['autor']['es_docente'],
        ]);
        $fila = DB::table('task_comments')->where('id', $cuerpo['id'])->first();
        $this->assertEquals([$tarea, $ana, 0, '¿Cuántas páginas?'], [$fila->task_id, $fila->user_id, $fila->status, $fila->content]);

        $this->comentar($mario, $tarea, ['texto' => 'Una página.'], 'docente/');
        $this->assertResponseStatus(201);
        $this->assertEquals(['Mario Pérez', true], array_values($this->cuerpo()['autor']));

        $this->pedir($ana, "tareas/$tarea/comentarios");
        $this->assertEquals(['¿Cuántas páginas?', 'Una página.'], array_column($this->cuerpo()['comentarios'], 'texto'));
    }

    public function testElTextoVaDeUnoA255SinEmojis()
    {
        list(, $tarea, $ana) = $this->tareaConAlumna();
        $casos = [
            [['texto' => '   '], 'comentario_vacio'],
            [['texto' => ''], 'comentario_vacio'],
            [['texto' => str_repeat('á', 256)], 'texto_largo'],
            [['texto' => 'Listo 👍'], 'texto_con_emoji'],
        ];

        foreach ($casos as list($pedido, $codigo)) {
            $this->comentar($ana, $tarea, $pedido);
            $this->comprobarError(422, $codigo);
            $this->assertEquals('texto', $this->cuerpo()['error']['campo']);
        }
        foreach ([[], ['texto' => null], ['texto' => 5]] as $pedido) {
            $this->comentar($ana, $tarea, $pedido);
            $this->comprobarError(422, 'datos_invalidos');
        }
        $this->assertEquals(0, DB::table('task_comments')->where('task_id', $tarea)->count());

        $this->comentar($ana, $tarea, ['texto' => str_repeat('á', 255)]);
        $this->assertResponseStatus(201);
        $this->assertEquals(str_repeat('á', 255), DB::table('task_comments')->where('task_id', $tarea)->value('content'));
    }

    public function testSeComentaAunqueEsteVencidaYCalificada()
    {
        list(, $tarea, $ana) = $this->tareaConAlumna(['status' => 3, 'score' => 8]);
        DB::table('tasks')->where('id', $tarea)->update(['active_until' => '2020-01-01 00:00:00', 'accept_delays' => 0]);

        $this->comentar($ana, $tarea, ['texto' => '¿Por qué un 8?']);

        $this->assertResponseStatus(201);
    }

    public function testElInscritoSoloEnElAnioSiguienteTambienComenta()
    {
        $mario = $this->crearPersona('Mario', 3);
        list(, $ana, $ficha) = $this->familia('Ana', $this->anio() + 1);
        $tarea = $this->tarea($this->tema($this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $mario])), 'Tema'), 'Ensayo');
        $this->asignar($tarea, $ana);

        $this->comentar($ana, $tarea, ['texto' => 'Hola']);

        $this->assertResponseStatus(201);
    }

    public function testLoAjenoRespondeIgualQueLoQueNoExiste()
    {
        list($mario, $tarea, $ana) = $this->tareaConAlumna();
        list($rosa, $deRosa) = $this->tareaConAlumna([], 'Luis');
        $sinAsignar = $this->hermano('Zoe');

        $this->pedir($ana, 'tareas/999999999/comentarios');
        $this->comprobarError(404, 'tarea_no_encontrada');
        $noExiste = $this->response->getContent();
        foreach ([[$ana, $deRosa, ''], [$sinAsignar, $tarea, ''], [$mario, $deRosa, 'docente/']] as list($quien, $cual, $ruta)) {
            $this->pedir($quien, "{$ruta}tareas/$cual/comentarios");
            $this->assertEquals($noExiste, $this->response->getContent());
            $this->comentar($quien, $cual, ['texto' => 'Hola'], $ruta);
            $this->assertEquals($noExiste, $this->response->getContent());
        }
        $this->assertEquals(0, DB::table('task_comments')->whereIn('task_id', [$tarea, $deRosa])->count());
    }

    public function testCadaRutaEsParaSuRolYElEncargadoNoEntra()
    {
        list($mario, $tarea, $ana) = $this->tareaConAlumna();
        $encargado = DB::table('user_parents')->where('user_id', $ana)->value('parent_id');

        $this->json('GET', "/mobile/v2/tareas/$tarea/comentarios");
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([[$mario, ''], [$encargado, ''], [$ana, 'docente/'], [$encargado, 'docente/']] as list($quien, $ruta)) {
            $this->pedir($quien, "{$ruta}tareas/$tarea/comentarios");
            $this->comprobarError(403, 'sin_permiso');
            $this->comentar($quien, $tarea, ['texto' => 'Hola'], $ruta);
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    public function testLaConsultaUsaElIndiceDeLaTarea()
    {
        $plan = DB::select(
            'EXPLAIN SELECT c.id FROM task_comments c JOIN users u ON u.id = c.user_id
              WHERE c.task_id = 1 AND c.status = 0 AND c.deleted_at IS NULL AND (NULL IS NULL OR c.id < NULL)
              ORDER BY c.id DESC LIMIT 31'
        );

        $this->assertEquals('task_comments_task_id_foreign', $plan[0]->key);
        $this->assertNotContains('filesort', (string) $plan[0]->Extra);
    }

    /** @return array [docente, tarea suya, alumna que la tiene asignada] */
    private function tareaConAlumna(array $asignacion = [], $alumno = 'Ana')
    {
        $docente = $this->crearPersona($alumno === 'Ana' ? 'Mario' : 'Rosa', 3);
        list(, $alumnoId, $ficha) = $this->familia($alumno);
        $unidad = $this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $docente]));
        $tarea = $this->tarea($this->tema($unidad, 'Tema'), 'Ensayo');
        $this->asignar($tarea, $alumnoId, $asignacion);

        return [$docente, $tarea, $alumnoId];
    }

    /** Otro alumno de la misma sección, con la misma tarea. */
    private function companero($tarea)
    {
        $luis = $this->hermano('Luis');
        $this->asignar($tarea, $luis);

        return $luis;
    }

    private function comentarioGuardado($tarea, $autor, $texto, $cuando, array $cambios = [])
    {
        DB::table('task_comments')->insert($cambios + [
            'task_id' => $tarea, 'user_id' => $autor, 'status' => 0, 'content' => $texto,
            'created_at' => $cuando, 'updated_at' => $cuando,
        ]);
    }

    private function resumen(array $comentarios)
    {
        return array_map(function ($c) {
            return [$c['texto'], $c['autor']['nombre'], $c['autor']['es_docente'], $c['fecha']];
        }, $comentarios);
    }

    private function comentar($usuario, $tarea, array $pedido, $ruta = '')
    {
        $this->json('POST', "/mobile/v2/{$ruta}tareas/$tarea/comentarios", $pedido, [
            'Authorization' => 'Bearer ' . $this->token($usuario),
        ]);
    }
}
