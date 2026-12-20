<?php

use App\Movil\Http\HojaDeCodigos;
use App\Movil\Nucleo\Activacion\GenerarHoja;
use App\Movil\Nucleo\Rechazo;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

/** La pantalla Gestión > Acceso a la app y la hoja con los códigos. */
class AccesoTest extends TestCase
{
    use DatabaseTransactions;

    const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest', 'HTTP_ACCEPT' => 'application/json'];

    private $cicloId;

    protected function setUp()
    {
        parent::setUp();
        if (DB::connection()->getDatabaseName() !== 'gam_pruebas') {
            $this->fail('Estas pruebas solo corren en gam_pruebas. Usa backend/probar.sh');
        }
        config(['movil.codigo_colegio' => '1001']);
        $this->cicloId = DB::table('ciclos')->insertGetId(['ciclo' => 2026, 'activo' => 1]);
        DB::table('parametros')->insert([
            ['categoria' => 'INSTITUCION', 'parametro' => 'ESTABLECIMIENTO', 'valor' => 'Liceo Horizonte'],
            ['categoria' => 'INSTITUCION', 'parametro' => 'NIVEL_12.ESTABLECIMIENTO', 'valor' => 'Instituto Aurora'],
        ]);
    }

    public function testSoloEntranAdministracionYSecretaria()
    {
        $seccion = $this->crearSeccion();
        $alumno = $this->inscribir($seccion, 'Ana');
        $rutas = [
            ['GET', 'pantalla'], ['GET', "ciclos/$this->cicloId/secciones"], ['GET', "secciones/$seccion/familias"],
            ['GET', 'personas?texto=ana'], ['POST', "secciones/$seccion/hoja"], ['POST', "personas/$alumno/codigo"],
        ];
        foreach ($rutas as list($metodo, $ruta)) {
            $this->call($metodo, "/acceso-app/$ruta", [], [], [], self::AJAX);
            $this->assertResponseStatus(401);
        }
        foreach ([3, 4, 5, 6, 7] as $rol) {
            $this->entrarComo($rol);
            foreach ($rutas as list($metodo, $ruta)) {
                $this->call($metodo, "/acceso-app/$ruta", [], [], [], self::AJAX);
                $this->assertResponseStatus(403);
            }
        }
        $this->assertEquals(0, DB::table('codigos_activacion')->count());

        foreach ([1, 2] as $rol) {
            $this->entrarComo($rol);
            foreach (array_slice($rutas, 0, 4) as list($metodo, $ruta)) {
                $this->call($metodo, "/acceso-app/$ruta", [], [], [], self::AJAX);
                $this->assertResponseStatus(200);
            }
        }
    }

    public function testSoloOfreceElCicloActualYElSiguiente()
    {
        $actual = (int) date('Y');
        $casos = [
            // ciclos que existen => opciones que salen, y si hay algo que elegir
            [[$actual - 1, $actual, $actual + 1, $actual + 2], ["$actual (actual)", (string) ($actual + 1)], true],
            [[$actual - 1, $actual], ["$actual (actual)"], false],
            [[$actual - 1], [], false],
        ];
        $this->entrarComo(2);
        foreach ($casos as list($existen, $opciones, $hayQueElegir)) {
            DB::table('ciclos')->update(['activo' => 0]);
            foreach ($existen as $ciclo) {
                DB::table('ciclos')->insert(['ciclo' => $ciclo, 'activo' => 1]);
            }

            $this->call('GET', '/acceso-app/pantalla', [], [], [], self::AJAX);
            $html = $this->response->getContent();

            $this->assertSame(1, preg_match('~<select[^>]*id="acceso-ciclo".*?</select>~s', $html, $filtro));
            preg_match_all('~<option[^>]*>([^<]*)</option>~', $filtro[0], $textos);
            $this->assertSame($opciones, $textos[1]);
            $this->assertSame(!$hayQueElegir, strpos($html, 'hidden" id="acceso-elegir-ciclo"') !== false);
            $this->assertSame(!$opciones, strpos($html, "Falta crear el ciclo $actual") !== false);
        }
    }

    public function testOtraPaginaNoPuedeGenerarCodigosEnNombreDeSecretaria()
    {
        $alumno = $this->inscribir($this->crearSeccion(), 'Ana');
        $this->entrarComo(2);

        $this->call('POST', "/acceso-app/personas/$alumno/codigo");

        $this->assertResponseStatus(403);
        $this->assertEquals(0, DB::table('codigos_activacion')->count());
    }

    public function testLaHojaTraeUnCodigoPorPersonaQueSirveEnLaApp()
    {
        $seccion = $this->crearSeccion();
        $ana = $this->inscribir($seccion, 'Ana');
        $marta = $this->encargar($ana, 'Marta');

        $hoja = $this->generar($seccion);

        $this->assertEquals([$ana, $marta], array_keys($hoja['codigos']));
        $this->json('POST', '/mobile/v2/activaciones/consulta', ['codigo' => $hoja['codigos'][$marta]]);
        $this->assertResponseStatus(200);
        $this->seeJson(['nombre' => 'Marta P.']);
    }

    public function testUnEncargadoConHijosEnDosSeccionesConservaSuCodigo()
    {
        $tercero = $this->crearSeccion();
        $quinto = $this->crearSeccion('Quinto');
        $marta = $this->encargar($this->inscribir($tercero, 'Ana'), 'Marta');
        $luis = $this->inscribir($quinto, 'Luis');
        $this->vincular($luis, $marta);

        $primera = $this->generar($tercero);
        $segunda = $this->generar($quinto);

        $this->assertEquals([$luis], array_keys($segunda['codigos']));
        $this->json('POST', '/mobile/v2/activaciones/consulta', ['codigo' => $primera['codigos'][$marta]]);
        $this->assertResponseStatus(200);
        $this->assertContains('Ya tiene un código vigente', app(HojaDeCodigos::class)->deSeccion($segunda));
    }

    public function testUnEncargadoConDosHijosEnLaSeccionRecibeUnSoloPapel()
    {
        $seccion = $this->crearSeccion();
        $marta = $this->encargar($this->inscribir($seccion, 'Ana'), 'Marta');
        $this->vincular($this->inscribir($seccion, 'Luis'), $marta);

        $hoja = $this->generar($seccion);
        $html = app(HojaDeCodigos::class)->deSeccion($hoja);

        $this->assertCount(3, $hoja['codigos']);
        $this->assertEquals(1, substr_count($html, $hoja['codigos'][$marta]));
        $this->assertContains('Encargado de Ana y Luis', $html);
        $this->assertContains('Su papel está junto al de Ana', $html);
    }

    public function testLaCasillaCambiaLosVigentesPeroNoLasCuentasActivas()
    {
        $seccion = $this->crearSeccion();
        $ana = $this->inscribir($seccion, 'Ana');
        $luis = $this->inscribir($seccion, 'Luis');
        $primera = $this->generar($seccion);
        DB::table('codigos_activacion')->where('user_id', $luis)->update(['usado_en' => date('Y-m-d H:i:s')]);

        $this->comprobarRechazo(Rechazo::NADIE_SIN_CODIGO, $seccion);
        $segunda = $this->generar($seccion, true);

        $this->assertEquals([$ana], array_keys($segunda['codigos']));
        $this->json('POST', '/mobile/v2/activaciones/consulta', ['codigo' => $primera['codigos'][$ana]]);
        $this->assertResponseStatus(404);
    }

    public function testUnCodigoVencidoSeVuelveAGenerar()
    {
        $seccion = $this->crearSeccion();
        $ana = $this->inscribir($seccion, 'Ana');
        $this->generar($seccion);
        DB::table('codigos_activacion')->update(['vence_en' => date('Y-m-d H:i:s', time() - 1)]);

        $this->assertEquals([$ana], array_keys($this->generar($seccion)['codigos']));
    }

    public function testNoSalenAlumnosDeBajaNiQuienNoEstaMarcadoComoEncargado()
    {
        $seccion = $this->crearSeccion();
        $ana = $this->inscribir($seccion, 'Ana');
        $this->inscribir($seccion, 'Baja', 2);
        $this->inscribir($seccion, 'Borrada', 1, ['deleted_at' => '2026-01-01 00:00:00']);
        $this->encargar($ana, 'Tio', ['es_encargado' => 0]);
        $this->encargar($ana, 'Anterior', ['deleted_at' => '2026-01-01 00:00:00']);

        $this->assertEquals([$ana], array_keys($this->generar($seccion)['codigos']));
    }

    public function testDosEncargadosMarcadosRecibenCadaUnoSuCodigo()
    {
        $seccion = $this->crearSeccion();
        $ana = $this->inscribir($seccion, 'Ana');
        $marta = $this->encargar($ana, 'Marta');
        $jose = $this->encargar($ana, 'José');

        $hoja = $this->generar($seccion);
        $html = app(HojaDeCodigos::class)->deSeccion($hoja);

        $this->assertCount(3, array_unique($hoja['codigos']));
        foreach ([$ana, $marta, $jose] as $id) {
            $this->assertEquals(1, substr_count($html, $hoja['codigos'][$id]));
        }
    }

    public function testQuedaElHistorialDeQuienGeneroCadaCodigo()
    {
        $alumno = $this->inscribir($this->crearSeccion(), 'Ana');
        $autores = [$this->entrarComo(2)];
        $this->generarPorWeb("personas/$alumno/codigo");
        $autores[] = $this->entrarComo(1);
        $this->generarPorWeb("personas/$alumno/codigo");

        $historial = DB::table('codigos_generados')->where('user_id', $alumno)->orderBy('id')->pluck('generado_por');
        $this->assertEquals($autores, $historial->all());
    }

    public function testLaHojaLlegaComoPdfYNoSeGuardaEnElNavegador()
    {
        $seccion = $this->crearSeccion();
        for ($i = 0; $i < 12; $i++) {
            $this->encargar($this->inscribir($seccion, "Alumno$i"), "Encargado$i");
        }
        $this->entrarComo(2);

        $this->generarPorWeb("secciones/$seccion/hoja");

        $this->assertStringStartsWith('%PDF', $this->response->getContent());
        $this->assertContains('no-store', $this->response->headers->get('Cache-Control'));
        // 12 filas, de a 5 por página
        $this->assertEquals(3, preg_match_all('#/Type /Page\b#', $this->response->getContent()));
    }

    public function testElPapelLlevaLoQueHaceFaltaParaEntrar()
    {
        $seccion = $this->crearSeccion('Cuarto', 12);
        $ana = $this->inscribir($seccion, '<b>Ana</b>');

        $html = app(HojaDeCodigos::class)->deSeccion($this->generar($seccion));

        foreach (['Instituto Aurora', '1001', '&lt;b&gt;Ana&lt;/b&gt; Pérez', date('d/m/Y', strtotime('+30 days'))] as $dato) {
            $this->assertContains($dato, $html);
        }
        $this->assertNotContains('<b>Ana</b>', $html);
    }

    public function testSinElCodigoDelColegioNoSeGeneraNada()
    {
        config(['movil.codigo_colegio' => null]);
        $seccion = $this->crearSeccion();
        $this->inscribir($seccion, 'Ana');
        $this->entrarComo(2);

        $this->call('POST', "/acceso-app/secciones/$seccion/hoja", [], [], [], self::AJAX);

        $this->assertResponseStatus(409);
        $this->seeJson(['codigo' => 'sin_codigo_de_colegio']);
        $this->assertEquals(0, DB::table('codigos_activacion')->count());
    }

    public function testSiElPdfFallaLosPapelesAnterioresSiguenSirviendo()
    {
        $seccion = $this->crearSeccion();
        $ana = $this->inscribir($seccion, 'Ana');
        $codigo = $this->generar($seccion)['codigos'][$ana];
        $rota = $this->getMockBuilder(HojaDeCodigos::class)->setMethods(['pdf'])->getMock();
        $rota->method('pdf')->willThrowException(new RuntimeException('sin memoria'));
        $this->app->instance(HojaDeCodigos::class, $rota);
        $this->entrarComo(2);

        $this->call('POST', "/acceso-app/personas/$ana/codigo", [], [], [], self::AJAX);
        $this->assertResponseStatus(500);

        $this->json('POST', '/mobile/v2/activaciones/consulta', ['codigo' => $codigo]);
        $this->assertResponseStatus(200);
    }

    public function testNoHayCodigoParaDocentesNiSeccionesInventadas()
    {
        $docente = $this->crearPersona('Docente', 3);
        $this->entrarComo(1);

        $this->call('POST', "/acceso-app/personas/$docente/codigo", [], [], [], self::AJAX);
        $this->assertResponseStatus(422);
        $this->call('POST', '/acceso-app/secciones/999999999/hoja', [], [], [], self::AJAX);
        $this->assertResponseStatus(404);
    }

    public function testBuscaPorNombreApellidoOCarnetYDiceQuienEs()
    {
        $seccion = $this->crearSeccion();
        $ana = $this->inscribir($seccion, 'Ana Lucía', 1, [], ['carnet' => 'X-77']);
        $marta = $this->encargar($ana, 'Marta');
        $this->crearPersona('Ana Docente', 3);
        $this->entrarComo(2);

        $this->assertEquals([[$ana, 'Alumno, Tercero A Primaria 2026']], $this->buscar('perez lucia'));
        $this->assertEquals([[$ana, 'Alumno, Tercero A Primaria 2026']], $this->buscar('x-77'));
        $this->assertEquals([[$marta, 'Encargado de Ana Lucía Pérez']], $this->buscar('marta'));
        $this->assertEquals([], $this->buscar('100%'));
        $this->call('GET', '/acceso-app/personas', ['texto' => 'an'], [], [], self::AJAX);
        $this->assertResponseStatus(422);
    }

    public function testNoUsaMasDeCincoConsultasAunqueLaSeccionSeaGrande()
    {
        $seccion = $this->crearSeccion();
        for ($i = 0; $i < 30; $i++) {
            $this->encargar($this->inscribir($seccion, "Alumno$i"), "Encargado$i");
        }
        $this->entrarComo(2);
        $rutas = [
            ['GET', "secciones/$seccion/familias"], ['GET', 'personas?texto=encargado'], ['POST', "secciones/$seccion/hoja"],
        ];
        foreach ($rutas as list($metodo, $ruta)) {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->call($metodo, "/acceso-app/$ruta", [], [], [], self::AJAX);
            $this->assertResponseStatus(200);
            $this->assertLessThanOrEqual(5, count(DB::getQueryLog()), $ruta);
        }
    }

    private function generar($seccionId, $cambiarVigentes = false)
    {
        return app(GenerarHoja::class)->ejecutar($seccionId, $cambiarVigentes, null);
    }

    private function generarPorWeb($ruta)
    {
        $this->call('POST', "/acceso-app/$ruta", [], [], [], self::AJAX);
        $this->assertResponseStatus(200);
    }

    private function buscar($texto)
    {
        $this->call('GET', '/acceso-app/personas', ['texto' => $texto], [], [], self::AJAX);
        $this->assertResponseStatus(200);

        return array_map(function ($persona) {
            return [$persona['id'], $persona['detalle']];
        }, json_decode($this->response->getContent(), true));
    }

    private function comprobarRechazo($motivo, $seccionId)
    {
        try {
            $this->generar($seccionId);
        } catch (Rechazo $rechazo) {
            $this->assertEquals($motivo, $rechazo->motivo());

            return;
        }
        $this->fail("Debía rechazar con $motivo");
    }

    private function entrarComo($rol)
    {
        $id = $this->crearPersona("Rol $rol", $rol);
        $this->actingAs(User::find($id));

        return $id;
    }

    private function crearSeccion($grado = 'Tercero', $nivel = 2)
    {
        return DB::table('ciclo_grados')->insertGetId([
            'ciclo_id' => $this->cicloId,
            'grado_id' => DB::table('grados')->insertGetId(['nombre' => $grado, 'nivel' => $nivel]),
            'seccion_id' => DB::table('secciones')->insertGetId(['letra' => 'A']),
        ]);
    }

    private function inscribir($seccionId, $nombres, $estado = 1, array $ficha = [], array $persona = [])
    {
        $id = $this->crearPersona($nombres, 5, $persona);
        DB::table('ficha_inscripciones')->insert($ficha + [
            'estudiante_id' => $id, 'user_id' => $id, 'ciclo_grado_id' => $seccionId, 'estado' => $estado,
        ]);

        return $id;
    }

    private function encargar($alumnoId, $nombres, array $vinculo = [])
    {
        $id = $this->crearPersona($nombres, 6);
        $this->vincular($alumnoId, $id, $vinculo);

        return $id;
    }

    private function vincular($alumnoId, $encargadoId, array $vinculo = [])
    {
        DB::table('user_parents')->insert($vinculo + [
            'user_id' => $alumnoId, 'parent_id' => $encargadoId, 'parentesco' => 2, 'es_encargado' => 1,
            'created_at' => '2026-01-01 00:00:00',
        ]);
    }

    private function crearPersona($nombres, $rol, array $cambios = [])
    {
        return DB::table('users')->insertGetId($cambios + [
            'first_name' => $nombres, 'last_name' => 'Pérez', 'role' => $rol,
            'fecha_nacimiento' => '1990-01-01', 'genero' => 0,
        ]);
    }
}
