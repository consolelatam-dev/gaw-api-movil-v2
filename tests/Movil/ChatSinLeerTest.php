<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/ClasesDePrueba.php';
require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

class ChatSinLeerTest extends TestCase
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

    public function testCuentaConversacionesYNoMensajes()
    {
        list($mario, $clase, $luis, $ficha) = $this->docenteConClase('Luis');
        $marta = $this->alumnoEn($ficha, 'Marta');
        $beto = $this->alumnoEn($ficha, 'Beto');
        $this->conversacion($clase, $luis, $mario, 0, 5);
        $this->conversacion($clase, $marta, $mario, 0, 1);
        $this->conversacion($clase, $beto, $mario, 0, 0);

        $this->comprobar($mario, true, 2);
    }

    public function testCadaUnoRecibeSoloLoSuyo()
    {
        list($mario, $clase, $luis, $ficha) = $this->docenteConClase('Luis');
        $marta = $this->alumnoEn($ficha, 'Marta');
        $this->conversacion($clase, $luis, $mario, 3, 0);
        $this->conversacion($clase, $marta, $mario, 0, 2);

        $this->comprobar($luis, true, 1);
        $this->comprobar($marta, true, 0);
        $this->comprobar($mario, true, 1);
    }

    public function testCuentaLasDeSoloLectura()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $this->conversacion($clase, $luis, $mario, 1, 0);
        DB::table('docente_cursos')->where('id', $clase)->update(['estado' => 0, 'user_id' => $this->crearPersona('Otro', 3)]);

        $this->comprobar($luis, true, 1);
    }

    public function testSinConversacionesContestaCero()
    {
        $this->comprobar($this->crearPersona('Luis', 5), true, 0);
        $this->comprobar($this->crearPersona('Mario', 3), true, 0);
    }

    public function testElEncargadoNoTieneChatAunqueEsteEncendido()
    {
        list($encargado) = $this->familia('Luis');

        $this->comprobar($encargado, false, 0);
    }

    public function testApagadoNadieTieneChatYNoSeConsultanSusTablas()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $this->conversacion($clase, $luis, $mario, 1, 1);
        config(['movil.chat' => false]);
        DB::enableQueryLog();

        $this->comprobar($luis, false, 0);
        $this->comprobar($mario, false, 0);

        $consultas = implode("\n", array_column(DB::getQueryLog(), 'query'));
        $this->assertContains('sesiones_movil', $consultas);
        $this->assertNotContains('chat_', $consultas);
    }

    public function testApagarYEncenderConservaLoQueHabia()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $this->conversacion($clase, $luis, $mario, 1, 0);

        config(['movil.chat' => false]);
        $this->comprobar($luis, false, 0);
        config(['movil.chat' => true]);
        $this->comprobar($luis, true, 1);
    }

    public function testPreguntarNoMarcaNadaComoLeido()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');
        $conversacion = $this->conversacion($clase, $luis, $mario, 4, 0);
        $antes = $this->participantes($conversacion);

        $this->comprobar($luis, true, 1);
        $this->comprobar($luis, true, 1);

        $this->assertEquals($antes, $this->participantes($conversacion));
    }

    public function testSinSesionNoContesta()
    {
        $this->json('GET', '/mobile/v2/chats/sin-leer');

        $this->comprobarError(401, 'sesion_invalida');
    }

    /** Como en un servidor: el valor llega del .env como texto. */
    public function testSoloLoEnciendeUnSi()
    {
        $anterior = getenv('MOVIL_CHAT');
        try {
            foreach (['' => false, 'false' => false, '0' => false, 'quizás' => false, 'true' => true, '1' => true] as $valor => $esperado) {
                putenv("MOVIL_CHAT=$valor");
                $configuracion = require base_path('config/movil.php');
                $this->assertSame($esperado, $configuracion['chat'], "MOVIL_CHAT=$valor");
            }
        } finally {
            putenv($anterior === false ? 'MOVIL_CHAT' : "MOVIL_CHAT=$anterior");
        }
    }

    private function comprobar($usuarioId, $activo, $sinLeer)
    {
        $this->pedir($usuarioId, 'chats/sin-leer');
        $this->assertResponseStatus(200);
        $this->assertSame(['activo' => $activo, 'sin_leer' => $sinLeer], $this->cuerpo());
    }

    private function conversacion($claseId, $alumnoId, $docenteId, $sinLeerDelAlumno, $sinLeerDelDocente)
    {
        $id = DB::table('chat_conversaciones')->insertGetId([
            'docente_curso_id' => $claseId, 'alumno_id' => $alumnoId, 'docente_id' => $docenteId,
            'creada_en' => '2026-12-20 10:00:00',
        ]);
        DB::table('chat_participantes')->insert([
            ['conversacion_id' => $id, 'user_id' => $alumnoId, 'sin_leer' => $sinLeerDelAlumno],
            ['conversacion_id' => $id, 'user_id' => $docenteId, 'sin_leer' => $sinLeerDelDocente],
        ]);

        return $id;
    }

    private function participantes($conversacionId)
    {
        return DB::table('chat_participantes')->where('conversacion_id', $conversacionId)->orderBy('user_id')->get();
    }
}
