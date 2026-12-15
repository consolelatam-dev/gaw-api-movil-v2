<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

/**
 * Caracteriza el reporte de Asistencias (Reportes → Asistencias).
 * Usa asistencias propias en enero de 2099 para no depender de los datos de la copia.
 */
class ReporteAsistenciasTest extends TestCase
{
    use DatabaseTransactions;

    const URL = '/reporte/reporteasistencias';
    const ENTRADA = 1;
    const SALIDA = 2;
    const ESTUDIANTES = 1;
    const PERSONAL = 2;

    private $ficha;
    private $otraFicha;
    private $docente;
    private $secretaria;

    public function setUp()
    {
        parent::setUp();
        $fichas = DB::table('ficha_inscripciones')->whereNull('deleted_at')->orderBy('id')->take(200)->get();
        $this->ficha = $fichas->first();
        $this->otraFicha = $fichas->first(function ($ficha) {
            return $ficha->ciclo_grado_id != $this->ficha->ciclo_grado_id;
        });
        $this->docente = User::where('role', 3)->first();
        $this->secretaria = User::where('role', 2)->first();
        $this->actingAs(User::where('role', 1)->first());
    }

    public function testEstudiantesPorGradoTraeSoloLasDelGradoEnElRango()
    {
        $this->asistenciaDeFicha($this->ficha, '2099-01-10 07:00:00', self::ENTRADA);
        $this->asistenciaDeFicha($this->otraFicha, '2099-01-10 07:00:00', self::ENTRADA);
        $this->asistenciaDeFicha($this->ficha, '2099-02-10 07:00:00', self::ENTRADA);

        $registros = $this->consultarEstudiantes(['grado' => $this->hash($this->ficha->ciclo_grado_id)]);

        $this->assertCount(1, $registros);
        $this->assertEquals('10/01/2099 07:00:00', $registros[0]['fecha']);
    }

    public function testEstudiantesDevuelveLasColumnasQueUsaLaPantalla()
    {
        $this->asistenciaDeFicha($this->ficha, '2099-01-10 07:00:00', self::ENTRADA);

        $registros = $this->consultarEstudiantes(['grado' => $this->hash($this->ficha->ciclo_grado_id)]);

        $this->assertEquals(['fecha', 'estado', 'carnet', 'grado', 'estudiante'], array_keys($registros[0]));
    }

    public function testEstudiantesPorFichaIgnoraElGrado()
    {
        $this->asistenciaDeFicha($this->ficha, '2099-01-10 07:00:00', self::ENTRADA);
        $this->asistenciaDeFicha($this->otraFicha, '2099-01-10 07:00:00', self::ENTRADA);

        $registros = $this->consultarEstudiantes([
            'grado' => $this->hash($this->otraFicha->ciclo_grado_id),
            'ficha' => $this->hash($this->ficha->id),
        ]);

        $this->assertCount(1, $registros);
    }

    public function testEstudiantesSaleEnOrdenAscendente()
    {
        $this->asistenciaDeFicha($this->ficha, '2099-01-12 07:00:00', self::ENTRADA);
        $this->asistenciaDeFicha($this->ficha, '2099-01-11 07:00:00', self::ENTRADA);

        $registros = $this->consultarEstudiantes(['ficha' => $this->hash($this->ficha->id)]);

        $this->assertEquals('11/01/2099 07:00:00', $registros[0]['fecha']);
    }

    public function testEstudiantesFiltraPorEstado()
    {
        $this->asistenciaDeFicha($this->ficha, '2099-01-10 07:00:00', self::ENTRADA);
        $this->asistenciaDeFicha($this->ficha, '2099-01-10 12:00:00', self::SALIDA);

        $registros = $this->consultarEstudiantes(['ficha' => $this->hash($this->ficha->id), 'estado' => self::SALIDA]);

        $this->assertCount(1, $registros);
        $this->assertEquals(self::SALIDA, $registros[0]['estado']);
    }

    public function testUnEstadoConSqlNoSeEjecutaComoSql()
    {
        $this->asistenciaDeFicha($this->ficha, '2099-01-10 07:00:00', self::ENTRADA);
        $this->asistenciaDeFicha($this->ficha, '2099-01-10 12:00:00', self::SALIDA);

        $registros = $this->consultarEstudiantes([
            'ficha' => $this->hash($this->ficha->id),
            'estado' => '2 OR asis.estado = 1',
        ]);

        $this->assertCount(1, $registros);
    }

    public function testUnTipoDeUsuarioConSqlNoSeEjecutaComoSql()
    {
        $this->asistenciaDeUsuario($this->docente, '2099-01-10 07:00:00');
        $this->asistenciaDeUsuario($this->secretaria, '2099-01-11 07:00:00');

        $registros = $this->consultarPersonal(['tipo_usuario' => '3 OR 1=1']);

        $this->assertCount(1, $registros);
    }

    public function testPersonalSinFiltrosTraeATodoElPersonalEnOrdenDescendente()
    {
        $this->asistenciaDeUsuario($this->docente, '2099-01-10 07:00:00');
        $this->asistenciaDeUsuario($this->secretaria, '2099-01-11 07:00:00');

        $registros = $this->consultarPersonal([]);

        $this->assertCount(2, $registros);
        $this->assertEquals('11/01/2099 07:00:00', $registros[0]['fecha']);
        $this->assertEquals(['fecha', 'estado', 'carnet', 'usuario'], array_keys($registros[0]));
    }

    public function testPersonalPorTipoDeUsuario()
    {
        $this->asistenciaDeUsuario($this->docente, '2099-01-10 07:00:00');
        $this->asistenciaDeUsuario($this->secretaria, '2099-01-11 07:00:00');

        $registros = $this->consultarPersonal(['tipo_usuario' => 3]);

        $this->assertCount(1, $registros);
    }

    public function testPersonalPorEmpleado()
    {
        $this->asistenciaDeUsuario($this->docente, '2099-01-10 07:00:00');
        $this->asistenciaDeUsuario($this->secretaria, '2099-01-11 07:00:00');

        $registros = $this->consultarPersonal(['tipo_usuario' => 2, 'empleado' => $this->hash($this->secretaria->id)]);

        $this->assertCount(1, $registros);
    }

    public function testSinRegistrosAvisaQueNoExisten()
    {
        $this->get(self::URL.'?'.http_build_query($this->filtrosPersonal([])));

        $this->seeJson(['result' => false, 'message' => 'No existen registros.']);
    }

    private function consultarEstudiantes(array $filtros)
    {
        $filtros = array_merge([
            'tipo_consulta' => self::ESTUDIANTES,
            'ciclo' => $this->hash(DB::table('ciclo_grados')->where('id', $this->ficha->ciclo_grado_id)->value('ciclo_id')),
        ], $this->rangoEnero(), $filtros);

        return $this->consultar($filtros);
    }

    private function consultarPersonal(array $filtros)
    {
        return $this->consultar($this->filtrosPersonal($filtros));
    }

    private function filtrosPersonal(array $filtros)
    {
        return array_merge(['tipo_consulta' => self::PERSONAL], $this->rangoEnero(), $filtros);
    }

    private function rangoEnero()
    {
        return ['fecha_inicio' => '01/01/2099', 'fecha_fin' => '31/01/2099', 'estado' => self::ENTRADA];
    }

    private function consultar(array $filtros)
    {
        $this->get(self::URL.'?'.http_build_query($filtros));
        $this->assertResponseOk();

        return json_decode($this->response->getContent(), true)['records'];
    }

    private function asistenciaDeFicha($ficha, $fechahora, $estado)
    {
        DB::table('asistencias')->insert([
            'ficha_inscripcion_id' => $ficha->id,
            'estado' => $estado,
            'fechahora' => $fechahora,
        ]);
    }

    private function asistenciaDeUsuario($usuario, $fechahora)
    {
        DB::table('asistencias')->insert([
            'user_id' => $usuario->id,
            'estado' => self::ENTRADA,
            'fechahora' => $fechahora,
        ]);
    }

    private function hash($id)
    {
        return Hashids::encode($id);
    }
}
