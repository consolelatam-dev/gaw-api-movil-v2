<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';
require_once __DIR__ . '/ClasesDePrueba.php';

/** Reglas 13 a 27 de la etapa 6: el docente carga y corrige las notas de una unidad. */
class CargarNotasTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testGuardaSoloEsaUnidadYRespondeLaClaseComoQuedo()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->ponerNotas($ficha, $clase, [70, null, 50]);
        $beto = $this->alumnoEn($ficha, 'Beto');
        $this->ponerNotas($this->fichaDe($beto), $clase, [80, 60]);

        $this->cargar($mario, $clase, 2, [
            ['alumno' => $ana, 'nota' => 85, 'nota_anterior' => null],
            // Regla 18: null borra la nota
            ['alumno' => $beto, 'nota' => null, 'nota_anterior' => 60],
        ]);

        $this->assertResponseStatus(200);
        $cuerpo = $this->cuerpo();
        $this->assertFalse($cuerpo['cerrada']);
        $this->assertSame([70, 85, 50, null], $cuerpo['alumnos'][0]['notas']);
        $this->assertSame(68, $cuerpo['alumnos'][0]['promedio']);
        $this->assertSame([80, null, null, null], $cuerpo['alumnos'][1]['notas']);
        $this->assertSame([70, 85, 50, null], $this->notasEnLaBase($ficha, $clase));
        $this->assertSame([80, null, null, null], $this->notasEnLaBase($this->fichaDe($beto), $clase));
    }

    public function testLoQueResponseEsLoMismoQueSeLeeDespues()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->alumnoEn($ficha, 'Beto');

        $this->cargar($mario, $clase, 1, [['alumno' => $ana, 'nota' => 90]]);
        $guardado = $this->cuerpo();
        $this->pedir($mario, "docente/clases/$clase/notas");

        $this->assertSame($this->cuerpo(), $guardado);
    }

    public function testAQuienNoTieneFilaSeLeCrea()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        $sinFila = $this->alumnoEn($ficha, 'Sin fila');

        $this->cargar($mario, $clase, 3, [['alumno' => $sinFila, 'nota' => 0]]);

        $this->assertResponseStatus(200);
        $fila = DB::table('notas')->where('ficha_inscripcion_id', $this->fichaDe($sinFila))->first();
        $this->assertSame([null, null, 0, null], [$fila->nota1, $fila->nota2, $fila->nota3, $fila->nota4]);
        $this->assertEquals($clase, $fila->docente_curso_id);
        $this->assertEquals(0, $fila->finalizar_ingreso_bimestres);
        $this->assertNotNull($fila->created_at);
    }

    /** Regla 15: sin orden, pero solo las unidades que tiene el grado. */
    public function testCualquierUnidadDelGrado()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase('Ana', 3);

        $this->cargar($mario, $clase, 3, [['alumno' => $ana, 'nota' => 75]]);
        $this->assertResponseStatus(200);
        $this->assertSame([null, null, 75], $this->cuerpo()['alumnos'][0]['notas']);

        foreach ([0, 4, 5] as $unidad) {
            $this->cargar($mario, $clase, $unidad, [['alumno' => $ana, 'nota' => 75]]);
            $this->comprobarError(404, 'unidad_no_encontrada');
        }
        $this->assertSame([null, null, 75, null], $this->notasEnLaBase($ficha, $clase));
    }

    /** Regla 14: como la web, cerrada si todas las filas de los activos lo están. Los retirados no cuentan. */
    public function testConLaClaseCerradaNoSeCambiaNada()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->ponerNotas($ficha, $clase, [70, 70, 70, 70]);
        $retirado = $this->crearPersona('Retirado', 5);
        $this->ponerNotas($this->inscribir($retirado, $this->anio(), 2), $clase, [70]);
        DB::table('notas')->where(['ficha_inscripcion_id' => $ficha])->update(['finalizar_ingreso_bimestres' => 1]);
        $sinFila = $this->alumnoEn($ficha, 'Sin fila');

        $this->pedir($mario, "docente/clases/$clase/notas");
        $this->assertTrue($this->cuerpo()['cerrada']);

        foreach ([$ana, $sinFila] as $alumno) {
            $this->cargar($mario, $clase, 1, [['alumno' => $alumno, 'nota' => 99, 'nota_anterior' => null]]);
            $this->comprobarError(409, 'notas_cerradas');
        }
        $this->assertSame([70, 70, 70, 70], $this->notasEnLaBase($ficha, $clase));
        $this->assertFalse(DB::table('notas')->where('ficha_inscripcion_id', $this->fichaDe($sinFila))->exists());
    }

    /** Revisión 1, regla 1: con un inscrito nuevo la clase vuelve a estar abierta, pero solo para esa persona. */
    public function testLoFinalizadoNoSeCambiaAunqueEntreAlguienNuevo()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->ponerNotas($ficha, $clase, [70, 70, 70, 70]);
        DB::table('notas')->where('ficha_inscripcion_id', $ficha)->update(['finalizar_ingreso_bimestres' => 1]);
        $dora = $this->alumnoEn($ficha, 'Dora');
        $this->ponerNotas($this->fichaDe($dora), $clase, [null, null, null, null]);

        $this->pedir($mario, "docente/clases/$clase/notas");
        $this->assertFalse($this->cuerpo()['cerrada']);
        $this->assertSame([true, false], array_column($this->cuerpo()['alumnos'], 'cerrada'));

        $deDora = ['alumno' => $dora, 'nota' => 80];
        $this->cargar($mario, $clase, 1, [['alumno' => $ana, 'nota' => 99, 'nota_anterior' => 70], $deDora]);
        $this->comprobarError(409, 'notas_cerradas');
        $this->assertSame([70, 70, 70, 70], $this->notasEnLaBase($ficha, $clase));
        $this->assertSame([null, null, null, null], $this->notasEnLaBase($this->fichaDe($dora), $clase), 'Todo o nada');

        $this->cargar($mario, $clase, 1, [$deDora]);
        $this->assertResponseStatus(200);
        $this->assertSame([80, null, null, null], $this->notasEnLaBase($this->fichaDe($dora), $clase));
    }

    public function testUnaClaseSinFilasNoEstaCerrada()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        DB::table('notas')->where('ficha_inscripcion_id', $ficha)->delete();

        $this->pedir($mario, "docente/clases/$clase/notas");

        $this->assertFalse($this->cuerpo()['cerrada']);
    }

    /** Regla 21: si alguna cambió, no se guarda ninguna, y se dice cuáles y cómo quedaron. */
    public function testSiAlgunaCambioNoSeGuardaNinguna()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->ponerNotas($ficha, $clase, [70]);
        $beto = $this->alumnoEn($ficha, 'Beto');
        $this->ponerNotas($this->fichaDe($beto), $clase, [null]);
        $ciro = $this->alumnoEn($ficha, 'Ciro');
        $this->ponerNotas($this->fichaDe($ciro), $clase, [40]);

        $this->cargar($mario, $clase, 1, [
            ['alumno' => $ana, 'nota' => 80, 'nota_anterior' => null],
            ['alumno' => $beto, 'nota' => 90, 'nota_anterior' => null],
            ['alumno' => $ciro, 'nota' => 95, 'nota_anterior' => 60],
        ]);

        $this->comprobarError(409, 'nota_cambiada');
        $this->assertSame([
            ['alumno' => $ana, 'nota_actual' => 70],
            ['alumno' => $ciro, 'nota_actual' => 40],
        ], $this->cuerpo()['error']['cambiadas']);
        $this->assertSame([null, null, null, null], $this->notasEnLaBase($this->fichaDe($beto), $clase));
    }

    /** Un reintento después de un corte manda lo mismo: ya está puesta, no es un choque. */
    public function testMandarLaNotaQueYaTieneNoEsUnChoque()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $this->ponerNotas($ficha, $clase, [70]);
        $antes = DB::table('notas')->where('ficha_inscripcion_id', $ficha)->value('updated_at');

        $this->cargar($mario, $clase, 1, [['alumno' => $ana, 'nota' => 70, 'nota_anterior' => null]]);

        $this->assertResponseStatus(200);
        $this->assertSame($antes, DB::table('notas')->where('ficha_inscripcion_id', $ficha)->value('updated_at'));
    }

    /** Regla 17. */
    public function testNotasInvalidas()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        foreach ([101, -1, 85.5, '85', true] as $nota) {
            $this->cargar($mario, $clase, 1, [['alumno' => $ana, 'nota' => $nota]]);
            $this->comprobarError(422, 'nota_invalida');
            $this->assertSame($ana, $this->cuerpo()['error']['alumno']);
            $this->assertSame('nota', $this->cuerpo()['error']['campo']);
        }
        $this->cargar($mario, $clase, 1, [['alumno' => $ana]]);
        $this->comprobarError(422, 'nota_invalida');

        $malos = [
            'notas' => [],
            'alumno' => [['alumno' => $ana, 'nota' => 1], ['alumno' => $ana, 'nota' => 2]],
            'nota_anterior' => [['alumno' => $ana, 'nota' => 1, 'nota_anterior' => '70']],
        ];
        foreach ($malos as $campo => $notas) {
            $this->cargar($mario, $clase, 1, $notas);
            $this->comprobarError(422, 'datos_invalidos');
            $this->assertSame($campo, $this->cuerpo()['error']['campo']);
        }
        $this->cargar($mario, $clase, 1, ['notas' => 'no es lista']);
        $this->comprobarError(422, 'datos_invalidos');
        $this->assertSame([null, null, null, null], $this->notasEnLaBase($ficha, $clase));
    }

    /** Regla 19: el retirado, el de otra sección o uno que no existe. Y no se guarda nada de los demás. */
    public function testSoloAlumnosActivosDeLaClase()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase();
        $retirado = $this->crearPersona('Retirado', 5);
        $this->ponerNotas($this->inscribir($retirado, $this->anio(), 2), $clase, [70]);
        list(, $deOtraSeccion) = $this->familia('Eva', null, 3);

        foreach ([$retirado, $deOtraSeccion, 999999999] as $otro) {
            $this->cargar($mario, $clase, 1, [['alumno' => $ana, 'nota' => 80], ['alumno' => $otro, 'nota' => 80]]);
            $this->comprobarError(404, 'alumno_no_encontrado');
            $this->assertSame($otro, $this->cuerpo()['error']['alumno']);
        }
        $this->assertSame([null, null, null, null], $this->notasEnLaBase($ficha, $clase));
    }

    /** Regla 13. */
    public function testLaClaseAjenaRespondeIgualQueLaQueNoExiste()
    {
        list($mario, $propia, $ana, $ficha) = $this->docenteConClase();
        $this->cargar($mario, 999999999, 1, [['alumno' => $ana, 'nota' => 80]]);
        $this->comprobarError(404, 'clase_no_encontrada');
        $noExiste = $this->response->getContent();

        $rosa = $this->crearPersona('Rosa', 3);
        $deRosa = $this->curso($ficha, 'Lectura', ['user_id' => $rosa]);
        $desactivada = $this->curso($ficha, 'Desactivado', ['user_id' => $mario, 'estado' => 0]);
        foreach ([$deRosa, $desactivada] as $otra) {
            $this->cargar($mario, $otra, 1, [['alumno' => $ana, 'nota' => 80]]);
            $this->assertResponseStatus(404);
            $this->assertEquals($noExiste, $this->response->getContent());
        }
        $this->assertSame([null, null, null, null], $this->notasEnLaBase($ficha, $deRosa));
    }

    public function testSoloElDocente()
    {
        list(, $clase, $ana) = $this->docenteConClase();
        $encargado = $this->crearPersona('Encargado', 6);
        $notas = ['notas' => [['alumno' => $ana, 'nota' => 80]]];

        $this->json('PUT', "/mobile/v2/docente/clases/$clase/notas/1", $notas);
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([$ana, $encargado] as $otro) {
            $this->cargar($otro, $clase, 1, $notas['notas']);
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    /** 30 alumnos, la mitad sin fila: las consultas no crecen con la clase. */
    public function testNoUsaMasDeCincoConsultas()
    {
        list($mario, $clase, , $ficha) = $this->docenteConClase();
        $notas = [];
        for ($i = 0; $i < 30; $i++) {
            $alumno = $this->alumnoEn($ficha, "Alumno $i");
            if ($i % 2) {
                $this->ponerNotas($this->fichaDe($alumno), $clase, [70]);
            }
            $notas[] = ['alumno' => $alumno, 'nota' => 90, 'nota_anterior' => $i % 2 ? 70 : null];
        }
        $token = $this->token($mario);
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->json('PUT', "/mobile/v2/docente/clases/$clase/notas/1", ['notas' => $notas], ['Authorization' => "Bearer $token"]);

        $this->assertResponseStatus(200);
        $this->assertLessThanOrEqual(5, count(DB::getQueryLog()));
        $this->assertSame(30, DB::table('notas')->where(['docente_curso_id' => $clase, 'nota1' => 90])->count());
    }

    private function cargar($usuarioId, $clase, $unidad, array $notas)
    {
        $this->json('PUT', "/mobile/v2/docente/clases/$clase/notas/$unidad", ['notas' => $notas], [
            'Authorization' => 'Bearer ' . $this->token($usuarioId),
        ]);
    }

    private function notasEnLaBase($fichaId, $claseId)
    {
        $fila = DB::table('notas')->where(['ficha_inscripcion_id' => $fichaId, 'docente_curso_id' => $claseId])->first();

        return $fila ? [$fila->nota1, $fila->nota2, $fila->nota3, $fila->nota4] : [null, null, null, null];
    }
}
