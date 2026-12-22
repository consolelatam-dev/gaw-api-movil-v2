<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/** La API vieja /movil no pide sesión (S-01). No confundir con /mobile ni con /mobile/v2. */
class MovilCerradaTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function rutas()
    {
        return [
            'entrar' => ['POST', 'movil/login'],
            'salir' => ['POST', 'movil/logout'],
            'crear falta' => ['POST', 'movil/disciplina/crearfalta'],
            'listar faltas' => ['POST', 'movil/disciplina/faltascreadaspordocente'],
            'avisar a todos' => ['GET', 'movil/disciplina/notificaciones'],
        ];
    }

    /** @dataProvider rutas */
    public function testDefectoRespondeSinSesion($metodo, $ruta)
    {
        $this->call($metodo, $ruta);

        $this->assertNotEquals(404, $this->response->getStatusCode());
    }

    public function testDefectoCualquieraCreaUnaFalta()
    {
        $this->crearFaltaSinSesion();

        $this->assertSame(1, DB::table('faltas')->count());
    }

    public function testDefectoCualquieraLeQuitaLosAvisosAOtro()
    {
        $this->assertNull($this->tokenDespuesDeSalir());
    }

    private function crearFaltaSinSesion()
    {
        list(, $alumno) = $this->familia();
        DB::table('users')->where('id', $alumno)->update(['carnet' => 'C-0001']);
        $datos = ['carnet' => 'C-0001', 'user_id' => $this->crearPersona('Docente', 3), 'descripcion' => 'Llegó tarde'];

        $this->call('POST', 'movil/disciplina/crearfalta', $datos);
    }

    private function tokenDespuesDeSalir()
    {
        $id = $this->crearPersona('Docente', 3);
        DB::table('users')->where('id', $id)->update(['token' => 'token-inventado']);

        $this->call('POST', 'movil/logout', ['id' => $id]);

        return DB::table('users')->where('id', $id)->value('token');
    }
}
