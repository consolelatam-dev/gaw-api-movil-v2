<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/** W-16: el Inicio del docente y del alumno. Las reglas están numeradas en reglas-w-16.md. */
class InicioTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    /** Reglas 1 a 3: solo lo suyo, solo este año y sin las clases desactivadas. */
    public function testLosTotalesDelDocente()
    {
        list($docente, , , $ficha) = $this->docenteConClase();
        $this->alumnoEn($ficha, 'Beto');
        $this->curso($ficha, 'Ciencias', ['user_id' => $docente]);
        $this->curso($ficha, 'Desactivada', ['user_id' => $docente, 'estado' => 0]);
        $this->curso($ficha, 'Borrada', ['user_id' => $docente, 'deleted_at' => '2026-01-01 00:00:00']);
        $this->curso($ficha, 'De otro docente', ['user_id' => $this->crearPersona('Otro', 3)]);
        list(, , $delAnterior) = $this->familia('Eva', $this->anio() - 1);
        $this->curso($delAnterior, 'Del año pasado', ['user_id' => $docente]);
        $this->falta($ficha, $docente);
        $this->falta($ficha, $docente, ['created_at' => '2020-01-01 00:00:00']);

        $this->assertSame(['grados' => 1, 'cursos' => 2, 'estudiantes' => 2, 'faltas' => 2], $this->ver($docente, 'inicio-docente'));
    }

    /** Regla 16 */
    public function testSinElCicloDelAnioNoFalla()
    {
        $this->assertFalse(DB::table('ciclos')->where('ciclo', $this->anio())->exists());

        $this->assertSame(
            ['grados' => 0, 'cursos' => 0, 'estudiantes' => 0, 'faltas' => 0],
            $this->ver($this->crearPersona('Mario', 3), 'inicio-docente')
        );
        $ana = $this->crearPersona('Ana', 5);
        $this->assertSame(['ciclos' => []], $this->ver($ana, 'notas-alumno'));
        $this->assertSame(['entrada' => null, 'salida' => null], $this->ver($ana, 'asistencia-alumno'));
    }

    /** Reglas 13 y 17: cada una con su estado, y lo escrito viaja tal cual (la pantalla lo muestra como texto). */
    public function testLasFaltasDicenSuEstado()
    {
        list(, $ana, $ficha) = $this->familia();
        list(, , $deLuis) = $this->familia('Luis');
        $docente = $this->crearPersona('Mario', 3);
        $this->falta($ficha, $docente, ['descripcion' => '<b>Tarde</b>']);
        $this->falta($ficha, $docente, ['estado' => 2, 'resolucion' => 'Habló', 'usuario_resolvio' => $docente]);
        $this->falta($ficha, $docente, ['estado' => 3]);
        $this->falta($deLuis, $docente);

        $faltas = $this->ver($ana, 'notas-alumno')['faltas'];

        $this->assertSame(['Pendiente', 'Resuelta', 'Anulada'], array_column($faltas, 'estado'));
        $this->assertSame('<b>Tarde</b>', $faltas[0]['descripcion']);
        $this->assertSame(
            ['descripcion' => 'Llegó tarde', 'resolucion' => 'Habló', 'registro' => 'Pérez Mario', 'resolvio' => 'Pérez Mario', 'estado' => 'Resuelta'],
            $faltas[1]
        );
    }

    /** Regla 7 y decisión B: el grado y las faltas son del ciclo de las notas, también en enero. */
    public function testElGradoYLasFaltasSonDelCicloDeLasNotas()
    {
        list(, $ana, $vieja) = $this->familia('Ana', $this->anio() - 1);
        $nueva = $this->inscribir($ana, $this->anio());
        $this->ponerNotas($vieja, $this->curso($vieja, 'Lectura'), [80, 80, 80, 80]);
        $this->falta($vieja, $ana, ['descripcion' => 'La vieja']);
        $this->falta($nueva, $ana, ['descripcion' => 'La nueva']);

        $alAbrir = $this->ver($ana, 'notas-alumno');
        $elegido = $this->ver($ana, 'notas-alumno?ciclo=' . $alAbrir['ciclos'][0]['id']);

        $this->assertSame([$this->anio() - 1, ['La vieja']], [$alAbrir['ciclo'], array_column($alAbrir['faltas'], 'descripcion')]);
        $this->assertSame([$this->anio(), ['La nueva']], [$elegido['ciclo'], array_column($elegido['faltas'], 'descripcion')]);
    }

    /** Reglas 9 a 11 y decisión C: en enero, con notas del año anterior, la entrada de hoy se ve igual. */
    public function testLaAsistenciaDependeSoloDeLaFecha()
    {
        list(, $ana, $vieja) = $this->familia('Ana', $this->anio() - 1);
        $nueva = $this->inscribir($ana, $this->anio());
        list(, , $deLuis) = $this->familia('Luis');
        $this->marcar($nueva, 1, date('Y-m-d') . ' 07:10:00');
        $this->marcar($nueva, 1, date('Y-m-d') . ' 07:00:00');
        $this->marcar($nueva, 2, date('Y-m-d') . ' 13:00:00');
        $this->marcar($deLuis, 1, date('Y-m-d') . ' 06:00:00');
        $this->marcar($vieja, 1, ($this->anio() - 1) . '-03-10 07:30:00');
        $this->marcar($nueva, 3, $this->anio() . '-01-02 08:00:00');

        $hoy = date('d-m-Y');
        $this->assertSame(['entrada' => "$hoy 07:00:00", 'salida' => "$hoy 13:00:00"], $this->ver($ana, 'asistencia-alumno'));
        $delAnterior = '10-03-' . ($this->anio() - 1);
        $this->assertSame(['entrada' => "$delAnterior 07:30:00", 'salida' => null], $this->ver($ana, "asistencia-alumno?fecha=$delAnterior"));
        $this->assertSame(['entrada' => null, 'salida' => null], $this->ver($ana, 'asistencia-alumno?fecha=02-01-' . $this->anio()));
    }

    public function testUnaFechaImposibleSeRechaza()
    {
        list(, $ana) = $this->familia();

        foreach (['fecha=31-02-2026', 'fecha=2026-02-01', 'fecha=hoy', 'fecha[]=01-02-2026'] as $filtro) {
            $this->pedirWeb($ana, "asistencia-alumno?$filtro");
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    /** Regla 8 */
    public function testInscritoSoloEnElCicloSiguienteVeSuGradoYSuCarnet()
    {
        list(, $ana) = $this->familia('Ana', $this->anio() + 1);
        DB::table('users')->where('id', $ana)->update(['carnet' => 'C-2027']);

        $this->assertSame('Tercero A', $this->ver($ana, 'notas-alumno')['grado']);
        $this->actingAs(User::find($ana))->get('layouts/dashboard');
        $this->assertContains('C-2027', $this->response->getContent());
    }

    /** Reglas 1 y 6 */
    public function testCadaInicioEsSoloDeSuRol()
    {
        foreach (['inicio-docente' => [1, 2, 5, 6], 'asistencia-alumno' => [1, 2, 3, 6]] as $ruta => $roles) {
            foreach ($roles as $rol) {
                $this->pedirWeb($this->crearPersona('Persona', $rol), $ruta);
                $this->comprobarError(403, 'sin_permiso');
            }
        }
    }

    /** Regla 18 */
    public function testElPanelViejoYaNoRespondeAlDocenteNiAlAlumno()
    {
        list($docente, , $ana) = $this->docenteConClase();

        $this->assertSame([[], []], [$this->panel($docente)['records'], $this->panel($ana)['records']]);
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

    private function ver($quien, $ruta)
    {
        $this->pedirWeb($quien, $ruta);
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function pedirWeb($quien, $ruta)
    {
        $this->withSession(['PARAMETROS' => ['DECIMALES_REPORTE_NOTAS' => 'FALSE']]);
        $this->actingAs(User::find($quien))->get("ws/web/$ruta");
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
