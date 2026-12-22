<?php

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/../Movil/ClasesDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Pruebas de caracterización: quién ve y quién carga HOY las notas de una clase en la web. Ver PermisosDeHoyTest. */
class NotasQuienEntraHoyTest extends TestCase
{
    use ClasesDePrueba;
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    const SIN_PERMISO = 'Usted no tiene permitido ver el contenido.';

    /** El rechazo de hoy es una página con estado 200, no un 403. */
    public function testAsignarNotasSoloAdministracionYDocentes()
    {
        foreach ([2, 5, 7] as $rol) {
            $this->comoRol($rol)->post('ws/web/asignarnotas', ['notas' => '[]']);

            $this->assertResponseStatus(200);
            $this->see(self::SIN_PERMISO);
        }
    }

    public function testVerNotasDeUnaClasePropia()
    {
        list($mario, $clase) = $this->docenteConClase();

        $this->assertTrue($this->veNotas(User::find($mario), $clase));
    }

    public function testAdministracionVeLasNotasDeCualquierClase()
    {
        list(, $clase) = $this->docenteConClase();

        $this->assertTrue($this->veNotas($this->usuario(1), $clase));
    }

    public function testNadieMasVeLasNotasDeUnaClase()
    {
        list(, $clase) = $this->docenteConClase();

        foreach ([2, 3, 5, 7] as $rol) {
            $this->assertFalse($this->veNotas($this->usuario($rol), $clase), "Rol $rol");
        }
    }

    public function testDarLaMismaMateriaNoAlcanzaParaVerLasNotasDeOtraClase()
    {
        list(, $clase, , $ficha) = $this->docenteConClase();
        $otra = $this->usuario(3);
        DB::table('docente_cursos')->insert([
            'ciclo_grado_id' => $this->seccionDe($ficha), 'curso_id' => $this->cursoDe($clase),
            'user_id' => $otra->id, 'estado' => 1, 'periodo' => 2,
        ]);

        $this->assertFalse($this->veNotas($otra, $clase));
        $this->assertResponseStatus(403);
    }

    private function veNotas(User $usuario, $clase)
    {
        $this->actingAs($usuario)->get('ws/web/consultarnotasxcurso/' . Hashids::encode($clase));

        return $this->cuerpo()['result'];
    }
}
