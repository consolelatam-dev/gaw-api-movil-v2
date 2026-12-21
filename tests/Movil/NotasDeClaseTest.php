<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 1 a 11 de la etapa 6: el docente ve las notas de una clase suya. */
class NotasDeClaseTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testCadaAlumnoConSusNotasYSuPromedio()
    {
        list($mario, $clase, $ana, $fichaDeAna) = $this->docenteConClase('Ana', 3);
        $this->ponerNotas($fichaDeAna, $clase, [80, 0, null, 99]);
        $beto = $this->alumnoEn($fichaDeAna, 'Beto ');
        $this->ponerNotas($this->fichaDe($beto), $clase, [59, 60, null]);
        $ciro = $this->alumnoEn($fichaDeAna, 'Ciro');
        $this->ponerNotas($this->fichaDe($ciro), $clase, [null, null, null]);

        $this->pedir($mario, "docente/clases/$clase/notas");

        $this->assertResponseStatus(200);
        $this->assertSame([
            'clase' => $clase, 'ciclo' => $this->anio(), 'curso' => 'Lectura', 'grado' => 'Tercero A', 'unidades' => 3,
            'alumnos' => [
                // Un 0 cargado cuenta; la cuarta unidad no existe en un grado de 3
                ['id' => $ana, 'nombres' => 'Ana', 'apellidos' => 'Pérez', 'notas' => [80, 0, null], 'promedio' => 40],
                ['id' => $beto, 'nombres' => 'Beto', 'apellidos' => 'Pérez', 'notas' => [59, 60, null], 'promedio' => 60],
                ['id' => $ciro, 'nombres' => 'Ciro', 'apellidos' => 'Pérez', 'notas' => [null, null, null], 'promedio' => null],
            ],
        ], $this->cuerpo());
    }

    public function testLaListaDeCursosDiceLaClase()
    {
        list($mario, $clase) = $this->docenteConClase();

        $this->pedir($mario, 'docente/cursos');

        $this->assertSame($clase, $this->cuerpo()['grados'][0]['cursos'][0]['clase']);
    }

    public function testSoloLosActivosYSinBloqueoPorDeuda()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->cobrar($ficha, $this->dia('-10 days'));
        $retirado = $this->crearPersona('Retirado', 5);
        $this->ponerNotas($this->inscribir($retirado, $this->anio(), 2), $clase, [70]);
        $borrado = $this->crearPersona('Borrado', 5);
        $fichaBorrada = $this->inscribir($borrado, $this->anio());
        DB::table('ficha_inscripciones')->where('id', $fichaBorrada)->update(['deleted_at' => '2026-01-01 00:00:00']);
        $this->ponerNotas($fichaBorrada, $clase, [70]);
        $sinFila = $this->alumnoEn($ficha, 'Sin fila');

        $this->pedir($mario, "docente/clases/$clase/notas");

        $this->assertResponseStatus(200);
        $alumnos = $this->cuerpo()['alumnos'];
        $this->assertEquals([$ana, $sinFila], array_column($alumnos, 'id'));
        $this->assertSame([null, null, null, null], $alumnos[1]['notas']);
    }

    public function testConDosInscripcionesSaleUnaVezConSusNotas()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->ponerNotas($ficha, $clase, [90]);
        $this->inscribir($ana, $this->anio());

        $this->pedir($mario, "docente/clases/$clase/notas");

        $alumnos = $this->cuerpo()['alumnos'];
        $this->assertCount(1, $alumnos);
        $this->assertSame([90, null, null, null], $alumnos[0]['notas']);
    }

    public function testLaFilaBorradaNoCuenta()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        $this->ponerNotas($ficha, $clase, [90]);
        DB::table('notas')->where('ficha_inscripcion_id', $ficha)->update(['deleted_at' => '2026-01-01 00:00:00']);

        $this->pedir($mario, "docente/clases/$clase/notas");

        $this->assertSame([null, null, null, null], $this->cuerpo()['alumnos'][0]['notas']);
    }

    public function testLaClaseAjenaRespondeIgualQueLaQueNoExiste()
    {
        list($mario, $propia, , $ficha) = $this->docenteConClase();
        $this->pedir($mario, 'docente/clases/999999999/notas');
        $this->comprobarError(404, 'clase_no_encontrada');
        $noExiste = $this->response->getContent();

        $rosa = $this->crearPersona('Rosa', 3);
        $otras = [
            // Misma sección y misma materia que una suya, pero de otro docente (S-09)
            $this->curso($ficha, 'Lectura', ['user_id' => $rosa]),
            $this->curso($ficha, 'Desactivado', ['user_id' => $mario, 'estado' => 0]),
            $this->curso($ficha, 'Borrado', ['user_id' => $mario, 'deleted_at' => '2026-01-01 00:00:00']),
            $this->curso($this->familia('Eva', $this->anio() - 1)[2], 'Viejo', ['user_id' => $mario]),
        ];
        foreach ($otras as $otra) {
            $this->pedir($mario, "docente/clases/$otra/notas");
            $this->assertResponseStatus(404);
            $this->assertEquals($noExiste, $this->response->getContent());
        }

        $this->pedir($rosa, "docente/clases/{$otras[0]}/notas");
        $this->assertResponseStatus(200);
        $this->pedir($mario, "docente/clases/$propia/notas");
        $this->assertResponseStatus(200);
    }

    public function testSoloElDocenteEntra()
    {
        list(, $clase, $ana) = $this->docenteConClase();
        $encargado = $this->crearPersona('Encargado', 6);

        $this->json('GET', "/mobile/v2/docente/clases/$clase/notas");
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([$ana, $encargado] as $otro) {
            $this->pedir($otro, "docente/clases/$clase/notas");
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    public function testNoUsaMasDeCincoConsultas()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        for ($i = 0; $i < 30; $i++) {
            $this->ponerNotas($this->fichaDe($this->alumnoEn($ficha, "Alumno $i")), $clase, [70, 80]);
        }
        $token = $this->token($mario);
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->json('GET', "/mobile/v2/docente/clases/$clase/notas", [], ['Authorization' => "Bearer $token"]);

        $this->assertResponseStatus(200);
        $this->assertLessThanOrEqual(5, count(DB::getQueryLog()));
    }

    /** @return array [id del docente, id de la clase, id del alumno, id de su inscripción] */
    private function docenteConClase($alumno = 'Ana', $unidades = 4)
    {
        $docente = $this->crearPersona('Mario', 3);
        list(, $alumnoId, $ficha) = $this->familia($alumno, null, $unidades);

        return [$docente, $this->curso($ficha, 'Lectura', ['user_id' => $docente]), $alumnoId, $ficha];
    }

    /** Un alumno más en la misma sección que la inscripción dada, todavía sin fila de notas. */
    private function alumnoEn($fichaId, $nombre)
    {
        $id = $this->crearPersona($nombre, 5);
        DB::table('ficha_inscripciones')->insert([
            'estudiante_id' => $id, 'user_id' => $id, 'ciclo_grado_id' => $this->seccionDe($fichaId), 'estado' => 1,
        ]);

        return $id;
    }

    private function fichaDe($alumnoId)
    {
        return DB::table('ficha_inscripciones')->where('estudiante_id', $alumnoId)->value('id');
    }

    /** Crea la fila si no existe; la que crea curso() viene vacía. */
    private function ponerNotas($fichaId, $claseId, array $notas)
    {
        $columnas = [];
        foreach (array_values($notas) as $i => $nota) {
            $columnas['nota' . ($i + 1)] = $nota;
        }
        $donde = ['ficha_inscripcion_id' => $fichaId, 'docente_curso_id' => $claseId, 'deleted_at' => null];
        if (DB::table('notas')->where($donde)->exists()) {
            DB::table('notas')->where($donde)->update($columnas);
        } else {
            DB::table('notas')->insert($columnas + $donde + ['finalizar_ingreso_recuperaciones' => 0]);
        }
    }
}
