<?php

use App\Movil\Datos\AlmacenEnSpaces;
use App\Movil\Nucleo\Entregas\Almacen;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';
require_once __DIR__ . '/EntregasDePrueba.php';

/** Reglas 108 a 115 de la etapa 7: las entregas se abren con un enlace que vence. */
class AbrirArchivoTest extends TestCase
{
    use DatabaseTransactions;
    use CursosDePrueba;
    use EntregasDePrueba;
    use FamiliaDePrueba {
        setUp as prepararFamilia;
    }

    const GUARDADO = 'http://archivos/gam/tasks/ensayo__1797189815.pdf';

    protected function setUp()
    {
        $this->prepararFamilia();
        $this->usarAlmacenDePrueba();
    }

    public function testElAlumnoYSuDocenteRecibenUnEnlaceDeCincoMinutos()
    {
        list($mario, $tarea, $ana) = $this->tareaEntregada();

        foreach ([[$ana, "tareas/$tarea/entrega/archivo"], [$mario, "docente/tareas/$tarea/entregas/$ana/archivo"]] as list($quien, $ruta)) {
            $antes = time();
            $this->pedir($quien, $ruta);

            $this->assertResponseStatus(200);
            $vence = (new DateTimeImmutable($this->cuerpo()['vence_en']))->getTimestamp();
            $this->assertEquals(self::GUARDADO . "?vence=$vence", $this->cuerpo()['direccion']);
            $this->assertGreaterThanOrEqual($antes + 300, $vence);
            $this->assertLessThanOrEqual(time() + 300, $vence);
        }
    }

    public function testEnLaAppNadieMasLoRecibe()
    {
        list($mario, $tarea, $ana, $encargado) = $this->tareaEntregada();
        $luis = $this->hermano('Luis');
        $otroDocente = $this->crearPersona('Rosa', 3);

        $this->pedir($luis, "tareas/$tarea/entrega/archivo");
        $this->comprobarError(404, 'tarea_no_encontrada');
        $this->pedir($otroDocente, "docente/tareas/$tarea/entregas/$ana/archivo");
        $this->comprobarError(404, 'tarea_no_encontrada');
        $this->pedir($mario, "docente/tareas/$tarea/entregas/$luis/archivo");
        $this->comprobarError(404, 'alumno_no_encontrado');
        foreach ([[$encargado, "tareas/$tarea/entrega/archivo"], [$ana, "docente/tareas/$tarea/entregas/$ana/archivo"]] as list($quien, $ruta)) {
            $this->pedir($quien, $ruta);
            $this->comprobarError(403, 'sin_permiso');
        }
        $this->json('GET', "/mobile/v2/tareas/$tarea/entrega/archivo");
        $this->comprobarError(401, 'sesion_invalida');
    }

    public function testSinArchivoLoDice()
    {
        foreach ([['status' => 0, 'path' => null], ['path' => '']] as $cambios) {
            list($mario, $tarea, $ana) = $this->tareaEntregada($cambios);
            $this->pedir($ana, "tareas/$tarea/entrega/archivo");
            $this->comprobarError(409, 'sin_entrega');
            $this->pedir($mario, "docente/tareas/$tarea/entregas/$ana/archivo");
            $this->comprobarError(409, 'alumno_sin_entrega');
        }
    }

    public function testEnLaWebLaAbrenElAlumnoSuEncargadoYSuDocente()
    {
        list($mario, $tarea, $ana, $encargado) = $this->tareaEntregada();

        foreach ([$ana, $encargado, $mario] as $quien) {
            $this->abrirEnLaWeb($quien, $tarea);
            $this->assertResponseStatus(302);
            $this->assertStringStartsWith(self::GUARDADO . '?vence=', $this->response->headers->get('Location'));
        }
    }

    public function testEnLaWebNadieMasLaAbre()
    {
        list(, $tarea, $ana) = $this->tareaEntregada();
        $exEncargado = $this->crearPersona('Ex', 6);
        $this->vincular($ana, $exEncargado, ['deleted_at' => '2026-02-01 00:00:00']);
        $noEncargado = $this->crearPersona('Tío', 6);
        $this->vincular($ana, $noEncargado, ['es_encargado' => 0]);
        $otros = [$this->hermano('Luis'), $this->familia('Eva')[0], $exEncargado, $noEncargado];
        // Administración, secretaría y otro docente
        foreach ([1, 2, 3] as $rol) {
            $otros[] = $this->crearPersona("Rol $rol", $rol);
        }

        foreach ($otros as $quien) {
            $this->abrirEnLaWeb($quien, $tarea);
            $this->assertResponseStatus(404);
        }
    }

    public function testEnLaWebSinSesionNoSeAbre()
    {
        list(, $tarea) = $this->tareaEntregada();

        $this->get('ws/web/entregas/' . $this->asignacionDe($tarea) . '/archivo');

        $this->assertNotContains('archivos/gam', (string) $this->response->headers->get('Location'));
        $this->assertNotEquals(200, $this->response->getStatusCode());
    }

    public function testElEnlaceVaFirmadoYVence()
    {
        $inicio = rtrim(env('DO_SPACES_ENDPOINT_CDN'), '/');
        $almacen = new AlmacenEnSpaces('private', 'http://afuera:9000');

        $enlace = $almacen->enlace("$inicio/tasks/año nuevo.pdf", new DateTimeImmutable('+5 minutes'));

        $this->assertStringStartsWith('http://afuera:9000/gam/tasks/a%C3%B1o%20nuevo.pdf?', $enlace);
        parse_str(parse_url($enlace, PHP_URL_QUERY), $firma);
        $this->assertNotEmpty($firma['X-Amz-Signature']);
        $this->assertLessThanOrEqual(300, $firma['X-Amz-Expires']);
        $this->assertGreaterThan(290, $firma['X-Amz-Expires']);
        // Lo que no está en este almacén no se puede firmar
        $this->assertEquals('http://otro/a.pdf', $almacen->enlace('http://otro/a.pdf', new DateTimeImmutable('+5 minutes')));
    }

    public function testSeGuardaPrivadoSoloSiLaAppAnteriorEstaApagada()
    {
        foreach ([[true, 'private'], ['', 'public']] as list($apagada, $esperada)) {
            config(['movil.apagar_app_anterior' => $apagada, 'movil.almacen_visible' => null]);
            $this->app->forgetInstance(Almacen::class);
            $almacen = $this->app->make(Almacen::class);
            $this->assertInstanceOf(AlmacenEnSpaces::class, $almacen);
            $this->assertAttributeEquals($esperada, 'visibilidad', $almacen);
        }
    }

    public function testLaDireccionLocalNoSeAceptaEnUnServidor()
    {
        $this->app->forgetInstance(Almacen::class);
        config(['movil.almacen_visible' => 'http://{servidor}:9000']);

        $this->setExpectedException(RuntimeException::class, 'MOVIL_ALMACEN_VISIBLE');
        $this->app->make(Almacen::class);
    }

    /** @return array [docente, tarea suya, alumno que la entregó, encargado del alumno] */
    private function tareaEntregada(array $cambios = [])
    {
        $docente = $this->crearPersona('Mario', 3);
        list($encargado, $alumno, $ficha) = $this->familia();
        $unidad = $this->unidad($this->curso($ficha, 'Lectura', ['user_id' => $docente]));
        $tarea = $this->tareaAbierta($this->tema($unidad, 'Tema'));
        $this->asignar($tarea, $alumno, $cambios + ['status' => 2, 'path' => self::GUARDADO, 'delivered_at' => '2026-12-10 09:06:00']);

        return [$docente, $tarea, $alumno, $encargado];
    }

    private function abrirEnLaWeb($usuarioId, $tarea)
    {
        $this->actingAs(User::find($usuarioId));
        $this->get('ws/web/entregas/' . $this->asignacionDe($tarea) . '/archivo');
    }

    private function asignacionDe($tarea)
    {
        return DB::table('assigned_tasks')->where('task_id', $tarea)->value('id');
    }
}
