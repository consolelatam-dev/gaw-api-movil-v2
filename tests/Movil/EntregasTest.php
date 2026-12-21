<?php

use App\Movil\Datos\EntregasEnMySql;
use App\Movil\Http\TopeDeSubida;
use App\Movil\Nucleo\Entregas\Almacen;
use App\Movil\Nucleo\Entregas\ArchivoRecibido;
use App\Movil\Nucleo\Entregas\Entregas;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;

require_once __DIR__ . '/CursosDePrueba.php';
require_once __DIR__ . '/FamiliaDePrueba.php';

/** Anota lo que se guardaría en Spaces, sin guardar nada. */
class AlmacenDePrueba implements Almacen
{
    public $guardados = [];
    public $borrados = [];
    /** @var callable|null corre mientras "sube" el archivo, para imitar a otro pedido que llega a la vez */
    public $mientrasSube;

    public function guardar($carpeta, $nombre, ArchivoRecibido $archivo)
    {
        $this->guardados[] = "$carpeta/$nombre";
        if ($this->mientrasSube) {
            call_user_func($this->mientrasSube);
        }

        return "http://archivos/gam/$carpeta/$nombre";
    }

    public function borrar($direccion)
    {
        $this->borrados[] = $direccion;
    }
}

/** Reglas 47 a 57 de la etapa 7: el alumno entrega una tarea. */
class EntregasTest extends TestCase
{
    use DatabaseTransactions;
    use CursosDePrueba;
    use FamiliaDePrueba {
        setUp as prepararFamilia;
    }

    const PDF = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n";

    /** @var AlmacenDePrueba */
    private $almacen;
    private $temporales = [];

    protected function setUp()
    {
        $this->prepararFamilia();
        $this->almacen = new AlmacenDePrueba();
        $this->app->instance(Almacen::class, $this->almacen);
    }

    protected function tearDown()
    {
        array_map('unlink', array_filter($this->temporales, 'file_exists'));
        parent::tearDown();
    }

    public function testEntregaYDespuesVeSuArchivo()
    {
        list(, $ana, $ficha) = $this->familia();
        $curso = $this->curso($ficha, 'Lectura');
        $unidad = $this->unidad($curso);
        $tarea = $this->tareaAbierta($this->tema($unidad, 'Tema'));
        $this->asignar($tarea, $ana);

        $this->entregar($ana, $tarea, $this->archivo('mi tarea.pdf', self::PDF));

        $this->assertResponseStatus(201);
        $seccion = DB::table('ciclo_grados')->where('id', $this->seccionDe($ficha))->first();
        $carpeta = "tasks/ciclo-{$this->anio()}/grado-{$seccion->grado_id}/seccion-{$seccion->seccion_id}/curso-{$this->cursoDe($curso)}";
        $cuerpo = $this->cuerpo();
        $this->assertRegExp('#\Ahttp://archivos/gam/' . $carpeta . '/mi_tarea__\d+\.pdf\z#', $cuerpo['direccion']);
        // El nombre sale de la dirección, donde los espacios ya son guiones bajos, como en /mobile
        $this->assertEquals(['entregada', null, 'mi_tarea.pdf'], [$cuerpo['estado'], $cuerpo['nota'], $cuerpo['archivo']]);
        $guardada = DB::table('assigned_tasks')->where('task_id', $tarea)->first();
        $this->assertEquals([2, 'application/pdf', $cuerpo['direccion']], [$guardada->status, $guardada->mime, $guardada->path]);

        $this->pedir($ana, "unidades/$unidad/temas");
        $this->assertEquals($cuerpo['direccion'], $this->cuerpo()['temas'][0]['tareas'][0]['entrega']['direccion']);
    }

    public function testElInscritoEnElAnioSiguienteEntregaEnLaCarpetaDeEseAnio()
    {
        $siguiente = $this->anio() + 1;
        list(, $ana, $ficha) = $this->familia('Ana', $siguiente);
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana);

        $this->entregar($ana, $tarea, $this->archivo('ensayo.pdf', self::PDF));

        $this->assertResponseStatus(201);
        $this->assertStringStartsWith("tasks/ciclo-$siguiente/", $this->almacen->guardados[0]);
    }

    public function testLoAjenoRespondeIgualQueLoQueNoExiste()
    {
        list(, $ana, $ficha) = $this->familia();
        $luis = $this->hermano('Luis');
        $tema = $this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema');
        $deLuis = $this->tareaAbierta($tema);
        $this->asignar($deLuis, $luis);
        $sinAsignar = $this->tareaAbierta($tema);
        $borrada = $this->tareaAbierta($tema, ['deleted_at' => '2026-01-01 00:00:00']);
        $cerrada = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Arte'), 'U', ['open' => 0]), 'Tema'));
        $desactivada = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Coro', ['estado' => 0])), 'Tema'));
        foreach ([$borrada, $cerrada, $desactivada] as $tarea) {
            $this->asignar($tarea, $ana);
        }

        $this->entregar($ana, 999999999, $this->archivo('a.pdf', self::PDF));
        $this->comprobarError(404, 'tarea_no_encontrada');
        $esperada = $this->response->getContent();
        foreach ([$deLuis, $sinAsignar, $borrada, $cerrada, $desactivada] as $tarea) {
            $this->entregar($ana, $tarea, $this->archivo('a.pdf', self::PDF));
            $this->assertResponseStatus(404);
            $this->assertEquals($esperada, $this->response->getContent());
        }
        $this->assertSame([], $this->almacen->guardados);
    }

    public function testSoloElAlumnoEntrega()
    {
        list($encargado, , $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));

        $this->call('POST', "/mobile/v2/tareas/$tarea/entrega", [], [], [], ['HTTP_ACCEPT' => 'application/json']);
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([$encargado, $this->crearPersona('Mario', 3)] as $otro) {
            $this->entregar($otro, $tarea, $this->archivo('a.pdf', self::PDF));
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    public function testLasFechas()
    {
        list(, $ana, $ficha) = $this->familia();
        $tema = $this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema');
        $casos = [
            [['active_since' => $this->hora('+1 hour')], 409, 'todavia_no_abre'],
            [['active_until' => $this->hora('-1 minute')], 409, 'fuera_de_fecha'],
            [['active_until' => $this->hora('-1 minute'), 'accept_delays' => 1], 201, null],
        ];

        foreach ($casos as list($cambios, $estado, $codigo)) {
            $tarea = $this->tareaAbierta($tema, $cambios);
            $this->asignar($tarea, $ana);
            $this->entregar($ana, $tarea, $this->archivo('a.pdf', self::PDF));
            $codigo ? $this->comprobarError($estado, $codigo) : $this->assertResponseStatus($estado);
        }
        $this->assertCount(1, $this->almacen->guardados);
    }

    public function testSeEntregaUnaSolaVez()
    {
        list(, $ana, $ficha) = $this->familia();
        $tema = $this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema');

        foreach ([2, 3] as $numero) {
            $tarea = $this->tareaAbierta($tema);
            $this->asignar($tarea, $ana, ['status' => $numero, 'path' => 'http://archivos/gam/viejo.pdf']);
            $this->entregar($ana, $tarea, $this->archivo('nuevo.pdf', self::PDF));
            $this->comprobarError(409, 'ya_entregada');
            $this->assertEquals('http://archivos/gam/viejo.pdf', DB::table('assigned_tasks')->where('task_id', $tarea)->value('path'));
        }
        $this->assertSame([], $this->almacen->guardados);
    }

    public function testElTipoSeRevisaPorElContenido()
    {
        list(, $ana, $ficha) = $this->familia();
        $tema = $this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');
        $casos = [
            [$this->archivo('virus.pdf', "\x00\x01\x02\x03MZ\x90\x00\xff\xfe"), 422, 'archivo_no_aceptado'],
            [$this->archivo('vacio.pdf', ''), 422, 'archivo_no_aceptado'],
            [null, 422, 'datos_invalidos'],
            [$this->archivo('foto.png', $png), 201, null],
        ];

        foreach ($casos as list($archivo, $estado, $codigo)) {
            $tarea = $this->tareaAbierta($tema);
            $this->asignar($tarea, $ana);
            $this->entregar($ana, $tarea, $archivo);
            $codigo ? $this->comprobarError($estado, $codigo) : $this->assertResponseStatus($estado);
        }
        $this->assertEquals('image/png', DB::table('assigned_tasks')->where('task_id', $tarea)->value('mime'));
    }

    public function testElTamanioDiceCualEsElMaximo()
    {
        $this->app->instance(TopeDeSubida::class, new class extends TopeDeSubida {
            public function bytes()
            {
                return 5000;
            }

            public function pedidoDescartado($bytesDelPedido)
            {
                return $bytesDelPedido > 9000;
            }
        });
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana);
        $grande = $this->archivo('grande.pdf', self::PDF . str_repeat('x', 5000));
        $descartadoPorPhp = new UploadedFile($this->temporal(''), 'foto.jpg', null, null, UPLOAD_ERR_INI_SIZE, true);

        foreach ([$grande, $descartadoPorPhp] as $archivo) {
            $this->entregar($ana, $tarea, $archivo);
            $this->comprobarError(413, 'archivo_muy_grande');
            $this->assertSame(5000, $this->cuerpo()['error']['maximo_bytes']);
        }
        $this->entregar($ana, $tarea, null, ['CONTENT_LENGTH' => '20000000']);
        $this->comprobarError(413, 'archivo_muy_grande');
        $this->assertSame([], $this->almacen->guardados);
    }

    public function testSiLaBaseFallaSeBorraElArchivo()
    {
        $this->app->instance(Entregas::class, new class extends EntregasEnMySql {
            public function marcarEntregada($asignacionId, $direccion, $tipo, DateTimeInterface $ahora)
            {
                throw new RuntimeException('Se cayó MySQL');
            }
        });
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana);

        $this->entregar($ana, $tarea, $this->archivo('a.pdf', self::PDF));

        $this->comprobarError(500, 'error_interno');
        $this->assertCount(1, $this->almacen->borrados);
        $this->assertEquals(0, DB::table('assigned_tasks')->where('task_id', $tarea)->value('status'));
    }

    public function testSiOtroEnvioLlegaPrimeroCuentaSoloEse()
    {
        list(, $ana, $ficha) = $this->familia();
        $tarea = $this->tareaAbierta($this->tema($this->unidad($this->curso($ficha, 'Lectura')), 'Tema'));
        $this->asignar($tarea, $ana);
        $this->almacen->mientrasSube = function () use ($tarea) {
            DB::table('assigned_tasks')->where('task_id', $tarea)->update(['status' => 2, 'path' => 'http://archivos/gam/primero.pdf']);
        };

        $this->entregar($ana, $tarea, $this->archivo('segundo.pdf', self::PDF));

        $this->comprobarError(409, 'ya_entregada');
        $this->assertEquals($this->almacen->borrados, ['http://archivos/gam/' . $this->almacen->guardados[0]]);
        $this->assertEquals('http://archivos/gam/primero.pdf', DB::table('assigned_tasks')->where('task_id', $tarea)->value('path'));
    }

    private function entregar($usuarioId, $tareaId, UploadedFile $archivo = null, array $server = [])
    {
        $this->call('POST', "/mobile/v2/tareas/$tareaId/entrega", [], [], $archivo ? ['archivo' => $archivo] : [], $server + [
            'HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer ' . $this->token($usuarioId),
        ]);
    }

    private function archivo($nombre, $contenido)
    {
        return new UploadedFile($this->temporal($contenido), $nombre, null, strlen($contenido), UPLOAD_ERR_OK, true);
    }

    private function temporal($contenido)
    {
        $ruta = tempnam(sys_get_temp_dir(), 'entrega');
        file_put_contents($ruta, $contenido);
        $this->temporales[] = $ruta;

        return $ruta;
    }

    private function tareaAbierta($temaId, array $cambios = [])
    {
        return $this->tarea($temaId, 'Tarea', $cambios + [
            'active_since' => $this->hora('-1 day'), 'active_until' => $this->hora('+1 day'),
        ]);
    }

    private function hora($cuando)
    {
        return (new DateTimeImmutable($cuando))->format('Y-m-d H:i:s');
    }
}
