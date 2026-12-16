<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

/** La boleta de un ciclo anterior debe llevar el año de ese ciclo, aunque se imprima después. */
class ReporteBoletasCicloTest extends TestCase
{
    use DatabaseTransactions;

    const CICLO_ANTERIOR = 2025;

    private $ficha;
    private $ciclos = [];

    public function setUp()
    {
        parent::setUp();
        $this->actingAs(User::where('role', 1)->first());
        $this->get('/ws/web/parametros');
        $this->ficha = $this->fichaDelCicloAnterior();
        View::composer('layouts.reportes.notas.pdfboletas.boleta', function ($view) {
            $this->ciclos[] = $view->getData()['estudiante']['grado']['ciclo'];
        });
    }

    public function testBoletasDeUnGrado()
    {
        $this->get('/reporte/reportepdfnotasalumnosxbimestres?'.http_build_query($this->filtros(0)));

        $this->assertCicloDeLasBoletas();
    }

    public function testBoletaDeUnEstudiante()
    {
        $this->get('/reporte/reportepdfnotasalumnosxbimestres?'.http_build_query($this->filtros(Hashids::encode($this->ficha->id))));

        $this->assertCicloDeLasBoletas();
    }

    public function testBoletasOrdenadasPorCurso()
    {
        $parametros = $this->filtros(0) + ['cursosOrdenados' => []];

        $this->get('/reporte/reportepdfnotasalumnosxbimestresweb?'.http_build_query(['parametros' => json_encode($parametros)]));

        $this->assertCicloDeLasBoletas();
    }

    private function assertCicloDeLasBoletas()
    {
        $this->assertResponseOk();
        $this->assertEquals([self::CICLO_ANTERIOR], array_values(array_unique($this->ciclos)));
    }

    private function filtros($ficha)
    {
        return ['grado' => Hashids::encode($this->ficha->ciclo_grado_id), 'ficha' => $ficha, 'semestre' => 1, 'page' => 1];
    }

    private function fichaDelCicloAnterior()
    {
        return DB::table('ficha_inscripciones as fi')
            ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
            ->join('ciclos as ci', 'ci.id', '=', 'cg.ciclo_id')
            ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
            ->join('docente_cursos as dc', 'dc.id', '=', 'n.docente_curso_id')
            ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
            ->where('ci.ciclo', self::CICLO_ANTERIOR)->where('cg.estado', 1)->where('fi.estado', 1)
            ->where('dc.estado', 1)->where('dc.periodo', 1)->where('c.afecta_promedio', 1)
            ->whereNull('cg.deleted_at')->whereNull('fi.deleted_at')->whereNull('n.deleted_at')->whereNull('dc.deleted_at')
            ->select('fi.id', 'fi.ciclo_grado_id')
            ->first();
    }
}
