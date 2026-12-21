<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 24 a 39 de la etapa 7: el docente crea y edita temas y tareas, y las asigna. */
class PlanificacionTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testCreaUnTemaYEditaOtro()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $viejo = $this->tema($unidad, 'Viejo');

        $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", ['titulo' => ' La célula ', 'descripcion' => '', 'puntos' => 30]);
        $this->assertResponseStatus(201);
        $nuevo = $this->cuerpo()['id'];
        $this->enviar($mario, 'PUT', "docente/temas/$viejo", ['titulo' => 'Renovado', 'descripcion' => 'Otra', 'puntos' => 40]);
        $this->assertResponseStatus(204);

        $this->assertEquals(
            ['course_unit_id' => $unidad, 'title' => 'La célula', 'description' => null, 'credits' => 30],
            (array) DB::table('topics')->where('id', $nuevo)->first(['course_unit_id', 'title', 'description', 'credits'])
        );
        $this->assertEquals(
            ['course_unit_id' => $unidad, 'title' => 'Renovado', 'description' => 'Otra', 'credits' => 40],
            (array) DB::table('topics')->where('id', $viejo)->first(['course_unit_id', 'title', 'description', 'credits'])
        );
    }

    public function testCreaUnaTareaYLaAsignaALosActivosDeLaSeccion()
    {
        list($mario, $unidad, $ana) = $this->docenteConUnidad();
        $luis = $this->hermano('Luis');
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);
        $this->inscribir($ana, $this->anio());
        $deOtraSeccion = $this->familia('Eva', null, 3)[1];
        $tema = $this->tema($unidad, 'Tema');

        $antes = time();
        $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva(['valor' => 10.25]));
        $this->assertResponseStatus(201);
        $tarea = $this->cuerpo()['id'];

        $guardada = DB::table('tasks')->where('id', $tarea)->first();
        $this->assertEquals(['Ensayo', 'Una página', 10.25, 1], [$guardada->title, $guardada->description, $guardada->value, $guardada->accept_delays]);
        // Regla 35: sin "abre", abre al guardar, con la hora de PHP en la zona del colegio
        $this->assertEquals($antes, strtotime($guardada->active_since), '', 5);
        $asignados = DB::table('assigned_tasks')->where('task_id', $tarea)->orderBy('user_id')->pluck('user_id')->all();
        $this->assertEquals([$ana, $luis], $asignados);
        $this->assertNotContains($retirado, $asignados);
        $this->assertNotContains($deOtraSeccion, $asignados);
    }

    public function testEditaUnaTareaYLaPasaAOtroTemaDeLaUnidad()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $tarea = $this->tarea($this->tema($unidad, 'Uno'), 'Ensayo');
        $otro = $this->tema($unidad, 'Dos');
        $abre = $this->enDias(1);
        $vence = $this->enDias(8);

        $this->enviar($mario, 'PUT', "docente/tareas/$tarea", $this->tareaEditada($otro, ['abre' => $abre, 'vence' => $vence]));

        $this->assertResponseStatus(204);
        $guardada = DB::table('tasks')->where('id', $tarea)->first();
        $this->assertEquals($otro, $guardada->topic_id);
        $this->assertSame(str_replace('T', ' ', $abre), $guardada->active_since);
        $this->assertSame(str_replace('T', ' ', $vence), $guardada->active_until);
    }

    public function testLoAjenoRespondeIgualQueLoQueNoExiste()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        list(, $deRosa) = $this->docenteConUnidad('Luis');
        $cerrada = $this->unidad(DB::table('course_units')->where('id', $unidad)->value('teacher_course_id'), 'Cerrada', ['open' => 0]);
        $temaPropio = $this->tema($unidad, 'Propio');
        $tareaPropia = $this->tarea($temaPropio, 'Propia');
        $temas = [];
        foreach ([$deRosa, $cerrada] as $otra) {
            $temas[] = $this->tema($otra, 'Ajeno');
        }
        $tareas = array_map(function ($tema) {
            return $this->tarea($tema, 'Ajena');
        }, $temas);
        $alumnoDeRosa = DB::table('ficha_inscripciones')->orderBy('id', 'desc')->value('estudiante_id');

        foreach ([999999999, $deRosa, $cerrada] as $otra) {
            $this->enviar($mario, 'POST', "docente/unidades/$otra/temas", ['titulo' => 'X', 'descripcion' => null, 'puntos' => 1]);
            $this->comprobarError(404, 'unidad_no_encontrada');
        }
        foreach (array_merge([999999999], $temas) as $tema) {
            $this->enviar($mario, 'PUT', "docente/temas/$tema", ['titulo' => 'X', 'descripcion' => null, 'puntos' => 1]);
            $this->comprobarError(404, 'tema_no_encontrado');
            $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva());
            $this->comprobarError(404, 'tema_no_encontrado');
            // Regla 36: tampoco se puede pasar una tarea propia a un tema ajeno
            $this->enviar($mario, 'PUT', "docente/tareas/$tareaPropia", $this->tareaEditada($tema));
            $this->comprobarError(404, 'tema_no_encontrado');
        }
        foreach (array_merge([999999999], $tareas) as $tarea) {
            $this->enviar($mario, 'PUT', "docente/tareas/$tarea", $this->tareaEditada($temaPropio));
            $this->comprobarError(404, 'tarea_no_encontrada');
            $this->pedir($mario, "docente/tareas/$tarea/alumnos");
            $this->comprobarError(404, 'tarea_no_encontrada');
            $this->enviar($mario, 'PUT', "docente/tareas/$tarea/alumnos/$alumnoDeRosa");
            $this->comprobarError(404, 'tarea_no_encontrada');
        }
        $this->assertSame(['Ajeno', 'Ajeno'], DB::table('topics')->whereIn('id', $temas)->pluck('title')->all());
        $this->assertSame(0, DB::table('topics')->where('title', 'X')->count());
    }

    public function testSoloElDocente()
    {
        list(, $unidad, $ana) = $this->docenteConUnidad();
        $tema = $this->tema($unidad, 'Tema');
        $tarea = $this->tarea($tema, 'Ensayo');
        $encargado = $this->crearPersona('Encargado', 6);
        $pedidos = [
            ['POST', "docente/unidades/$unidad/temas"], ['PUT', "docente/temas/$tema"], ['POST', "docente/temas/$tema/tareas"],
            ['PUT', "docente/tareas/$tarea"], ['GET', "docente/tareas/$tarea/alumnos"], ['PUT', "docente/tareas/$tarea/alumnos/$ana"],
        ];
        foreach ($pedidos as list($metodo, $ruta)) {
            $this->json($metodo, "/mobile/v2/$ruta");
            $this->comprobarError(401, 'sesion_invalida');
            foreach ([$ana, $encargado] as $otro) {
                $this->enviar($otro, $metodo, $ruta);
                $this->comprobarError(403, 'sin_permiso');
            }
        }
        // S-12: la alumna no se asignó la tarea
        $this->assertSame(0, DB::table('assigned_tasks')->where('task_id', $tarea)->count());
    }

    public function testLosTextosCabenEnLaBase()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $largo = str_repeat('á', 128);
        $casos = [
            [['titulo' => '  '], 'titulo_vacio', 'titulo'],
            [['titulo' => $largo . 'b'], 'texto_largo', 'titulo'],
            [['titulo' => 'Feliz 😀'], 'texto_con_emoji', 'titulo'],
            [['descripcion' => str_repeat('a', 2001)], 'texto_largo', 'descripcion'],
            [['descripcion' => '🌎'], 'texto_con_emoji', 'descripcion'],
            [['puntos' => 0], 'puntos_invalidos', 'puntos'],
        ];
        foreach ($casos as list($cambio, $codigo, $campo)) {
            $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", $cambio + $this->temaNuevo());
            $this->comprobarError(422, $codigo);
            $this->assertSame($campo, $this->cuerpo()['error']['campo']);
        }
        foreach ([['puntos' => '30'], ['puntos' => 1.5], ['titulo' => 5]] as $cambio) {
            $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", $cambio + $this->temaNuevo());
            $this->comprobarError(422, 'datos_invalidos');
        }

        $tema = $this->tema($unidad, 'Tema');
        $casos = [
            [['titulo' => ''], 'titulo_vacio', 'titulo'],
            [['instrucciones' => str_repeat('a', 2001)], 'texto_largo', 'instrucciones'],
            [['valor' => 0], 'puntos_invalidos', 'valor'],
            [['valor' => 1.005], 'puntos_invalidos', 'valor'],
        ];
        foreach ($casos as list($cambio, $codigo, $campo)) {
            $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva($cambio));
            $this->comprobarError(422, $codigo);
            $this->assertSame($campo, $this->cuerpo()['error']['campo']);
        }
        foreach ([['valor' => '10'], ['acepta_atrasos' => 1], ['vence' => '2027-01-08 23:59:59'], ['vence' => '2027-01-08T23:59:59-06:00']] as $cambio) {
            $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva($cambio));
            $this->comprobarError(422, 'datos_invalidos');
        }

        $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", ['titulo' => $largo] + $this->temaNuevo());
        $this->assertResponseStatus(201);
    }

    /** B-21b: 128 en el título y 2000 en la descripción, con tildes y saltos de línea, llegan completos a la base. */
    public function testLosTextosLargosSeGuardanCompletos()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $titulo = str_repeat('á', 128);
        $texto = str_repeat("ñ\n", 1000);
        $esperado = rtrim($texto);

        $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", ['titulo' => $titulo, 'descripcion' => $texto, 'puntos' => 10]);
        $this->assertResponseStatus(201);
        $tema = $this->cuerpo()['id'];
        $this->assertEquals(
            ['title' => $titulo, 'description' => $esperado],
            (array) DB::table('topics')->where('id', $tema)->first(['title', 'description'])
        );

        $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva(['titulo' => $titulo, 'instrucciones' => $texto]));
        $this->assertResponseStatus(201);
        $this->assertEquals(
            ['title' => $titulo, 'description' => $esperado],
            (array) DB::table('tasks')->where('id', $this->cuerpo()['id'])->first(['title', 'description'])
        );
    }

    public function testElTituloNoSeRepiteEnLaUnidad()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $primero = $this->tema($unidad, 'La Célula', ['credits' => 10]);
        $repetido = $this->tema($unidad, 'la célula', ['credits' => 10]);
        $otro = $this->tema($unidad, 'Otro', ['credits' => 10]);
        $this->tema($this->unidad(DB::table('course_units')->where('id', $unidad)->value('teacher_course_id'), 'Unidad 2'), 'Mapa');

        $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", ['titulo' => 'LA CÉLULA'] + $this->temaNuevo());
        $this->comprobarError(409, 'titulo_repetido');
        $this->enviar($mario, 'PUT', "docente/temas/$otro", ['titulo' => 'La célula'] + $this->temaNuevo());
        $this->comprobarError(409, 'titulo_repetido');

        // Ya estaba repetido: se corrige lo demás sin cambiar el título
        $this->enviar($mario, 'PUT', "docente/temas/$repetido", ['titulo' => 'La célula', 'puntos' => 20] + $this->temaNuevo());
        $this->assertResponseStatus(204);
        // Con acento es otro título, y en otra unidad no cuenta
        foreach (['La celula', 'Mapa'] as $titulo) {
            $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", ['titulo' => $titulo, 'puntos' => 1] + $this->temaNuevo());
            $this->assertResponseStatus(201);
        }
        $this->assertSame('La Célula', DB::table('topics')->where('id', $primero)->value('title'));
    }

    public function testLosTemasNoPasanDelValorDeLaUnidadNiBajanDeSusTareas()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $tema = $this->tema($unidad, 'Tema', ['credits' => 60]);
        $this->tarea($tema, 'Ensayo', ['value' => 15.5]);
        $this->tarea($tema, 'Borrada', ['value' => 40, 'deleted_at' => '2026-01-01 00:00:00']);
        $this->tema($unidad, 'Borrado', ['credits' => 90, 'deleted_at' => '2026-01-01 00:00:00']);

        $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", ['puntos' => 41] + $this->temaNuevo());
        $this->comprobarError(409, 'unidad_sin_espacio');
        $this->enviar($mario, 'PUT', "docente/temas/$tema", ['puntos' => 101] + $this->temaNuevo());
        $this->comprobarError(409, 'unidad_sin_espacio');
        $this->enviar($mario, 'PUT', "docente/temas/$tema", ['puntos' => 15] + $this->temaNuevo());
        $this->comprobarError(409, 'menos_que_sus_tareas');
        $this->assertSame('puntos', $this->cuerpo()['error']['campo']);

        $this->enviar($mario, 'PUT', "docente/temas/$tema", ['titulo' => 'Tema', 'puntos' => 16] + $this->temaNuevo());
        $this->assertResponseStatus(204);
        $this->enviar($mario, 'POST', "docente/unidades/$unidad/temas", ['puntos' => 84] + $this->temaNuevo());
        $this->assertResponseStatus(201);
    }

    public function testLasTareasNoPasanDelTemaNiBajanDeUnaNota()
    {
        list($mario, $unidad, $ana) = $this->docenteConUnidad();
        $tema = $this->tema($unidad, 'Tema', ['credits' => 20]);
        $chico = $this->tema($unidad, 'Chico', ['credits' => 5]);
        $tarea = $this->tarea($tema, 'Ensayo', ['value' => 10.1]);
        $this->asignar($tarea, $ana, ['status' => 3, 'score' => 8.25]);

        $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva(['valor' => 9.91]));
        $this->comprobarError(409, 'tema_sin_espacio');
        $this->enviar($mario, 'PUT', "docente/tareas/$tarea", $this->tareaEditada($chico, ['valor' => 8.25]));
        $this->comprobarError(409, 'tema_sin_espacio');
        $this->enviar($mario, 'PUT', "docente/tareas/$tarea", $this->tareaEditada($tema, ['valor' => 8.24]));
        $this->comprobarError(409, 'menos_que_una_nota');
        $this->assertSame('valor', $this->cuerpo()['error']['campo']);

        $this->enviar($mario, 'PUT', "docente/tareas/$tarea", $this->tareaEditada($tema, ['valor' => 20]));
        $this->assertResponseStatus(204);
        $this->enviar($mario, 'PUT', "docente/tareas/$tarea", $this->tareaEditada($tema, ['valor' => 8.25]));
        $this->assertResponseStatus(204);
        $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva(['valor' => 11.75]));
        $this->assertResponseStatus(201);
    }

    public function testLasFechas()
    {
        list($mario, $unidad) = $this->docenteConUnidad();
        $tema = $this->tema($unidad, 'Tema');
        // Venció el 2026-12-18, como todas las de CursosDePrueba
        $vencida = $this->tarea($tema, 'Vencida');
        $ayer = $this->enDias(-1);

        $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva(['vence' => $ayer]));
        $this->comprobarError(422, 'vence_en_el_pasado');
        $this->enviar($mario, 'POST', "docente/temas/$tema/tareas", $this->tareaNueva(['abre' => $this->enDias(9)]));
        $this->comprobarError(422, 'vence_antes_de_abrir');
        $this->assertSame('vence', $this->cuerpo()['error']['campo']);
        $this->enviar($mario, 'PUT', "docente/tareas/$vencida", $this->tareaEditada($tema, ['vence' => $ayer]));
        $this->comprobarError(422, 'vence_en_el_pasado');

        // Se corrige sin cambiarle la fecha, aunque ya pasó
        $this->enviar($mario, 'PUT', "docente/tareas/$vencida", $this->tareaEditada($tema, [
            'titulo' => 'Corregida', 'abre' => '2026-12-01T08:00:00', 'vence' => '2026-12-18T23:59:59',
        ]));
        $this->assertResponseStatus(204);
        $this->assertEquals(
            ['Corregida', '2026-12-18 23:59:59'],
            array_values((array) DB::table('tasks')->where('id', $vencida)->first(['title', 'active_until']))
        );
    }

    public function testAsignaSoloAAlumnosActivosDeLaSeccion()
    {
        list($mario, $unidad, $zoe) = $this->docenteConUnidad('Zoe');
        $ana = $this->hermano('Ana ');
        $this->inscribir($ana, $this->anio());
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);
        $deOtraSeccion = $this->familia('Eva', null, 3)[1];
        $tarea = $this->tarea($this->tema($unidad, 'Tema'), 'Ensayo');
        $this->asignar($tarea, $zoe);

        $this->pedir($mario, "docente/tareas/$tarea/alumnos");
        $this->assertResponseStatus(200);
        $this->assertSame(['alumnos' => [
            ['id' => $ana, 'nombres' => 'Ana', 'apellidos' => 'Pérez'],
            ['id' => $zoe, 'nombres' => 'Zoe', 'apellidos' => 'Pérez'],
        ]], $this->cuerpo());

        foreach ([$retirado, $deOtraSeccion, 999999999] as $otro) {
            $this->enviar($mario, 'PUT', "docente/tareas/$tarea/alumnos/$otro");
            $this->comprobarError(404, 'alumno_no_encontrado');
        }
        foreach ([$ana, $ana, $zoe] as $alumno) {
            $this->enviar($mario, 'PUT', "docente/tareas/$tarea/alumnos/$alumno");
            $this->assertResponseStatus(204);
        }
        $this->assertEquals(
            [$zoe, $ana],
            DB::table('assigned_tasks')->where('task_id', $tarea)->orderBy('id')->pluck('user_id')->all()
        );
    }

    private function enviar($usuarioId, $metodo, $ruta, array $datos = [])
    {
        $this->json($metodo, "/mobile/v2/$ruta", $datos, ['Authorization' => 'Bearer ' . $this->token($usuarioId)]);
    }

    private function temaNuevo()
    {
        return ['titulo' => 'Nuevo', 'descripcion' => null, 'puntos' => 10];
    }

    private function tareaNueva(array $cambios = [])
    {
        return $cambios + [
            'titulo' => 'Ensayo', 'instrucciones' => 'Una página', 'valor' => 10, 'abre' => null,
            'vence' => $this->enDias(7), 'acepta_atrasos' => true,
        ];
    }

    private function tareaEditada($temaId, array $cambios = [])
    {
        return ['tema_id' => $temaId] + $this->tareaNueva($cambios);
    }

    private function enDias($dias)
    {
        return (new DateTimeImmutable("$dias days"))->setTime(23, 59, 0)->format('Y-m-d\\TH:i:s');
    }

    /** @return array [id del docente, id de una unidad suya, id de un alumno de esa sección] */
    private function docenteConUnidad($alumno = 'Ana')
    {
        $docente = $this->crearPersona('Mario', 3);
        list(, $alumnoId, $ficha) = $this->familia($alumno);

        return [$docente, $this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $docente])), $alumnoId];
    }
}
