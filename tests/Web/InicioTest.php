<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Pruebas de caracterización (W-16): qué manda HOY el Inicio de cada rol. "Defecto" marca lo que la W-16 va a cambiar. */
class InicioTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    /** Defecto: cuenta también la clase desactivada. */
    public function testLosTotalesDelDocente()
    {
        list($docente, , , $ficha) = $this->docenteConClase();
        $this->alumnoEn($ficha, 'Beto');
        $this->curso($ficha, 'Ciencias', ['user_id' => $docente]);
        $this->curso($ficha, 'Desactivada', ['user_id' => $docente, 'estado' => 0]);
        $this->curso($ficha, 'De otro docente', ['user_id' => $this->crearPersona('Otro', 3)]);
        $this->falta($ficha, $docente);
        $this->falta($ficha, $docente, ['created_at' => '2020-01-01 00:00:00']);

        $this->assertEquals(
            ['total_grados' => 1, 'total_cursos' => 3, 'total_estudiantes' => 2, 'total_faltas' => 2],
            $this->panel($docente)['records']
        );
    }

    /** Defecto: sin el ciclo de este año, sale un error técnico. */
    public function testSinElCicloDelAnioFalla()
    {
        $this->assertFalse(DB::table('ciclos')->where('ciclo', $this->anio())->exists());

        $this->assertFalse($this->panel($this->crearPersona('Mario', 3))['result']);
        $this->assertFalse($this->panel($this->crearPersona('Ana', 5))['result']);
    }

    /** Defecto: una falta anulada no se distingue de las demás. */
    public function testLasFaltasDelAlumno()
    {
        list(, $ana, $ficha) = $this->familia();
        $docente = $this->crearPersona('Mario', 3);
        $this->falta($ficha, $docente, ['estado' => 3]);

        $this->assertEquals(
            [['descripcion' => 'Llegó tarde', 'resolucion' => 'N/T', 'registro' => 'Pérez Mario', 'resolvio' => 'N/T']],
            $this->panel($ana)['records']['faltas']
        );
    }

    public function testLaAsistenciaEsLaDeLaFecha()
    {
        list(, $ana, $ficha) = $this->familia();
        $this->marcar($ficha, 1, $this->anio() . '-03-10 07:00:00');
        $this->marcar($ficha, 2, $this->anio() . '-03-10 13:00:00');
        $this->marcar($ficha, 1, $this->anio() . '-03-11 07:30:00');

        $asistencias = $this->panel($ana, '?fecha=10-03-' . $this->anio())['records']['asistencias'];

        $this->assertEquals([1, 2], array_column($asistencias, 'estado'));
        $this->assertEquals('10-03-' . $this->anio() . ' 07:00:00', $asistencias[0]['fechahora']);
        $this->assertEquals([], $this->panel($ana)['records']['asistencias']);
    }

    /** Defecto: quien está inscrito solo en el ciclo siguiente no ve ni su carnet. */
    public function testInscritoSoloEnElCicloSiguienteNoVeNada()
    {
        $this->familia('Luis');
        list(, $ana) = $this->familia('Ana', $this->anio() + 1);

        $this->assertEquals([], $this->panel($ana)['records']);
    }

    /** Regla 19: administración y secretaría no cambian. */
    public function testElInicioDeAdministracionYSecretaria()
    {
        list(, , $ficha) = $this->familia();
        $this->marcar($ficha, 1, date('Y-m-d') . ' 07:00:00');
        $campos = ['cobros', 'total_cobros', 'asistencias', 'cajeros_alta', 'cajeros_baja', 'cajeros_activos', 'cajeros_hibernando',
            'estudiantes_activos', 'estudiantes_baja', 'estudiantes_expulsados'];

        $admin = $this->panel($this->crearPersona('Admin', 1))['records'];
        $secretaria = $this->panel($this->crearPersona('Secretaria', 2))['records'];

        $this->assertEquals([$campos, $campos], [array_keys($admin), array_keys($secretaria)]);
        $this->assertEquals([1, 1, 1, 0], [
            $admin['asistencias'], $secretaria['asistencias'], $admin['estudiantes_activos'], $secretaria['estudiantes_activos'],
        ]);
    }

    private function panel($quien, $filtros = '')
    {
        $this->actingAs(User::find($quien))->get('ws/web/dashboard' . $filtros);

        return $this->cuerpo();
    }

    private function falta($ficha, $docente, array $cambios = [])
    {
        DB::table('faltas')->insert($cambios + [
            'ficha_inscripcion_id' => $ficha, 'user_id' => $docente, 'descripcion' => 'Llegó tarde', 'estado' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function marcar($ficha, $estado, $cuando)
    {
        DB::table('asistencias')->insert(['ficha_inscripcion_id' => $ficha, 'estado' => $estado, 'fechahora' => $cuando]);
    }
}
