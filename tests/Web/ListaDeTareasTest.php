<?php

use App\Movil\Nucleo\Docencia\VerClasesConTareas;
use App\Movil\Nucleo\Sesiones\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/CursosDePrueba.php';
require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** W-11: elegir clase y unidad, y ver sus temas y tareas con los números de cada una. */
class ListaDeTareasTest extends TestCase
{
    use CursosDePrueba;
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    const PASADA = '2020-01-01 08:00:00';
    const FUTURA = '2037-01-01 08:00:00';

    private $docente;
    private $ana;
    private $ficha;
    private $clase;

    public function setUp()
    {
        parent::setUp();
        $this->docente = $this->usuario(3);
        list(, $this->ana, $this->ficha) = $this->familia();
        $this->clase = $this->curso($this->ficha, 'Lectura', ['user_id' => $this->docente->id]);
    }

    public function testVeSoloSusClasesActivasConSusUnidadesAbiertas()
    {
        $unidad = $this->unidad($this->clase);
        $this->unidad($this->clase, 'Cerrada', ['open' => 0]);
        $this->curso($this->ficha, 'De otro', ['user_id' => $this->usuario(3)->id]);
        $this->curso($this->ficha, 'Desactivada', ['user_id' => $this->docente->id, 'estado' => 0]);
        $sinUnidades = $this->curso($this->ficha, 'Matemática', ['user_id' => $this->docente->id]);

        $grado = ['id' => (int) $this->seccionDe($this->ficha), 'nombre' => 'Tercero A'];
        $this->assertSame(['ciclo' => $this->anio(), 'clases' => [
            ['id' => $this->clase, 'nombre' => 'Lectura', 'grado' => $grado, 'unidad_inicial' => $unidad, 'unidades' => [
                ['id' => $unidad, 'nombre' => 'Unidad 1', 'por_calificar' => 0],
            ]],
            ['id' => $sinUnidades, 'nombre' => 'Matemática', 'grado' => $grado, 'unidad_inicial' => null, 'unidades' => []],
        ]], $this->ver('clases'));
    }

    /** La pantalla arma el selector de grado en el orden en que llegan las clases. */
    public function testLasClasesVanPorNivelGradoYSeccionYDespuesPorCurso()
    {
        $this->curso($this->ficha, 'Artes', ['user_id' => $this->docente->id]);
        $fichaDeOtroGrado = $this->inscribir($this->crearPersona('Eva', 5), $this->anio(), 1, false, 3);
        $this->curso($fichaDeOtroGrado, 'Ciencias', ['user_id' => $this->docente->id]);
        $otraSeccion = $this->seccionDe($fichaDeOtroGrado);
        $otroGrado = DB::table('ciclo_grados')->where('id', $otraSeccion)->value('grado_id');
        $seccion = $this->seccionDe($this->ficha);

        $this->assertEquals([[$seccion, 'Artes'], [$seccion, 'Lectura'], [$otraSeccion, 'Ciencias']], $this->gradosYCursos());

        DB::table('grados')->where('id', $otroGrado)->update(['nivel' => 1]);
        $this->assertEquals([[$otraSeccion, 'Ciencias'], [$seccion, 'Artes'], [$seccion, 'Lectura']], $this->gradosYCursos());
    }

    public function testSinClasesNoEsUnError()
    {
        $this->docente = $this->usuario(3);

        $this->assertSame(['ciclo' => null, 'clases' => []], $this->ver('clases'));
    }

    public function testAbreEnLaUnidadMasAvanzadaConUnaTareaQueYaEmpezo()
    {
        $unidades = [];
        foreach ([1, 2, 3, 4] as $numero) {
            $unidades[$numero] = $this->unidad($this->clase, "Unidad $numero");
        }
        $this->assertSame($unidades[1], $this->unidadInicial());

        $this->tarea($this->tema($unidades[3], 'Tema'), 'Futura', ['active_since' => self::FUTURA]);
        $this->assertSame($unidades[1], $this->unidadInicial());

        $this->tarea($this->tema($unidades[1], 'Tema'), 'Vieja', ['active_since' => self::PASADA]);
        $this->tarea($this->tema($unidades[2], 'Tema'), 'Empezada', ['active_since' => self::PASADA]);
        $this->tarea($this->tema($unidades[4], 'Tema'), 'Borrada', ['active_since' => self::PASADA, 'deleted_at' => self::PASADA]);
        $this->assertSame($unidades[2], $this->unidadInicial());
    }

    /** La hora la pone PHP: en local, MySQL va 6 horas adelantado. */
    public function testUnaTareaEmpiezaASuHoraExacta()
    {
        $primera = $this->unidad($this->clase);
        $segunda = $this->unidad($this->clase, 'Unidad 2');
        $this->tarea($this->tema($segunda, 'Tema'), 'Ensayo', ['active_since' => $this->anio() . '-06-10 08:00:00']);
        $inicialA = function ($hora) {
            $quien = new Usuario($this->docente->id, 'Mario', 'Ruiz', null, 3);
            $cuando = new DateTimeImmutable($this->anio() . '-06-10 ' . $hora);

            return app(VerClasesConTareas::class)->ejecutar($quien, $cuando)['clases'][0]->unidadInicial()->id;
        };

        $this->assertSame([$primera, $segunda], [$inicialA('07:59:59'), $inicialA('08:00:00')]);
    }

    public function testCadaTemaYTareaDicenSusNumeros()
    {
        $unidad = $this->unidad($this->clase);
        $tema = $this->tema($unidad, 'La célula');
        $vacio = $this->tema($unidad, 'Sin tareas');
        $ensayo = $this->tarea($tema, 'Ensayo');
        $mapa = $this->tarea($tema, 'Mapa', ['value' => 5.5]);
        $this->asignar($ensayo, $this->ana, ['status' => 3, 'score' => 8]);
        $this->asignar($ensayo, $this->hermano('Luis'), ['status' => 2]);
        $this->asignar($ensayo, $this->hermano('Sara'));

        $edicion = [
            'instrucciones' => 'Leer', 'acepta_atrasos' => false,
            'abre' => '2026-12-01T08:00:00', 'vence' => '2026-12-18T23:59:59',
        ];
        $comun = ['abre' => '01/12/2026 08:00', 'vence' => '18/12/2026 23:59'];
        $this->assertEquals([
            ['id' => $tema, 'titulo' => 'La célula', 'descripcion' => 'Partes', 'creditos' => 30, 'creditos_usados' => 15.5, 'tareas' => [
                $comun + ['id' => $ensayo, 'titulo' => 'Ensayo', 'valor' => 10, 'asignados' => 3, 'entregaron' => 2, 'por_calificar' => 1,
                    'edicion' => $edicion + ['calificadas' => 1]],
                $comun + ['id' => $mapa, 'titulo' => 'Mapa', 'valor' => 5.5, 'asignados' => 0, 'entregaron' => 0, 'por_calificar' => 0,
                    'edicion' => $edicion + ['calificadas' => 0]],
            ]],
            ['id' => $vacio, 'titulo' => 'Sin tareas', 'descripcion' => 'Partes', 'creditos' => 30, 'creditos_usados' => 0, 'tareas' => []],
        ], $this->ver("unidades/$unidad/temas")['temas']);
        $this->assertSame(1, $this->porCalificar());
    }

    public function testElRetiradoNoCuentaYLaTareaRepetidaCuentaUnaVez()
    {
        $unidad = $this->unidad($this->clase);
        $tema = $this->tema($unidad, 'Tema');
        $retirado = $this->crearPersona('Retirado', 5);
        $this->inscribir($retirado, $this->anio(), 2);
        $luis = $this->hermano('Luis');
        foreach (['Ensayo', 'Mapa'] as $titulo) {
            $tarea = $this->tarea($tema, $titulo);
            $this->asignar($tarea, $retirado, ['status' => 2]);
            // Asignada dos veces: vale la más avanzada, que ya tiene nota
            $this->asignar($tarea, $this->ana, ['status' => 2]);
            $this->asignar($tarea, $this->ana, ['status' => 3, 'score' => 9]);
            $this->asignar($tarea, $luis, ['status' => 2]);
            $this->asignar($tarea, $luis, ['status' => 2]);
        }

        $ensayo = $this->ver("unidades/$unidad/temas")['temas'][0]['tareas'][0];
        $this->assertSame([2, 2, 1], [$ensayo['asignados'], $ensayo['entregaron'], $ensayo['por_calificar']]);
        $this->assertSame(2, $this->porCalificar());
    }

    public function testLaUnidadAjenaRespondeIgualQueLaQueNoExiste()
    {
        $unidad = $this->unidad($this->clase);
        $this->actingAs($this->usuario(3))->json('GET', "ws/web/tareas-docente/unidades/$unidad/temas");
        $this->comprobarError(404, 'unidad_no_encontrada');
        $ajena = $this->response->getContent();

        $this->json('GET', 'ws/web/tareas-docente/unidades/999999999/temas');

        $this->assertResponseStatus(404);
        $this->assertSame($ajena, $this->response->getContent());
    }

    public function testSoloEntraElDocente()
    {
        $unidad = $this->unidad($this->clase);
        foreach (['clases', "unidades/$unidad/temas"] as $ruta) {
            foreach ([1, 2, 5, 6, 7] as $rol) {
                $this->actingAs($this->usuario($rol))->json('GET', "ws/web/tareas-docente/$ruta");
                $this->assertResponseStatus(403);
            }
        }
    }

    public function testSinSesionNoEntra()
    {
        $this->json('GET', 'ws/web/tareas-docente/clases');

        $this->assertResponseStatus(401);
    }

    /** Con más clases y tareas hace las mismas consultas (B-09). */
    public function testNoUsaMasDeCuatroConsultas()
    {
        for ($i = 0; $i < 5; $i++) {
            $unidad = $this->unidad($this->curso($this->ficha, "Curso $i", ['user_id' => $this->docente->id]));
            $tema = $this->tema($unidad, 'Tema');
            $this->asignar($this->tarea($tema, 'Una'), $this->ana, ['status' => 2]);
            $this->asignar($this->tarea($tema, 'Otra'), $this->ana, ['status' => 2]);
        }
        foreach (['clases', "unidades/$unidad/temas"] as $ruta) {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->ver($ruta);
            $this->assertLessThanOrEqual(4, count(DB::getQueryLog()), $ruta);
        }
    }

    private function ver($ruta)
    {
        $this->actingAs($this->docente)->json('GET', "ws/web/tareas-docente/$ruta");
        $this->assertResponseStatus(200);

        return $this->cuerpo();
    }

    private function gradosYCursos()
    {
        return array_map(function ($clase) {
            return [$clase['grado']['id'], $clase['nombre']];
        }, $this->ver('clases')['clases']);
    }

    private function unidadInicial()
    {
        return $this->ver('clases')['clases'][0]['unidad_inicial'];
    }

    private function porCalificar()
    {
        return $this->ver('clases')['clases'][0]['unidades'][0]['por_calificar'];
    }
}
