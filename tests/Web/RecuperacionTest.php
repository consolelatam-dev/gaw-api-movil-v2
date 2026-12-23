<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';
require_once __DIR__ . '/SeccionConNotas.php';

/** Recuperación (W-10): guardar y cerrar por separado. Ana y Beto perdieron Ciencias; Carla está retirada. */
class RecuperacionTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use SeccionConNotas;
    use UsuariosDePrueba;

    public function setUp()
    {
        parent::setUp();
        $this->crearSeccionConNotas();
        $this->limiteDeCursosPerdidos(1);
        $this->perder('Ana', 'Ciencias');
        $this->perder('Beto', 'Ciencias');
        $this->perder('Carla', 'Ciencias');
    }

    public function testGuardarNoCierraYNoTocaLasUnidades()
    {
        $this->assertTrue($this->guardar(['Ana' => '60', 'Beto' => '59']));

        $this->assertSame([60, 1, 0], $this->recuperacion('Ana'));
        $this->assertSame([59, 0, 0], $this->recuperacion('Beto'));
        $ana = $this->filaDe('Ana', 'Ciencias');
        $this->assertSame([55, 61, null, null, 0], [$ana->nota1, $ana->nota2, $ana->nota3, $ana->nota4, $ana->resultado]);
    }

    public function testGuardarUnaNoInventaCerosEnLasDemas()
    {
        $this->guardar(['Ana' => '75']);

        $this->assertSame([null, 0, 0], $this->recuperacion('Beto'));
        $this->assertSame([75, null], array_column($this->ver()['recuperacion'], 'nota_recuperacion'));
    }

    public function testAntesDeCerrarSeCorrigeYSeBorra()
    {
        $this->guardar(['Ana' => '75', 'Beto' => '80']);

        $this->assertTrue($this->guardar(['Ana' => '40', 'Beto' => null]));

        $this->assertSame([40, 0, 0], $this->recuperacion('Ana'));
        $this->assertSame([null, 0, 0], $this->recuperacion('Beto'));
        $this->assertNull($this->filaDe('Beto', 'Ciencias')->fecha_nota_recuperacion);
    }

    /** @dataProvider notasInvalidas */
    public function testConUnaNotaInvalidaNoSeGuardaNinguna($invalida)
    {
        $this->assertFalse($this->guardar(['Ana' => 75, 'Beto' => $invalida]));

        $this->assertResponseStatus(422);
        $this->assertContains('Pérez Beto', $this->cuerpo()['message']);
        $this->assertNull($this->filaDe('Ana', 'Ciencias')->nota_recuperacion);
    }

    public function notasInvalidas()
    {
        return [[101], [-5], ['59.5'], ['8a'], [[70]]];
    }

    public function testCerrarDejaSinNotaYReprobadoAQuienNoSePresento()
    {
        $this->guardar(['Ana' => '75']);

        $this->assertTrue($this->cerrar());

        $this->assertSame([75, 1, 1], $this->recuperacion('Ana'));
        $this->assertSame([null, 0, 1], $this->recuperacion('Beto'));
        $beto = $this->ver()['recuperacion'][1];
        $this->assertSame([null, 'Reprobado', true], [
            $beto['nota_recuperacion'], $beto['resultado_recuperacion'], $beto['fin_ingreso_recuperaciones'],
        ]);
        $this->assertEmpty($this->filaDe('Carla', 'Ciencias')->finalizar_ingreso_recuperaciones, 'Retirada');
    }

    /** Un 0 es una nota: cuenta como reprobado, no como sin nota. */
    public function testDiceComoQuedanAntesDeCerrar()
    {
        $this->assertSame([0, 0, 2], $this->resumen());
        $this->guardar(['Ana' => '75', 'Beto' => '0']);
        $this->assertSame([1, 1, 0], $this->resumen());
    }

    public function testLoCerradoNoSeCambiaNiSeVuelveACerrar()
    {
        $this->guardar(['Ana' => '75']);
        $this->cerrar();

        foreach ([$this->docente, $this->usuario(1)] as $usuario) {
            $this->docente = $usuario;
            $this->assertFalse($this->guardar(['Beto' => '90']));
            $this->assertResponseStatus(409);
            $this->assertFalse($this->cerrar());
            $this->assertResponseStatus(409);
        }
        $this->assertSame([null, 0, 1], $this->recuperacion('Beto'));
        $this->assertFalse($this->ver()['manage']);
    }

    /** Los datos de antes pueden tener unas cerradas y otras no. */
    public function testConUnaCerradaLaOtraSeSigueCargando()
    {
        $this->cambiarFila('Ana', 'Ciencias', ['nota_recuperacion' => 0, 'finalizar_ingreso_recuperaciones' => 1]);

        $this->assertFalse($this->guardar(['Ana' => '90', 'Beto' => '70']));
        $this->assertNull($this->filaDe('Beto', 'Ciencias')->nota_recuperacion);
        $this->assertTrue($this->guardar(['Beto' => '70']));
        $this->assertSame([1, 0, 0], $this->resumen(), 'Solo cuenta las abiertas');
        $this->assertTrue($this->cerrar());

        $this->assertSame([0, 0, 1], $this->recuperacion('Ana'), 'El 0 de antes no se toca');
    }

    public function testSiDespuesSuperaElLimiteConservaLaNotaPeroNoSeEdita()
    {
        $this->guardar(['Ana' => '75']);
        $this->perder('Ana', 'Lectura');

        $registro = $this->ver();
        $this->assertSame(['Pérez Beto'], array_column($registro['recuperacion'], 'estudiante'));
        $this->assertSame([['Pérez Ana', 75]], array_map(function ($fila) {
            return [$fila['estudiante'], $fila['nota_recuperacion']];
        }, $registro['perdieron']));

        $this->assertFalse($this->guardar(['Ana' => '90']));
        $this->assertResponseStatus(422);
        $this->cerrar();
        $this->assertSame([75, 1, 0], $this->recuperacion('Ana'));
    }

    public function testNoSeGuardaAQuienNoPerdioNiAUnaRetirada()
    {
        $this->cambiarFila('Ana', 'Ciencias', ['resultado' => 1]);

        foreach (['Ana', 'Carla'] as $alumno) {
            $this->assertFalse($this->guardar([$alumno => '90', 'Beto' => '70']));
            $this->assertResponseStatus(422);
        }
        $this->assertNull($this->filaDe('Beto', 'Ciencias')->nota_recuperacion);
    }

    /** Revisión 1, regla 2: si la tabla que se ve es de otra clase, o es vieja, no se cierra nada. */
    public function testCerrarExigeLosAlumnosQueSeVen()
    {
        $otra = [$this->idCodificado('Ana', 'Lectura'), $this->idCodificado('Beto', 'Lectura')];
        $incompleta = [$this->idCodificado('Ana', 'Ciencias')];

        foreach ([$otra, $incompleta, [], null] as $vistos) {
            $this->assertFalse($this->mandar('cerrar-recuperaciones', $vistos === null ? [] : ['notas' => $this->lista($vistos)]));
            $this->assertResponseStatus(409);
        }
        $this->assertSame([null, 0, 0], $this->recuperacion('Ana'));
        $this->assertSame([null, 0, 0], $this->recuperacion('Beto'));
    }

    /**
     * Revisión 1, regla 5.
     *
     * @dataProvider loQueCambiaLaRecuperacion
     */
    public function testBloqueaLaClaseAntesDeLeerSusNotas($accion)
    {
        $vistas = $this->abiertasQueSeVen();
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->assertTrue($accion === 'guardar' ? $this->guardar(['Ana' => '75']) : $this->cerrar($vistas));

        $this->comprobarQueBloqueaPrimero(DB::getQueryLog());
    }

    public function loQueCambiaLaRecuperacion()
    {
        return [['guardar'], ['cerrar']];
    }

    public function testSinAlumnosConDerechoNoHayQueCerrar()
    {
        $this->limiteDeCursosPerdidos(0);

        $this->assertFalse($this->ver()['manage']);
        $this->assertFalse($this->cerrar());
        $this->assertResponseStatus(422);
    }

    /** @return array [nota, aprobó, está cerrada] */
    private function recuperacion($alumno)
    {
        $fila = $this->filaDe($alumno, 'Ciencias');

        return [$fila->nota_recuperacion, $fila->resultado_recuperacion, $fila->finalizar_ingreso_recuperaciones];
    }

    /** @return int[] aprueban, reprueban, sin nota */
    private function resumen()
    {
        $registro = $this->ver();

        return [$registro['aprueban'], $registro['reprueban'], $registro['sin_nota']];
    }

    private function ver()
    {
        $this->actingAs($this->docente)->get('ws/web/students-reproach-course/' . $this->ciencias());
        $respuesta = $this->cuerpo();
        $this->assertTrue($respuesta['result'], $respuesta['message']);

        return $respuesta['records'];
    }

    private function guardar(array $notas)
    {
        $filas = [];
        foreach ($notas as $alumno => $nota) {
            $filas[] = ['idnota' => Hashids::encode($this->filaDe($alumno, 'Ciencias')->id), 'nota' => $nota];
        }

        return $this->mandar('asignar-notas-recuperaciones', ['notas' => json_encode($filas)]);
    }

    /** Como la pantalla: manda las que se ven y todavía se pueden cambiar. */
    private function cerrar(array $vistas = null)
    {
        $vistas = $vistas === null ? $this->abiertasQueSeVen() : $vistas;

        return $this->mandar('cerrar-recuperaciones', ['notas' => $this->lista($vistas)]);
    }

    private function abiertasQueSeVen()
    {
        return array_column(array_filter($this->ver()['recuperacion'], function ($fila) {
            return !$fila['fin_ingreso_recuperaciones'];
        }), 'id_nota');
    }

    private function lista(array $ids)
    {
        return json_encode(array_map(function ($id) {
            return ['idnota' => $id];
        }, $ids));
    }

    private function idCodificado($alumno, $clase)
    {
        return Hashids::encode($this->filaDe($alumno, $clase)->id);
    }

    private function mandar($ruta, array $datos = [])
    {
        $this->actingAs($this->docente)->post("ws/web/$ruta", $datos + ['docente_curso_id' => $this->ciencias()]);

        return $this->cuerpo()['result'];
    }

    private function ciencias()
    {
        return Hashids::encode($this->clases['Ciencias']);
    }

    private function perder($alumno, $clase)
    {
        $this->cambiarFila($alumno, $clase, ['resultado' => 0, 'finalizar_ingreso_bimestres' => 1]);
    }

    private function cambiarFila($alumno, $clase, array $datos)
    {
        DB::table('notas')->where('id', $this->filaDe($alumno, $clase)->id)->update($datos);
    }

    private function limiteDeCursosPerdidos($cantidad)
    {
        $grado = DB::table('ciclo_grados')->where('id', $this->seccionDe($this->fichas['Ana']))->value('grado_id');
        DB::table('grados')->where('id', $grado)->update(['min_cursos_perder' => $cantidad]);
    }
}
