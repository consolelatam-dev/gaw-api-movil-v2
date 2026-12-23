<?php

use App\Movil\Nucleo\Notas\CursoEspecial;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';
require_once __DIR__ . '/ClasesDePrueba.php';

/** W-08b: Seminario y Práctica Supervisada muestran cuatro fases y ningún promedio, igual que en la boleta. */
class CursoEspecialTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;

    /**
     * Regla 1
     *
     * @dataProvider cursos
     */
    public function testHacenFaltaElNombreYLaMarca($nombre, $afectaPromedio, $esperado)
    {
        $this->assertSame($esperado, CursoEspecial::es($nombre, $afectaPromedio));
    }

    public function cursos()
    {
        return [
            ['Seminario', 0, true],
            ['SEMINARIO DE INVESTIGACIÓN', '0', true],
            ['Práctica Supervisada', 0, true],
            ['PRÁCTICA SUPERVISADA', 0, true],
            ['Practica Supervisada Ii', 0, true],
            // Como está hoy en JEM: el nombre sí, la marca no
            ['Seminario', 1, false],
            ['Práctica Supervisada', '1', false],
            ['Conducta', 0, false],
            ['Práctica de Mecanografía', 0, false],
        ];
    }

    /** Reglas 2 y 7: cuatro fases en un grado de tres unidades, y el otro curso sigue igual. */
    public function testLaFamiliaVeLasCuatroFasesSinPromedio()
    {
        list($marta, $ana, $ficha) = $this->familia('Ana', null, 3);
        $this->ponerNotas($ficha, $this->especial($ficha), [15, 15, 15, 55]);
        $this->ponerNotas($ficha, $this->curso($ficha, 'Lectura'), [80, 90, 100, 10]);

        $this->pedir($marta, "alumnos/$ana/notas");

        $this->assertResponseStatus(200);
        $this->assertSame(3, $this->cuerpo()['unidades'], 'Las del grado');
        $this->assertSame([
            ['nombre' => 'Lectura', 'notas' => [80, 90, 100], 'promedio' => 90, 'especial' => false],
            ['nombre' => 'Práctica Supervisada', 'notas' => [15, 15, 15, 55], 'promedio' => null, 'especial' => true],
        ], $this->cuerpo()['cursos']);
    }

    /** Regla 4 */
    public function testElDocenteVeYCargaLaCuartaFaseEnUnGradoDeTres()
    {
        list($mario, $clase, $ana, $ficha) = $this->docenteConClase('Ana', 3);
        $this->marcar($clase, 'Seminario');
        $this->ponerNotas($ficha, $clase, [15, 15, 15, null]);

        $this->json('PUT', "/mobile/v2/docente/clases/$clase/notas/4", ['notas' => [['alumno' => $ana, 'nota' => 55]]], [
            'Authorization' => 'Bearer ' . $this->token($mario),
        ]);
        $this->assertResponseStatus(200);
        $cargada = $this->cuerpo();
        $this->pedir($mario, "docente/clases/$clase/notas");

        $this->assertSame($cargada, $this->cuerpo());
        $this->assertSame([true, 4], [$cargada['especial'], $cargada['unidades']]);
        $this->assertSame([[15, 15, 15, 55], null], [$cargada['alumnos'][0]['notas'], $cargada['alumnos'][0]['promedio']]);
        $this->assertEquals(55, DB::table('notas')->where('docente_curso_id', $clase)->value('nota4'));
    }

    private function especial($ficha)
    {
        $clase = $this->curso($ficha, 'x');
        $this->marcar($clase, 'Práctica Supervisada');

        return $clase;
    }

    private function marcar($clase, $nombre)
    {
        DB::table('cursos')->where('id', $this->cursoDe($clase))->update(['nombre' => $nombre, 'afecta_promedio' => 0]);
    }
}
