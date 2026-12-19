<?php

use App\Movil\Nucleo\Notas\VerNotas;
use App\Movil\Nucleo\Sesiones\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;

/** Reglas 1 a 13 de la etapa 2: quién ve qué notas, y cuándo se bloquean. */
class NotasTest extends TestCase
{
    use DatabaseTransactions;

    private $secciones = [];

    protected function setUp()
    {
        parent::setUp();
        if (DB::connection()->getDatabaseName() !== 'gam_pruebas') {
            $this->fail('Estas pruebas solo corren en gam_pruebas. Usa backend/probar.sh');
        }
    }

    public function testElEncargadoVeLasNotasDeSuHijo()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $this->calificar($ficha, 'Matemática', [58, 61, null, null]);
        $this->calificar($ficha, 'Lectura', [0, null, null, null]);

        $this->pedir($marta, 'alumnos');
        $this->assertResponseStatus(200);
        $this->assertEquals(
            ['alumnos' => [['id' => $ana, 'nombres' => 'Ana', 'apellidos' => 'Pérez']]],
            $this->cuerpo()
        );

        $this->pedir($marta, "alumnos/$ana/notas");
        $this->assertResponseStatus(200);
        $this->assertSame([
            'ciclo' => $this->anio(),
            'grado' => 'Tercero A',
            'unidades' => 4,
            'bloqueadas' => false,
            'cursos' => [
                ['nombre' => 'Lectura', 'notas' => [0, null, null, null], 'promedio' => 0],
                ['nombre' => 'Matemática', 'notas' => [58, 61, null, null], 'promedio' => 60],
            ],
        ], $this->cuerpo());
    }

    public function testElAlumnoVeSoloLasSuyas()
    {
        list(, $ana) = $this->familia();
        list(, $luis) = $this->familia('Luis');

        $this->pedir($ana, 'alumnos');
        $this->assertEquals([$ana], array_column($this->cuerpo()['alumnos'], 'id'));
        $this->pedir($ana, "alumnos/$ana/notas");
        $this->assertResponseStatus(200);
        $this->pedir($ana, "alumnos/$luis/notas");
        $this->comprobarError(404, 'alumno_no_encontrado');
    }

    public function testUnAlumnoAjenoRespondeIgualQueUnoQueNoExiste()
    {
        list($marta) = $this->familia();
        list(, $luis) = $this->familia('Luis');
        $sinMarcar = $this->inscribir($this->crearPersona('Eva', 5), $this->anio(), 1, true);
        $this->vincular($sinMarcar, $marta, ['es_encargado' => 0]);
        $desvinculado = $this->inscribir($this->crearPersona('Leo', 5), $this->anio(), 1, true);
        $this->vincular($desvinculado, $marta, ['deleted_at' => '2026-01-01 00:00:00']);

        $this->pedir($marta, 'alumnos/999999999/notas');
        $this->comprobarError(404, 'alumno_no_encontrado');
        $esperada = $this->response->getContent();
        foreach ([$luis, $sinMarcar, $desvinculado] as $ajeno) {
            $this->pedir($marta, "alumnos/$ajeno/notas");
            $this->assertResponseStatus(404);
            $this->assertEquals($esperada, $this->response->getContent());
        }
    }

    public function testSinSesionNoSeVeNadaYElDocenteNoTienePermiso()
    {
        list(, $ana) = $this->familia();
        $docente = $this->crearPersona('Mario', 3);
        foreach (['alumnos', "alumnos/$ana/notas"] as $ruta) {
            $this->json('GET', "/mobile/v2/$ruta");
            $this->comprobarError(401, 'sesion_invalida');
            $this->pedir($docente, $ruta);
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    public function testSoloAparecenHijosConInscripcionActivaYReciente()
    {
        list($marta, $ana) = $this->familia();
        foreach ([['Retirada', $this->anio(), 2], ['Egresado', $this->anio() - 2, 1]] as list($nombre, $ciclo, $estado)) {
            $id = $this->crearPersona($nombre, 5);
            $this->inscribir($id, $ciclo, $estado);
            $this->vincular($id, $marta);
        }
        $nuevo = $this->crearPersona('Beto', 5);
        $this->inscribir($nuevo, $this->anio() + 1);
        $this->vincular($nuevo, $marta);

        $this->pedir($marta, 'alumnos');
        $this->assertEquals([$ana, $nuevo], array_column($this->cuerpo()['alumnos'], 'id'));

        $this->pedir($marta, "alumnos/$nuevo/notas");
        $this->assertResponseStatus(200);
        $this->assertEquals([$this->anio() + 1, []], [$this->cuerpo()['ciclo'], $this->cuerpo()['cursos']]);
    }

    public function testUnCobroVencidoBloqueaYLasNotasNoViajan()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $this->calificar($ficha, 'Matemática', [88, null, null, null]);
        $this->cobrar($ficha, $this->dia('-1 day'));

        $this->pedir($marta, "alumnos/$ana/notas");

        $this->assertResponseStatus(200);
        $this->assertTrue($this->cuerpo()['bloqueadas']);
        $this->assertSame([], $this->cuerpo()['cursos']);
        $this->assertNotContains('88', $this->response->getContent());
    }

    public function testLoQueNoEstaVencidoNoBloquea()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $this->cobrar($ficha, $this->dia('today'));
        $this->cobrar($ficha, $this->dia('+10 days'));
        $this->cobrar($ficha, null);
        $this->cobrar($ficha, $this->dia('-30 days'), ['estado' => 1]);
        $this->cobrar($ficha, $this->dia('-30 days'), ['monto' => 0]);
        $this->cobrar($ficha, $this->dia('-30 days'), ['deleted_at' => '2026-01-01 00:00:00']);

        $this->pedir($marta, "alumnos/$ana/notas");

        $this->assertFalse($this->cuerpo()['bloqueadas']);
    }

    public function testLaDeudaDeUnHijoNoBloqueaAlHermano()
    {
        list($marta, , $ficha) = $this->familia();
        $this->cobrar($ficha, $this->dia('-1 day'));
        $luis = $this->crearPersona('Luis', 5);
        $this->inscribir($luis, $this->anio());
        $this->vincular($luis, $marta);

        $this->pedir($marta, "alumnos/$luis/notas");

        $this->assertFalse($this->cuerpo()['bloqueadas']);
    }

    public function testEnEneroSiguenLasNotasFinalesHastaQueHayaUnaNueva()
    {
        list($marta, $ana, $nueva) = $this->familia('Ana', 2027);
        $anterior = $this->inscribir($ana, 2026);
        $this->calificar($anterior, 'Lectura', [90, 90, 90, 90]);
        $this->calificar($nueva, 'Lectura', [null, null, null, null]);
        $ver = function ($dia) use ($marta, $ana) {
            $usuario = new Usuario($marta, 'Marta', 'Pérez', 'marta@prueba.local', 6);

            return app(VerNotas::class)->ejecutar($usuario, $ana, new DateTimeImmutable($dia));
        };

        $this->assertEquals(2026, $ver('2026-12-31')['inscripcion']->ciclo);
        $this->assertEquals(2026, $ver('2027-01-15')['inscripcion']->ciclo);

        // Una deuda del ciclo nuevo no bloquea las notas del anterior
        $this->cobrar($nueva, '2027-01-05');
        $this->assertFalse($ver('2027-01-15')['inscripcion']->bloqueada);

        $this->calificar($nueva, 'Matemática', [75, null, null, null]);
        $this->assertEquals(2027, $ver('2027-03-01')['inscripcion']->ciclo);
        $this->assertTrue($ver('2027-03-01')['inscripcion']->bloqueada);
    }

    public function testSoloSalenLasUnidadesDelGradoYLosCursosActivos()
    {
        list($marta, $ana, $ficha) = $this->familia('Ana', null, 3);
        $this->calificar($ficha, 'Lectura', [80, 90, 100, 10]);
        $this->calificar($ficha, 'Cerrado', [50, 50, 50, 50], ['estado' => 0]);

        $this->pedir($marta, "alumnos/$ana/notas");

        $this->assertEquals(3, $this->cuerpo()['unidades']);
        $this->assertEquals(
            [['nombre' => 'Lectura', 'notas' => [80, 90, 100], 'promedio' => 90]],
            $this->cuerpo()['cursos']
        );
    }

    public function testNoUsaMasDeCincoConsultas()
    {
        list($marta, $ana, $ficha) = $this->familia();
        for ($i = 0; $i < 15; $i++) {
            $this->calificar($ficha, "Curso $i", [70, null, null, null]);
            $this->vincular($this->hermano("Hijo$i"), $marta);
        }
        foreach (['alumnos', "alumnos/$ana/notas"] as $ruta) {
            $token = $this->token($marta);
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->json('GET', "/mobile/v2/$ruta", [], ['Authorization' => "Bearer $token"]);
            $this->assertResponseStatus(200);
            $this->assertLessThanOrEqual(5, count(DB::getQueryLog()), $ruta);
        }
    }

    private function hermano($nombre)
    {
        $id = $this->crearPersona($nombre, 5);
        $this->inscribir($id, $this->anio());

        return $id;
    }

    /** @return array [id del encargado, id del alumno, id de la inscripción] */
    private function familia($nombre = 'Ana', $ciclo = null, $unidades = 4)
    {
        $alumno = $this->crearPersona($nombre, 5);
        $encargado = $this->crearPersona("Encargado de $nombre", 6);
        $ficha = $this->inscribir($alumno, $ciclo ?: $this->anio(), 1, false, $unidades);
        $this->vincular($alumno, $encargado);

        return [$encargado, $alumno, $ficha];
    }

    private function anio()
    {
        return (int) date('Y');
    }

    private function dia($cuando)
    {
        return (new DateTimeImmutable($cuando))->format('Y-m-d');
    }

    /** Abre una sesión sin pasar por la contraseña: eso ya lo prueba SesionTest. */
    private function token($usuarioId)
    {
        $token = bin2hex(random_bytes(32));
        DB::table('sesiones_movil')->insert([
            'user_id' => $usuarioId, 'huella' => hash('sha256', $token),
            'vence_en' => $this->dia('+30 days'), 'creada_en' => date('Y-m-d H:i:s'),
        ]);

        return $token;
    }

    private function pedir($usuarioId, $ruta)
    {
        $this->json('GET', "/mobile/v2/$ruta", [], ['Authorization' => 'Bearer ' . $this->token($usuarioId)]);
    }

    private function cuerpo()
    {
        return json_decode($this->response->getContent(), true);
    }

    private function comprobarError($estado, $codigo)
    {
        $this->assertResponseStatus($estado);
        $this->assertEquals($codigo, $this->cuerpo()['error']['codigo']);
    }

    private function seccion($ciclo, $unidades)
    {
        $clave = "$ciclo-$unidades";
        if (!isset($this->secciones[$clave])) {
            $cicloId = DB::table('ciclos')->where('ciclo', $ciclo)->value('id')
                ?: DB::table('ciclos')->insertGetId(['ciclo' => $ciclo, 'activo' => 1]);
            $this->secciones[$clave] = DB::table('ciclo_grados')->insertGetId([
                'ciclo_id' => $cicloId,
                'grado_id' => DB::table('grados')->insertGetId([
                    'nombre' => 'Tercero', 'nivel' => 2, 'cantidad_ingreso_notas' => $unidades,
                ]),
                'seccion_id' => DB::table('secciones')->insertGetId(['letra' => 'A']),
            ]);
        }

        return $this->secciones[$clave];
    }

    private function inscribir($alumnoId, $ciclo, $estado = 1, $devolverAlumno = false, $unidades = 4)
    {
        $ficha = DB::table('ficha_inscripciones')->insertGetId([
            'estudiante_id' => $alumnoId, 'user_id' => $alumnoId,
            'ciclo_grado_id' => $this->seccion($ciclo, $unidades), 'estado' => $estado,
        ]);

        return $devolverAlumno ? $alumnoId : $ficha;
    }

    private function calificar($fichaId, $curso, array $notas, array $cambios = [])
    {
        $seccion = DB::table('ficha_inscripciones')->where('id', $fichaId)->value('ciclo_grado_id');
        $docenteCurso = DB::table('docente_cursos')->insertGetId($cambios + [
            'ciclo_grado_id' => $seccion, 'estado' => 1, 'periodo' => 1,
            'curso_id' => DB::table('cursos')->insertGetId(['nombre' => $curso, 'afecta_promedio' => 1]),
        ]);
        DB::table('notas')->insert([
            'ficha_inscripcion_id' => $fichaId, 'docente_curso_id' => $docenteCurso,
            'nota1' => $notas[0], 'nota2' => $notas[1], 'nota3' => $notas[2], 'nota4' => $notas[3],
            'finalizar_ingreso_recuperaciones' => 0,
        ]);
    }

    private function cobrar($fichaId, $vence, array $cambios = [])
    {
        DB::table('ficha_inscripcion_cargos')->insert($cambios + [
            'ficha_inscripcion_id' => $fichaId, 'monto' => 650, 'estado' => 0, 'fecha_limite_pago' => $vence,
            'frecuencia_aplicada' => 0, 'monto_mora_aplicada' => 0, 'total_mora_atrasada' => 0,
        ]);
    }

    private function vincular($alumnoId, $encargadoId, array $vinculo = [])
    {
        DB::table('user_parents')->insert($vinculo + [
            'user_id' => $alumnoId, 'parent_id' => $encargadoId, 'parentesco' => 2, 'es_encargado' => 1,
            'created_at' => '2026-01-01 00:00:00',
        ]);
    }

    private function crearPersona($nombres, $rol)
    {
        return DB::table('users')->insertGetId([
            'first_name' => $nombres, 'last_name' => 'Pérez', 'role' => $rol,
            'fecha_nacimiento' => '1990-01-01', 'genero' => 0,
        ]);
    }
}
