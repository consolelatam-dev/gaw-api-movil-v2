<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

/**
 * Caracteriza el reporte de Matrículas (Reportes → Matrículas).
 * Cada test compara el reporte con una consulta SQL independiente (el "oráculo")
 * sobre datos elegidos en setUp, para no depender de IDs fijos de la copia.
 */
class ReporteMatriculasTest extends TestCase
{
    use DatabaseTransactions;

    const URL = '/reporte/reporteinscripciones';
    const POR_CARNET = 2;
    const ASCENDENTE = 1;
    const DE_BAJA = 2;
    const BECADO = 1;

    private $ciclo;
    private $grado;
    private $otroGrado;
    private $ficha;

    public function setUp()
    {
        parent::setUp();
        $this->crearCicloDePrueba();
        $this->actingAs(User::where('role', 1)->first());
    }

    public function testPorFechas()
    {
        $this->assertCoincide($this->fechas(), $this->oraculo()->whereBetween('fi.created_at', $this->rango()));
    }

    public function testPorCiclo()
    {
        $this->assertCoincide($this->ciclo(), $this->oraculoDelCiclo());
    }

    public function testPorCicloYGrado()
    {
        $this->assertCoincide($this->ciclo() + $this->gradoFiltro(), $this->oraculoDelGrado());
    }

    public function testPorEstudiante()
    {
        $this->assertCoincide($this->estudiante(), $this->oraculo()->where('fi.estudiante_id', $this->ficha()->estudiante_id));
    }

    public function testPorUsuarioQueInscribio()
    {
        $this->assertCoincide($this->inscribio(), $this->oraculo()->where('fi.user_id', $this->ficha()->user_id));
    }

    /** @group lento */
    public function testPorEstado()
    {
        $this->assertCoincide(['estado' => self::DE_BAJA], $this->oraculo()->where('fi.estado', self::DE_BAJA));
    }

    /** @group lento */
    public function testPorBecado()
    {
        $this->assertCoincide(['es_becado' => self::BECADO], $this->oraculo()->where('fi.es_becado', self::BECADO));
    }

    public function testPorCicloYUsuario()
    {
        $this->assertCoincide($this->ciclo() + $this->inscribio(), $this->oraculoDelCiclo()->where('fi.user_id', $this->ficha()->user_id));
    }

    public function testPorFechasYUsuario()
    {
        $esperado = $this->oraculo()->whereBetween('fi.created_at', $this->rango())->where('fi.user_id', $this->ficha()->user_id);

        $this->assertCoincide($this->fechas() + $this->inscribio(), $esperado);
    }

    public function testPorFechasYGrado()
    {
        $esperado = $this->oraculoDelGrado()->whereBetween('fi.created_at', $this->rango());

        $this->assertCoincide($this->fechas() + $this->ciclo() + $this->gradoFiltro(), $esperado);
    }

    public function testPorGradoYUsuario()
    {
        $esperado = $this->oraculoDelGrado()->where('fi.user_id', $this->ficha()->user_id);

        $this->assertCoincide($this->ciclo() + $this->gradoFiltro() + $this->inscribio(), $esperado);
    }

    public function testPorCicloYEstudiante()
    {
        $esperado = $this->oraculoDelCiclo()->where('fi.estudiante_id', $this->ficha()->estudiante_id);

        $this->assertCoincide($this->ciclo() + $this->estudiante(), $esperado);
    }

    public function testPorEstudianteYUsuario()
    {
        $esperado = $this->oraculo()->where('fi.estudiante_id', $this->ficha()->estudiante_id)->where('fi.user_id', $this->ficha()->user_id);

        $this->assertCoincide($this->estudiante() + $this->inscribio(), $esperado);
    }

    public function testPorCicloYBecado()
    {
        $this->assertCoincide($this->ciclo() + ['es_becado' => self::BECADO], $this->oraculoDelCiclo()->where('fi.es_becado', self::BECADO));
    }

    public function testPorGradoYBecado()
    {
        $esperado = $this->oraculoDelGrado()->where('fi.es_becado', self::BECADO);

        $this->assertCoincide($this->ciclo() + $this->gradoFiltro() + ['es_becado' => self::BECADO], $esperado);
    }

    public function testPorCicloYEstado()
    {
        $this->assertCoincide($this->ciclo() + ['estado' => self::DE_BAJA], $this->oraculoDelCiclo()->where('fi.estado', self::DE_BAJA));
    }

    public function testPorGradoYEstado()
    {
        $esperado = $this->oraculoDelGrado()->where('fi.estado', self::DE_BAJA);

        $this->assertCoincide($this->ciclo() + $this->gradoFiltro() + ['estado' => self::DE_BAJA], $esperado);
    }

    public function testBecadoNoEquivaleATodos()
    {
        $this->assertCoincide($this->ciclo() + ['es_becado' => 0], $this->oraculoDelCiclo());
    }

    public function testPorCicloYNivelTraeSoloLosGradosDelNivel()
    {
        $nivel = $this->nivelDe($this->otroGrado);

        $this->assertCoincide($this->ciclo() + ['nivel' => $nivel], $this->oraculoDelCiclo()->where('g.nivel', $nivel));
    }

    public function testPorCicloNivelYEstado()
    {
        $nivel = $this->nivelDe($this->grado);
        $esperado = $this->oraculoDelCiclo()->where('g.nivel', $nivel)->where('fi.estado', self::DE_BAJA);

        $this->assertCoincide($this->ciclo() + ['nivel' => $nivel, 'estado' => self::DE_BAJA], $esperado);
    }

    public function testPorCicloYFechas()
    {
        $this->assertCoincide($this->ciclo() + $this->fechas(), $this->oraculoDelCiclo()->whereBetween('fi.created_at', $this->rango()));
    }

    public function testPorCicloEstadoYBecado()
    {
        $esperado = $this->oraculoDelCiclo()->where('fi.estado', self::DE_BAJA)->where('fi.es_becado', self::BECADO);

        $this->assertCoincide($this->ciclo() + ['estado' => self::DE_BAJA, 'es_becado' => self::BECADO], $esperado);
    }

    public function testPorGradoUsuarioYEstado()
    {
        $esperado = $this->oraculoDelGrado()->where('fi.user_id', $this->ficha()->user_id)->where('fi.estado', 1);

        $this->assertCoincide($this->ciclo() + $this->gradoFiltro() + $this->inscribio() + ['estado' => 1], $esperado);
    }

    public function testElGradoSinCicloIgualFiltraPorGrado()
    {
        $this->assertCoincide($this->gradoFiltro(), $this->oraculoDelGrado());
    }

    public function testLaPantallaEnviaElNivel()
    {
        session(['PARAMETROS' => collect()]);
        $this->get('/layouts/inscripciones');

        $this->assertResponseOk();
        $this->see('id="reporteinscripcionesfiltropornivel" class="form-control" style="width:100%;" name="nivel"');
    }

    public function testDevuelveLasColumnasQueUsaLaPantalla()
    {
        $respuesta = $this->consultar($this->ciclo() + $this->gradoFiltro());

        $columnas = ['id', 'carnet', 'esbecado', 'estado', 'estudiante', 'edad_estudiante', 'encargado', 'grado', 'inscribio', 'fecha'];
        $this->assertEquals($columnas, array_keys(array_values($respuesta['data'])[0]));
    }

    public function testOrdenaPorElCampoElegido()
    {
        $respuesta = $this->consultar($this->ciclo() + $this->gradoFiltro());

        $carnets = array_column(array_values($respuesta['data']), 'carnet');
        $ordenados = $carnets;
        sort($ordenados, SORT_STRING);
        $this->assertEquals($ordenados, $carnets);
    }

    public function testPaginaDeACientoVeinte()
    {
        $respuesta = $this->consultar($this->ciclo());

        $this->assertEquals(120, $respuesta['per_page']);
        $this->assertCount(min(120, $this->oraculoDelCiclo()->count()), $respuesta['data']);
    }

    private function assertCoincide(array $filtros, $oraculo)
    {
        $respuesta = $this->consultar($filtros);
        $esperados = $oraculo->pluck('fi.id')->all();

        $this->assertEquals(count($esperados), $respuesta['total']);
        $this->assertEmpty(array_diff(array_column($respuesta['data'], 'id'), $esperados));
    }

    private function consultar(array $filtros)
    {
        $filtros += ['filtroreporte' => self::POR_CARNET, 'ordenfiltro' => self::ASCENDENTE, 'page' => 1];
        $this->get(self::URL.'?'.http_build_query($filtros));
        $this->assertResponseOk();
        $json = json_decode($this->response->getContent(), true);

        return $json['result'] ? $json['records'] : ['total' => 0, 'data' => [], 'per_page' => 120];
    }

    private function oraculo()
    {
        return DB::table('ficha_inscripciones as fi')
            ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
            ->join('grados as g', 'g.id', '=', 'cg.grado_id')
            ->whereNull('fi.deleted_at')
            ->whereNull('cg.deleted_at');
    }

    private function oraculoDelCiclo()
    {
        return $this->oraculo()->where('cg.ciclo_id', $this->ciclo);
    }

    private function oraculoDelGrado()
    {
        return $this->oraculo()->where('cg.id', $this->grado);
    }

    private function ficha()
    {
        return $this->ficha;
    }

    private function rango()
    {
        $dia = substr($this->ficha()->created_at, 0, 10);

        return [$dia.' 00:00:00', $dia.' 23:59:59'];
    }

    private function fechas()
    {
        $dia = date('d-m-Y', strtotime($this->ficha()->created_at));

        return ['fecha_inicio' => $dia, 'fecha_fin' => $dia];
    }

    private function ciclo()
    {
        return ['ciclo' => Hashids::encode($this->ciclo)];
    }

    private function gradoFiltro()
    {
        return ['grado' => Hashids::encode($this->grado)];
    }

    private function estudiante()
    {
        return ['idestudiante' => Hashids::encode($this->ficha()->estudiante_id)];
    }

    private function inscribio()
    {
        return ['inscribio' => Hashids::encode($this->ficha()->user_id)];
    }

    private function crearCicloDePrueba()
    {
        $this->ciclo = DB::table('ciclos')->insertGetId(['ciclo' => 2099, 'activo' => 0]);
        $grado = $this->gradoConNivel('<>', 0);
        $this->grado = $this->copiarGrado($grado);
        $this->otroGrado = $this->copiarGrado($this->gradoConNivel('<>', $grado->nivel));
        $inscriptor = DB::table('ficha_inscripciones')->groupBy('user_id')->orderByRaw('count(*)')->value('user_id');
        $alumnos = DB::table('ficha_inscripciones')->groupBy('estudiante_id')->orderByRaw('count(*)')->take(4)->pluck('estudiante_id');
        $this->ficha = $this->crearFicha($this->grado, $alumnos[0], $inscriptor, '2099-01-10 08:00:00', 1, 0);
        $this->crearFicha($this->grado, $alumnos[1], $inscriptor, '2099-01-11 08:00:00', self::DE_BAJA, self::BECADO);
        $this->crearFicha($this->grado, $alumnos[2], User::where('role', 1)->value('id'), '2099-01-10 09:00:00', 1, self::BECADO);
        $this->crearFicha($this->otroGrado, $alumnos[3], $inscriptor, '2099-01-10 10:00:00', self::DE_BAJA, 0);
    }

    private function gradoConNivel($operador, $nivel)
    {
        return DB::table('ciclo_grados as cg')
            ->join('grados as g', 'g.id', '=', 'cg.grado_id')
            ->whereNull('cg.deleted_at')
            ->where('g.nivel', $operador, $nivel)
            ->orderBy('cg.id', 'desc')
            ->select('cg.grado_id', 'cg.seccion_id', 'g.nivel')
            ->first();
    }

    private function nivelDe($cicloGrado)
    {
        return DB::table('ciclo_grados as cg')->join('grados as g', 'g.id', '=', 'cg.grado_id')->where('cg.id', $cicloGrado)->value('g.nivel');
    }

    private function copiarGrado($grado)
    {
        return DB::table('ciclo_grados')->insertGetId([
            'ciclo_id' => $this->ciclo,
            'grado_id' => $grado->grado_id,
            'seccion_id' => $grado->seccion_id,
        ]);
    }

    private function crearFicha($grado, $alumno, $inscriptor, $fecha, $estado, $becado)
    {
        $id = DB::table('ficha_inscripciones')->insertGetId([
            'ciclo_grado_id' => $grado,
            'estudiante_id' => $alumno,
            'user_id' => $inscriptor,
            'estado' => $estado,
            'es_becado' => $becado,
            'created_at' => $fecha,
        ]);

        return DB::table('ficha_inscripciones')->find($id);
    }
}
