<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

/**
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class ReporteBoletasPdfTest extends TestCase
{
    use DatabaseTransactions;

    const ALUMNOS_POR_PAGINA_EN_PANTALLA = 20;

    private $seccion;

    public function setUp()
    {
        parent::setUp();
        ini_set('memory_limit', '512M');
        $this->actingAs(User::where('role', 1)->first());
        $this->get('/ws/web/parametros');
        $this->seccion = $this->seccionMasGrande();
        $this->assertGreaterThan(self::ALUMNOS_POR_PAGINA_EN_PANTALLA, $this->seccion->alumnos);
    }

    public function testPdfDeUnaSeccionGrandeTraeUnaBoletaPorAlumno()
    {
        $this->get('/reporte/reportepdfnotasalumnosxbimestres?'.http_build_query($this->filtros()));

        $this->assertBoletasCompletas();
    }

    public function testPdfOrdenadoPorCursoDeUnaSeccionGrandeTraeUnaBoletaPorAlumno()
    {
        $parametros = $this->filtros() + ['ciclo' => 0, 'nivel' => 0, 'cursosOrdenados' => $this->cursos()];

        $this->get('/reporte/reportepdfnotasalumnosxbimestresweb?'.http_build_query(['parametros' => json_encode($parametros)]));

        $this->assertBoletasCompletas();
    }

    private function assertBoletasCompletas()
    {
        $this->assertResponseOk();
        $pdf = $this->response->getContent();
        $this->assertStringStartsWith('%PDF', $pdf);
        $this->assertEquals($this->seccion->alumnos, preg_match_all('~/Type\s*/Page\b~', $pdf));
        $this->assertEquals('256M', ini_get('memory_limit'));
    }

    private function filtros()
    {
        return ['grado' => Hashids::encode($this->seccion->id), 'ficha' => 0, 'semestre' => 1, 'page' => 1];
    }

    private function cursos()
    {
        return DB::table('docente_cursos as dc')
            ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
            ->where('dc.ciclo_grado_id', $this->seccion->id)->where('dc.estado', 1)->whereNull('dc.deleted_at')
            ->select('c.nombre')->get()
            ->map(function ($curso) {
                return ['nombre' => $curso->nombre];
            })->all();
    }

    private function seccionMasGrande()
    {
        return DB::table('ciclo_grados as cg')
            ->join('ciclos as ci', 'ci.id', '=', 'cg.ciclo_id')
            ->join('ficha_inscripciones as fi', 'fi.ciclo_grado_id', '=', 'cg.id')
            ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
            ->join('docente_cursos as dc', 'dc.id', '=', 'n.docente_curso_id')
            ->where('ci.ciclo', 2026)->where('cg.estado', 1)->where('fi.estado', 1)
            ->where('dc.estado', 1)->where('dc.periodo', 1)
            ->whereNull('cg.deleted_at')->whereNull('fi.deleted_at')->whereNull('n.deleted_at')->whereNull('dc.deleted_at')
            ->groupBy('cg.id')
            ->orderByRaw('count(distinct fi.id) desc')
            ->selectRaw('cg.id, count(distinct fi.id) as alumnos')
            ->first();
    }
}
