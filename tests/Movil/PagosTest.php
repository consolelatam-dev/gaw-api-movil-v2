<?php

use App\Movil\Nucleo\Pagos\VerPagos;
use App\Movil\Nucleo\Sesiones\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 1 a 17 de la etapa 3: qué cobros ve el encargado y cómo se agrupan. */
class PagosTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testElEncargadoVeQueDebeYDesdeCuando()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $this->cobrarPor($ficha, 'Septiembre', $this->dia('-5 days'), ['monto' => 650.10]);
        $this->cobrarPor($ficha, 'Agosto', $this->dia('-35 days'), ['monto' => 650.20]);

        $this->pedir($marta, "alumnos/$ana/pagos");

        $this->assertResponseStatus(200);
        $cobro = function ($nombre, $centavos, $vence) {
            return [
                'nombre' => $nombre, 'centavos' => $centavos, 'vence' => $vence,
                'con_abono' => false, 'puede_tener_recargo' => false,
            ];
        };
        $this->assertSame([
            'centavos_vencidos' => 130030,
            'vencidos' => [
                $cobro('Colegiatura de agosto', 65020, $this->dia('-35 days')),
                $cobro('Colegiatura de septiembre', 65010, $this->dia('-5 days')),
            ],
            'proximos' => [],
            'sin_fecha' => [],
            'pagados' => [],
        ], $this->cuerpo());
    }

    public function testSoloElEncargadoPuedeVerlos()
    {
        list($marta, $ana) = $this->familia();
        list(, $luis) = $this->familia('Luis');

        $this->json('GET', "/mobile/v2/alumnos/$ana/pagos");
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([$ana, $this->crearPersona('Mario', 3)] as $sinPermiso) {
            $this->pedir($sinPermiso, "alumnos/$ana/pagos");
            $this->comprobarError(403, 'sin_permiso');
        }

        $this->pedir($marta, 'alumnos/999999999/pagos');
        $this->comprobarError(404, 'alumno_no_encontrado');
        $esperada = $this->response->getContent();
        $this->pedir($marta, "alumnos/$luis/pagos");
        $this->assertResponseStatus(404);
        $this->assertEquals($esperada, $this->response->getContent());
    }

    public function testElDiaDelVencimientoTodaviaNoEstaVencido()
    {
        list($marta, $ana, $ficha) = $this->familia('Ana', 2026);
        $this->cobrarPor($ficha, 'Octubre', '2026-10-05');

        $this->assertEquals([[], ['Colegiatura de octubre']], $this->grupos($marta, $ana, '2026-10-05'));
        $this->assertEquals([['Colegiatura de octubre'], []], $this->grupos($marta, $ana, '2026-10-06'));
    }

    public function testEnDiciembreConvivenLaDeudaDeEsteAnioYLoDelSiguiente()
    {
        list($marta, $ana, $actual) = $this->familia('Ana', 2026);
        $siguiente = $this->inscribir($ana, 2027);
        $this->cobrarPor($actual, 'Octubre', '2026-10-05');
        $this->cobrarPor($siguiente, 'Febrero', '2027-02-05');
        $this->cobrarPor($siguiente, 'Enero', '2027-01-05');
        $this->cobrarPor($siguiente, 'Carné', '2027-01-05', [], ['tipo_cargo' => 0]);

        // De lo próximo, solo la fecha más cercana
        $this->assertEquals(
            [['Colegiatura de octubre'], ['Colegiatura de enero', 'Carné']],
            $this->grupos($marta, $ana, '2026-12-19')
        );
    }

    public function testUnAbonoMuestraLoQueFaltaYNoBloqueaLasNotas()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $this->cobrarPor($ficha, 'Inscripción', $this->dia('-1 day'), ['estado' => 4, 'monto' => 195], ['tipo_cargo' => 2]);

        $this->pedir($marta, "alumnos/$ana/pagos");
        $this->assertEquals(19500, $this->cuerpo()['centavos_vencidos']);
        $this->assertTrue($this->cuerpo()['vencidos'][0]['con_abono']);

        $this->pedir($marta, "alumnos/$ana/notas");
        $this->assertFalse($this->cuerpo()['bloqueadas']);
    }

    public function testLosPagadosSonDeEsteAnioDelMasNuevoAlMasViejo()
    {
        list($marta, $ana, $ficha) = $this->familia('Ana', 2026);
        $anterior = $this->inscribir($ana, 2025);
        $this->cobrarPor($anterior, 'Octubre', '2025-10-05', ['estado' => 1]);
        $this->cobrarPor($ficha, 'Enero', '2026-01-05', ['estado' => 1]);
        $this->cobrarPor($ficha, 'Febrero', '2026-02-05', ['estado' => 1]);
        $this->cobrarPor($ficha, 'Inscripción', '2026-01-02', ['estado' => 5, 'monto' => 0], ['tipo_cargo' => 2]);

        $pagos = $this->ver($marta, $ana, '2026-03-01');

        $this->assertEquals(
            ['Colegiatura de febrero', 'Colegiatura de enero', 'Inscripción'],
            array_column($pagos->pagados, 'nombre')
        );
    }

    public function testNoSaleLoQueLaFamiliaNoDebePagar()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $retirada = $this->inscribir($ana, $this->anio(), 2);
        $vencido = $this->dia('-30 days');
        $this->cobrarPor($ficha, 'Gratis', $vencido, ['monto' => 0]);
        $this->cobrarPor($ficha, 'Gratis pagado', $vencido, ['monto' => 0, 'estado' => 1]);
        $this->cobrarPor($ficha, 'Expulsado', $vencido, ['estado' => 2]);
        $this->cobrarPor($ficha, 'Cambio de grado', $vencido, ['estado' => 3]);
        $this->cobrarPor($ficha, 'Borrado', $vencido, ['deleted_at' => '2026-01-01 00:00:00']);
        $this->cobrarPor($retirada, 'Retirada', $vencido);
        $this->cobrarPor($ficha, 'Uniforme', null, [], ['tipo_cargo' => 0]);

        $this->pedir($marta, "alumnos/$ana/pagos");

        $cuerpo = $this->cuerpo();
        $this->assertEquals(0, $cuerpo['centavos_vencidos']);
        $this->assertEquals([[], [], []], [$cuerpo['vencidos'], $cuerpo['proximos'], $cuerpo['pagados']]);
        $this->assertEquals(['Uniforme'], array_column($cuerpo['sin_fecha'], 'nombre'));
    }

    public function testElNombreEsElDelColegioYAvisaSiPuedeHaberRecargo()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $ayer = $this->dia('-1 day');
        // En gaw hay un "Septiembre" cargado como mes 10: manda el nombre
        $this->cobrarPor($ficha, 'Septiembre', $ayer, [], ['mes_pago' => 10, 'aplicar_moratoria' => 1]);
        $this->cobrarPor($ficha, ' Mayo  básico por madurez ', $ayer);
        $this->cobrarPor($ficha, 'Pago único', $ayer);
        $this->cobrarPorGrado($ficha, 'Junio', $ayer);

        $this->pedir($marta, "alumnos/$ana/pagos");

        $vencidos = $this->cuerpo()['vencidos'];
        $this->assertEquals(
            ['Colegiatura de septiembre', 'Colegiatura de mayo básico por madurez', 'Pago único', 'Colegiatura de junio'],
            array_column($vencidos, 'nombre')
        );
        $this->assertEquals([true, false, false, false], array_column($vencidos, 'puede_tener_recargo'));
    }

    public function testNoUsaMasDeCincoConsultas()
    {
        list($marta, $ana, $ficha) = $this->familia();
        for ($i = 0; $i < 25; $i++) {
            $this->cobrarPor($ficha, "Cobro $i", $this->dia("-$i days"));
        }
        $token = $this->token($marta);
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->json('GET', "/mobile/v2/alumnos/$ana/pagos", [], ['Authorization' => "Bearer $token"]);
        $this->assertResponseStatus(200);
        $this->assertLessThanOrEqual(5, count(DB::getQueryLog()));
    }

    private function ver($encargadoId, $alumnoId, $dia)
    {
        $usuario = new Usuario($encargadoId, 'Marta', 'Pérez', 'marta@prueba.local', 6);

        return app(VerPagos::class)->ejecutar($usuario, $alumnoId, new DateTimeImmutable($dia));
    }

    /** @return array [nombres de los vencidos, nombres de los próximos] */
    private function grupos($encargadoId, $alumnoId, $dia)
    {
        $pagos = $this->ver($encargadoId, $alumnoId, $dia);

        return [array_column($pagos->vencidos, 'nombre'), array_column($pagos->proximos, 'nombre')];
    }

    private function crearCargo($nombre, array $cargo = [])
    {
        return DB::table('cargos')->insertGetId($cargo + ['descripcion' => $nombre, 'tipo_cargo' => 1]);
    }

    private function cobrarPor($fichaId, $nombre, $vence, array $cambios = [], array $cargo = [])
    {
        $this->cobrar($fichaId, $vence, $cambios + ['cargo_id' => $this->crearCargo($nombre, $cargo)]);
    }

    /** Como las colegiaturas reales: el nombre se encuentra pasando por el cobro del grado. */
    private function cobrarPorGrado($fichaId, $nombre, $vence)
    {
        $seccion = DB::table('ficha_inscripciones')->where('id', $fichaId)->value('ciclo_grado_id');
        $grado = DB::table('ciclo_grados')->where('id', $seccion)->first();
        $this->cobrar($fichaId, $vence, ['ciclo_grado_cargo_id' => DB::table('ciclo_grado_cargos')->insertGetId([
            'ciclo_id' => $grado->ciclo_id, 'grado_id' => $grado->grado_id,
            'cargo_id' => $this->crearCargo($nombre), 'monto' => 650,
        ])]);
    }
}
