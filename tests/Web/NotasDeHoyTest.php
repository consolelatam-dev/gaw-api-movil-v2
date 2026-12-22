<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';
require_once __DIR__ . '/SeccionConNotas.php';

/**
 * Pruebas de caracterización (W-06): qué hace HOY el servidor cuando el docente ve, guarda, finaliza y recupera notas.
 * Las que dicen "Defecto" van a cambiar, cada una en la rebanada que indica. Las demás no.
 */
class NotasDeHoyTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use SeccionConNotas;
    use UsuariosDePrueba;

    /** Defecto (W-07): de acá salen los ceros falsos. La pantalla recibe 0 y al guardar la columna lo devuelve. */
    public function testUnaNotaVaciaLlegaALaPantallaComoCero()
    {
        $this->crearSeccionConNotas();

        $ana = $this->verClase('Ciencias')['notas'][0];

        $this->assertSame([55, 61, 0, 0], [$ana['nota1'], $ana['nota2'], $ana['nota3'], $ana['nota4']]);
        $this->assertEquals(29, $ana['promedio']);
    }

    public function testLaClaseTraeSoloALosInscritosPorNombre()
    {
        $this->crearSeccionConNotas();

        $this->assertSame(['Pérez Ana', 'Pérez Beto'], array_column($this->verClase('Lectura')['notas'], 'estudiante'));
    }

    public function testGuardarUnaUnidadNoTocaLasOtrasNiOtraClase()
    {
        $this->crearSeccionConNotas();

        $this->assertTrue($this->guardar('Ciencias', 3, ['Ana' => 90, 'Beto' => 45]));

        $this->assertSame([55, 61, 90, null], $this->notas('Ana', 'Ciencias'));
        $this->assertSame([null, null, 45, null], $this->notas('Beto', 'Ciencias'));
        $this->assertSame([80, 70, 90, 100], $this->notas('Ana', 'Lectura'));
    }

    /** El servidor ya acepta null y la nota queda vacía: es lo que la pantalla tiene que mandar en la W-07. */
    public function testGuardarNullDejaLaNotaVacia()
    {
        $this->crearSeccionConNotas();

        $this->assertTrue($this->guardar('Lectura', 1, ['Ana' => null, 'Beto' => 70]));

        $this->assertNull($this->filaDe('Ana', 'Lectura')->nota1);
        $this->assertSame(70, $this->filaDe('Beto', 'Lectura')->nota1);
    }

    /** Defecto (W-07): un texto vacío da error 500. Al menos no guarda la mitad: se deshace todo. */
    public function testGuardarUnTextoVacioFallaYNoGuardaNinguna()
    {
        $this->crearSeccionConNotas();

        $this->assertFalse($this->guardar('Lectura', 1, ['Ana' => 15, 'Beto' => '']));

        $this->assertResponseStatus(500);
        $this->assertSame(80, $this->filaDe('Ana', 'Lectura')->nota1);
        $this->assertSame(60, $this->filaDe('Beto', 'Lectura')->nota1);
    }

    /** Defecto (W-07): el servidor no revisa el rango. La base guarda enteros y redondea sola. */
    public function testGuardaNotasFueraDeRangoYRedondeaLosDecimales()
    {
        $this->crearSeccionConNotas();

        $this->assertTrue($this->guardar('Lectura', 1, ['Ana' => 150, 'Beto' => -5]));
        $this->assertTrue($this->guardar('Lectura', 2, ['Ana' => 59.5]));

        $this->assertSame(150, $this->filaDe('Ana', 'Lectura')->nota1);
        $this->assertSame(-5, $this->filaDe('Beto', 'Lectura')->nota1);
        $this->assertSame(60, $this->filaDe('Ana', 'Lectura')->nota2);
    }

    /** Defecto (W-07): la pantalla la bloquea, pero el servidor la acepta. */
    public function testGuardaEnUnaClaseYaFinalizada()
    {
        $this->crearSeccionConNotas();
        $this->finalizar('Lectura', ['Ana', 'Beto']);

        $this->assertTrue($this->guardar('Lectura', 1, ['Ana' => 10]));
        $this->assertSame(10, $this->filaDe('Ana', 'Lectura')->nota1);
    }

    /** Una unidad se habilita cuando la anterior no tiene ninguna vacía. */
    public function testQueSePuedeCargarSegunLoQueFalta()
    {
        $this->crearSeccionConNotas();

        $this->assertSame([true, false, false, false, false], $this->permitido('Ciencias'), 'Beto no tiene la unidad 1');
        $this->assertSame([true, true, true, true, true], $this->permitido('Lectura'), 'Completa');

        $this->finalizar('Lectura', ['Ana', 'Beto', 'Carla']);
        $this->assertSame([false, false, false, false, false], $this->permitido('Lectura'), 'Finalizada');
    }

    public function testUnaRetiradaSinNotaNoImpideFinalizar()
    {
        $this->crearSeccionConNotas();
        DB::table('notas')->where('id', $this->filaDe('Carla', 'Lectura')->id)->update(['nota4' => null]);

        $this->assertTrue($this->verClase('Lectura')['can_close_added_notas']);
    }

    public function testUnaInscritaSinNotaImpideFinalizar()
    {
        $this->crearSeccionConNotas();
        DB::table('notas')->where('id', $this->filaDe('Ana', 'Lectura')->id)->update(['nota4' => null]);

        $this->assertFalse($this->verClase('Lectura')['can_close_added_notas']);
    }

    /** Defecto (W-08): exige la nota 4 en un grado que no la tiene. */
    public function testUnGradoDeTresUnidadesNoSePuedeFinalizar()
    {
        $this->crearSeccionConNotas(3);
        DB::table('notas')->where('docente_curso_id', $this->clases['Lectura'])->update(['nota4' => null]);

        $this->assertSame([true, true, true, true, false], $this->permitido('Lectura'));
    }

    /** El promedio se redondea antes de compararlo con 60: 59.5 aprueba. */
    public function testFinalizarCalculaQuienAprobo()
    {
        $this->crearSeccionConNotas();
        $this->ponerNotas($this->fichas['Carla'], $this->clases['Lectura'], [60, 59, 59, 59]);

        $this->assertTrue($this->finalizar('Lectura', ['Ana', 'Beto', 'Carla']));

        $this->assertSame([1, 1], $this->cierre('Ana', 'Lectura'), 'Promedio 85');
        $this->assertSame([1, 1], $this->cierre('Beto', 'Lectura'), 'Promedio 59.5');
        $this->assertSame([0, 1], $this->cierre('Carla', 'Lectura'), 'Promedio 59.25');
        $this->assertSame([80, 70, 90, 100], $this->notas('Ana', 'Lectura'));
    }

    public function testFinalizarDivideEntreLasUnidadesDelGrado()
    {
        $this->crearSeccionConNotas(3);
        $this->ponerNotas($this->fichas['Ana'], $this->clases['Lectura'], [60, 60, 60, null]);

        $this->assertTrue($this->finalizar('Lectura', ['Ana']));

        $this->assertSame([1, 1], $this->cierre('Ana', 'Lectura'));
    }

    /** Defecto (W-08): el servidor no revisa que estén todas. Las vacías cuentan como 0. */
    public function testFinalizaConNotasVacias()
    {
        $this->crearSeccionConNotas();

        $this->assertTrue($this->finalizar('Ciencias', ['Ana']));

        $this->assertSame([0, 1], $this->cierre('Ana', 'Ciencias'));
        $this->assertSame([55, 61, null, null], $this->notas('Ana', 'Ciencias'));
    }

    /** Hasta el mínimo de cursos del grado va a recuperación; con más, pierde el grado. */
    public function testQuienVaARecuperacionYQuienPierdeElGrado()
    {
        $this->crearSeccionConNotas();
        $this->minimoDeCursosAPerder(1);
        $this->finalizar('Ciencias', ['Ana', 'Beto']);
        $this->finalizar('Seminario', ['Beto']);

        $registro = $this->verRecuperacion('Ciencias');

        $this->assertSame(['Pérez Ana'], array_column($registro['recuperacion'], 'estudiante'));
        $this->assertSame(['Pérez Beto'], array_column($registro['perdieron'], 'estudiante'));
    }

    /** Defecto (W-10): guardar también cierra. */
    public function testGuardarUnaRecuperacionLaCierra()
    {
        $this->crearSeccionConNotas();

        $this->assertTrue($this->recuperar(['Ana' => 60, 'Beto' => 59]));

        $ana = $this->filaDe('Ana', 'Ciencias');
        $beto = $this->filaDe('Beto', 'Ciencias');
        $this->assertSame([60, 1, 1], [$ana->nota_recuperacion, $ana->resultado_recuperacion, $ana->finalizar_ingreso_recuperaciones]);
        $this->assertSame([59, 0, 1], [$beto->nota_recuperacion, $beto->resultado_recuperacion, $beto->finalizar_ingreso_recuperaciones]);
        $this->assertSame([55, 61, null, null], $this->notas('Ana', 'Ciencias'));
    }

    /** Defecto (W-10): no guarda la que está fuera de rango, pero responde que todo salió bien. */
    public function testUnaRecuperacionFueraDeRangoSePierdeSinAvisar()
    {
        $this->crearSeccionConNotas();

        $this->assertTrue($this->recuperar(['Ana' => 101, 'Beto' => 70]));

        $this->assertNull($this->filaDe('Ana', 'Ciencias')->nota_recuperacion);
        $this->assertSame(70, $this->filaDe('Beto', 'Ciencias')->nota_recuperacion);
    }

    private function verClase($clase)
    {
        return $this->ver('consultarnotasxcurso', $clase);
    }

    private function verRecuperacion($clase)
    {
        return $this->ver('students-reproach-course', $clase);
    }

    private function ver($ruta, $clase)
    {
        $this->actingAs($this->docente)->get("ws/web/$ruta/" . Hashids::encode($this->clases[$clase]));
        $respuesta = $this->cuerpo();
        $this->assertTrue($respuesta['result'], $respuesta['message']);

        return $respuesta['records'];
    }

    /** @return bool[] cargar la unidad 1, 2, 3 y 4, y finalizar */
    private function permitido($clase)
    {
        $registro = $this->verClase($clase);

        return [
            $registro['can_added_nota_1'], $registro['can_added_nota_2'], $registro['can_added_nota_3'], $registro['can_added_nota_4'],
            $registro['can_close_added_notas'],
        ];
    }

    private function guardar($clase, $unidad, array $notas)
    {
        return $this->mandar('asignarnotas', $clase, $notas, ['nota' => $unidad]);
    }

    private function finalizar($clase, array $alumnos)
    {
        return $this->mandar('finalizaringresonotasbimestres', $clase, array_fill_keys($alumnos, null));
    }

    private function recuperar(array $notas)
    {
        return $this->mandar('asignar-notas-recuperaciones', 'Ciencias', $notas);
    }

    private function mandar($ruta, $clase, array $notas, array $mas = [])
    {
        $filas = [];
        foreach ($notas as $alumno => $nota) {
            $filas[] = ['idnota' => Hashids::encode($this->filaDe($alumno, $clase)->id), 'nota' => $nota];
        }
        $this->actingAs($this->docente)->post("ws/web/$ruta", $mas + [
            'docente_curso_id' => Hashids::encode($this->clases[$clase]), 'notas' => json_encode($filas),
        ]);

        return $this->cuerpo()['result'];
    }

    private function notas($alumno, $clase)
    {
        $fila = $this->filaDe($alumno, $clase);

        return [$fila->nota1, $fila->nota2, $fila->nota3, $fila->nota4];
    }

    /** @return array [aprobó, está cerrada] */
    private function cierre($alumno, $clase)
    {
        $fila = $this->filaDe($alumno, $clase);

        return [$fila->resultado, $fila->finalizar_ingreso_bimestres];
    }

    private function minimoDeCursosAPerder($cantidad)
    {
        $grado = DB::table('ciclo_grados')->where('id', $this->seccionDe($this->fichas['Ana']))->value('grado_id');
        DB::table('grados')->where('id', $grado)->update(['min_cursos_perder' => $cantidad]);
    }
}
