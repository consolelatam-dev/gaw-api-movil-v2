<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/ClasesDePrueba.php';
require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

class ChatContactosTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba {
        FamiliaDePrueba::setUp as private prepararBase;
    }

    protected function setUp()
    {
        $this->prepararBase();
        config(['movil.chat' => true]);
    }

    public function testElAlumnoVeUnContactoPorCurso()
    {
        list($mario, $lectura, $luis, $ficha) = $this->docenteConClase('Luis');
        $arte = $this->curso($ficha, 'Arte', ['user_id' => $mario]);
        $chat = $this->abrir($luis, ['clase' => $arte]);

        $this->assertSame([
            ['clase' => $arte, 'alumno' => $luis, 'nombre' => 'Mario Pérez', 'curso' => 'Arte', 'chat' => $chat],
            ['clase' => $lectura, 'alumno' => $luis, 'nombre' => 'Mario Pérez', 'curso' => 'Lectura', 'chat' => null],
        ], $this->contactos($luis));
    }

    public function testElDocenteVeALosAlumnosDeSuClasePorNombre()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $beto = $this->companero($clase, $luis, 'Beto');
        $chat = $this->abrir($luis, ['clase' => $clase]);

        $this->assertSame([
            ['clase' => $clase, 'alumno' => $beto, 'nombre' => 'Beto Pérez', 'curso' => 'Lectura', 'chat' => null],
            ['clase' => $clase, 'alumno' => $luis, 'nombre' => 'Luis Pérez', 'curso' => 'Lectura', 'chat' => $chat],
        ], $this->contactos($mario, $clase));
    }

    /** La regla central: con cada cambio, o se ven los dos o no se ve ninguno, y tampoco se puede abrir. */
    public function testLoQueQuitaElContactoLoQuitaDeLosDosLados()
    {
        $cambios = [
            'retirado' => ['ficha_inscripciones', ['estado' => 0]],
            'inscripción borrada' => ['ficha_inscripciones', ['deleted_at' => '2026-03-01 08:00:00']],
            'clase apagada' => ['docente_cursos', ['estado' => 0]],
            'clase borrada' => ['docente_cursos', ['deleted_at' => '2026-03-01 08:00:00']],
            'clase sin docente' => ['docente_cursos', ['user_id' => null]],
            'segundo semestre' => ['docente_cursos', ['periodo' => 2]],
            'curso que ya no le sale' => ['notas', ['deleted_at' => '2026-03-01 08:00:00']],
        ];

        foreach ($cambios as $caso => list($tabla, $cambio)) {
            list($mario, $clase, $luis, $ficha) = $this->docenteConClase('Luis');
            $this->assertCount(1, $this->contactos($luis), "$caso, antes");
            $this->assertCount(1, $this->contactos($mario, $clase), "$caso, antes");

            $columna = ['ficha_inscripciones' => 'id', 'docente_cursos' => 'id', 'notas' => 'docente_curso_id'][$tabla];
            DB::table($tabla)->where($columna, $tabla === 'ficha_inscripciones' ? $ficha : $clase)->update($cambio);

            $this->assertSame([], $this->contactos($luis), "$caso, el alumno");
            $this->noAbre($luis, ['clase' => $clase], 404, 'clase_no_encontrada');
            $this->pedir($mario, "chats/contactos?clase=$clase");
            if ($tabla === 'docente_cursos') {
                $this->comprobarError(404, 'clase_no_encontrada');
                $this->noAbre($mario, ['clase' => $clase, 'alumno' => $luis], 404, 'clase_no_encontrada');
            } else {
                $this->assertSame([], $this->cuerpo()['contactos'], "$caso, el docente");
                $this->noAbre($mario, ['clase' => $clase, 'alumno' => $luis], 404, 'alumno_no_encontrado');
            }
        }
    }

    public function testUnaCuentaBorradaNoEsContacto()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $beto = $this->companero($clase, $luis, 'Beto');
        DB::table('users')->where('id', $beto)->update(['deleted_at' => '2026-03-01 08:00:00']);
        $this->assertCount(1, $this->contactos($mario, $clase));

        DB::table('users')->where('id', $mario)->update(['deleted_at' => '2026-03-01 08:00:00']);
        $this->assertSame([], $this->contactos($luis));
    }

    public function testConDosInscripcionesActivasValeLaMasNuevaParaLosDos()
    {
        list($mario, $claseVieja, $luis) = $this->docenteConClase('Luis');
        $fichaNueva = $this->inscribir($luis, $this->anio(), 1, false, 3);
        $rosa = $this->crearPersona('Rosa', 3);
        $claseNueva = $this->curso($fichaNueva, 'Ciencias', ['user_id' => $rosa]);

        $this->assertSame([$claseNueva], array_column($this->contactos($luis), 'clase'));
        $this->assertSame([], $this->contactos($mario, $claseVieja));
        $this->assertSame([$luis], array_column($this->contactos($rosa, $claseNueva), 'alumno'));
    }

    public function testQuienEstaInscritoSoloElAnioSiguienteEsperaAEnero()
    {
        list(, $luis, $ficha) = $this->familia('Luis', $this->anio() + 1);
        $mario = $this->crearPersona('Mario', 3);
        $clase = $this->curso($ficha, 'Lectura', ['user_id' => $mario]);

        $this->assertSame([], $this->contactos($luis));
        $this->noAbre($luis, ['clase' => $clase], 404, 'clase_no_encontrada');
        $this->pedir($mario, "chats/contactos?clase=$clase");
        $this->comprobarError(404, 'clase_no_encontrada');
        $this->noAbre($mario, ['clase' => $clase, 'alumno' => $luis], 404, 'clase_no_encontrada');
    }

    public function testDeberNoQuitaElContacto()
    {
        list(, $clase, $luis, $ficha) = $this->docenteConClase('Luis');
        $this->cobrar($ficha, $this->dia('-40 days'));

        $this->assertCount(1, $this->contactos($luis));
        $this->abrir($luis, ['clase' => $clase]);
    }

    public function testUnaFilaDeNotasRepetidaNoRepiteElContacto()
    {
        list($mario, $clase, $luis, $ficha) = $this->docenteConClase('Luis');
        DB::table('notas')->insert([
            'ficha_inscripcion_id' => $ficha, 'docente_curso_id' => $clase, 'finalizar_ingreso_recuperaciones' => 0,
        ]);

        $this->assertCount(1, $this->contactos($luis));
        $this->assertCount(1, $this->contactos($mario, $clase));
    }

    public function testNadieEntraEnLoAjeno()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $fichaDeOtra = $this->inscribir($this->crearPersona('Otra', 5), $this->anio(), 1, false, 3);
        $otra = DB::table('ficha_inscripciones')->where('id', $fichaDeOtra)->value('estudiante_id');
        $rosa = $this->crearPersona('Rosa', 3);
        $claseAjena = $this->curso($fichaDeOtra, 'Lectura', ['user_id' => $rosa]);

        foreach ([$claseAjena, 999999999] as $claseQueNoEsSuya) {
            $this->noAbre($luis, ['clase' => $claseQueNoEsSuya], 404, 'clase_no_encontrada');
            $this->noAbre($mario, ['clase' => $claseQueNoEsSuya, 'alumno' => $otra], 404, 'clase_no_encontrada');
            $this->pedir($mario, "chats/contactos?clase=$claseQueNoEsSuya");
            $this->comprobarError(404, 'clase_no_encontrada');
        }
        foreach ([$otra, 999999999, $mario] as $noEsSuAlumno) {
            $this->noAbre($mario, ['clase' => $clase, 'alumno' => $noEsSuAlumno], 404, 'alumno_no_encontrado');
        }
        $this->assertSame(0, DB::table('chat_conversaciones')->count());
    }

    public function testAbrirDosVecesDaLaMismaParaLosDos()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');

        $id = $this->abrir($luis, ['clase' => $clase], 201);

        $this->assertSame($id, $this->abrir($luis, ['clase' => $clase], 200));
        $this->assertSame($id, $this->abrir($mario, ['clase' => $clase, 'alumno' => $luis], 200));
        $this->assertSame(1, DB::table('chat_conversaciones')->count());
        $participantes = DB::table('chat_participantes')->where('conversacion_id', $id)->get();
        $this->assertCount(2, $participantes);
        foreach ($participantes as $participante) {
            $this->assertSame([0, 0, 0, null], [
                (int) $participante->ultimo_id, (int) $participante->leido_hasta, (int) $participante->sin_leer,
                $participante->avisar_desde,
            ]);
        }
    }

    /** El otro la crea entre la consulta de contactos y el guardado. */
    public function testSiElOtroLaAbrioEnElMedioDaLaMisma()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $contacto = app(App\Movil\Nucleo\Chat\Contactos::class)->buscar($clase, $luis, $this->anio());
        $id = $this->abrir($mario, ['clase' => $clase, 'alumno' => $luis], 201);

        $abierta = app(App\Movil\Nucleo\Chat\Conversaciones::class)->abrir($contacto, new DateTimeImmutable());

        $this->assertSame(['id' => $id, 'nueva' => false], $abierta);
        $this->assertSame(2, DB::table('chat_participantes')->count());
    }

    public function testConOtroDocenteEsOtraYLaAnteriorNoCambia()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $primera = $this->abrir($luis, ['clase' => $clase], 201);
        $antes = DB::table('chat_conversaciones')->where('id', $primera)->first();
        $rosa = $this->crearPersona('Rosa', 3);
        DB::table('docente_cursos')->where('id', $clase)->update(['user_id' => $rosa]);

        $this->assertNull($this->contactos($luis)[0]['chat']);
        $segunda = $this->abrir($luis, ['clase' => $clase], 201);

        $this->assertNotSame($primera, $segunda);
        $this->assertEquals($antes, DB::table('chat_conversaciones')->where('id', $primera)->first());
        $this->assertSame($segunda, $this->contactos($rosa, $clase)[0]['chat']);
        $this->noAbre($mario, ['clase' => $clase, 'alumno' => $luis], 404, 'clase_no_encontrada');
    }

    public function testElAlumnoSiempreAbreASuNombre()
    {
        list(, $clase, $luis) = $this->docenteConClase('Luis');
        $beto = $this->companero($clase, $luis, 'Beto');

        $id = $this->abrir($luis, ['clase' => $clase, 'alumno' => $beto], 201);

        $this->assertEquals([$luis], DB::table('chat_conversaciones')->pluck('alumno_id')->all());
        $this->assertSame($id, $this->contactos($luis)[0]['chat']);
        $this->assertNull($this->contactos($beto)[0]['chat']);
    }

    public function testUnPedidoMalHechoNoSeAcepta()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');

        foreach ([[], ['clase' => "$clase"], ['clase' => 0], ['clase' => null], ['clase' => [$clase]]] as $malo) {
            $this->noAbre($luis, $malo, 422, 'datos_invalidos');
            $this->assertSame('clase', $this->cuerpo()['error']['campo']);
        }
        foreach ([['clase' => $clase], ['clase' => $clase, 'alumno' => "$luis"]] as $malo) {
            $this->noAbre($mario, $malo, 422, 'datos_invalidos');
            $this->assertSame('alumno', $this->cuerpo()['error']['campo']);
        }
        foreach (['', '?clase=', '?clase=abc', '?clase=-1', "?clase[]=$clase"] as $consulta) {
            $this->pedir($mario, "chats/contactos$consulta");
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testElEncargadoNoTieneChat()
    {
        list($encargado, , $ficha) = $this->familia('Luis');
        $clase = $this->curso($ficha, 'Lectura', ['user_id' => $this->crearPersona('Mario', 3)]);

        $this->pedir($encargado, 'chats/contactos');
        $this->comprobarError(403, 'sin_permiso');
        $this->noAbre($encargado, ['clase' => $clase], 403, 'sin_permiso');
    }

    public function testApagadoContestaLoMismoATodosSinConsultarSusTablas()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $encargado = $this->crearPersona('Encargado', 6);
        config(['movil.chat' => false]);
        DB::enableQueryLog();

        foreach ([$mario, $luis, $encargado] as $quien) {
            $this->pedir($quien, "chats/contactos?clase=$clase");
            $this->comprobarError(404, 'chat_apagado');
            $this->noAbre($quien, ['clase' => $clase, 'alumno' => $luis], 404, 'chat_apagado');
        }

        $this->assertNotContains('chat_', implode("\n", array_column(DB::getQueryLog(), 'query')));
    }

    public function testSinSesionNoContesta()
    {
        $this->json('GET', '/mobile/v2/chats/contactos');
        $this->comprobarError(401, 'sesion_invalida');
        $this->json('POST', '/mobile/v2/chats', ['clase' => 1]);
        $this->comprobarError(401, 'sesion_invalida');
    }

    private function contactos($usuarioId, $clase = null)
    {
        $this->pedir($usuarioId, 'chats/contactos' . ($clase === null ? '' : "?clase=$clase"));
        $this->assertResponseStatus(200);

        return $this->cuerpo()['contactos'];
    }

    private function mandar($usuarioId, array $pedido)
    {
        $this->json('POST', '/mobile/v2/chats', $pedido, ['Authorization' => 'Bearer ' . $this->token($usuarioId)]);
    }

    private function abrir($usuarioId, array $pedido, $estado = 201)
    {
        $this->mandar($usuarioId, $pedido);
        $this->assertResponseStatus($estado);

        return $this->cuerpo()['id'];
    }

    private function noAbre($usuarioId, array $pedido, $estado, $codigo)
    {
        $this->mandar($usuarioId, $pedido);
        $this->comprobarError($estado, $codigo);
    }

    /** Otro alumno en la misma sección y con el mismo curso. */
    private function companero($claseId, $alumnoId, $nombre)
    {
        $id = $this->alumnoEn($this->fichaDe($alumnoId), $nombre);
        $this->ponerNotas($this->fichaDe($id), $claseId, []);

        return $id;
    }
}
