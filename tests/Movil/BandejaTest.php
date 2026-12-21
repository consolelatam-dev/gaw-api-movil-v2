<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 1 a 13 de la etapa 5: la bandeja de avisos del encargado. */
class BandejaTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testSoloSalenLosEnviadosDeQuienPideConElTextoDeLaNotificacion()
    {
        list($marta) = $this->familia('Ana');
        list($otro) = $this->familia('Luis');
        $viejo = $this->aviso($marta, 'enviado', '2026-11-02 10:00:00');
        foreach (['en_espera', 'fallo', 'cancelado'] as $estado) {
            $this->aviso($marta, $estado);
        }
        $nuevo = $this->aviso($marta, 'enviado', '2026-12-21 08:30:00');
        $this->aviso($otro, 'enviado');

        $this->pedir($marta, 'avisos');

        $this->assertResponseStatus(200);
        $this->assertSame(['avisos' => [
            $this->esperado($nuevo, '2026-12-21 08:30:00'),
            $this->esperado($viejo, '2026-11-02 10:00:00'),
        ], 'sin_leer' => 2], $this->cuerpo());
    }

    public function testOrdenaPorCuandoSalioYNoPorCuandoSePidio()
    {
        list($marta) = $this->familia();
        $pedidoAntes = $this->aviso($marta, 'enviado', '2026-12-19 10:00:00');
        $pedidoDespues = $this->aviso($marta, 'enviado', '2026-12-14 10:00:00');

        $this->pedir($marta, 'avisos');

        $this->assertSame([$pedidoAntes, $pedidoDespues], array_column($this->cuerpo()['avisos'], 'id'));
    }

    public function testMuestraLosCincuentaMasNuevosYCuentaTodosLosSinLeer()
    {
        list($marta) = $this->familia();
        for ($i = 0; $i < 52; $i++) {
            $ultimo = $this->aviso($marta, 'enviado');
        }

        $this->pedir($marta, 'avisos');

        $avisos = $this->cuerpo()['avisos'];
        $this->assertCount(50, $avisos);
        $this->assertSame($ultimo, $avisos[0]['id']);
        $this->assertSame(52, $this->cuerpo()['sin_leer']);
    }

    public function testMarcaHastaElQueSeMostroYNoTocaLosDeOtros()
    {
        list($marta) = $this->familia('Ana');
        list($otro) = $this->familia('Luis');
        $visto = $this->aviso($marta, 'enviado');
        $ajeno = $this->aviso($otro, 'enviado');
        $llegoDespues = $this->aviso($marta, 'enviado');

        $this->marcar($marta, ['hasta' => $ajeno]);

        $this->assertResponseStatus(204);
        $this->assertNotNull($this->leidoEn($visto));
        $this->assertNull($this->leidoEn($ajeno), 'Es de otra persona');
        $this->assertNull($this->leidoEn($llegoDespues), 'Llegó con la bandeja abierta');
        $this->pedir($marta, 'avisos');
        $this->assertSame([false, true], array_column($this->cuerpo()['avisos'], 'leido'));
        $this->assertSame(1, $this->cuerpo()['sin_leer']);
    }

    public function testMarcarOtraVezNoCambiaLaFecha()
    {
        list($marta) = $this->familia();
        $aviso = $this->aviso($marta, 'enviado');
        DB::table('avisos')->where('id', $aviso)->update(['leido_en' => '2026-12-01 09:00:00']);

        $this->marcar($marta, ['hasta' => $aviso]);

        $this->assertResponseStatus(204);
        $this->assertSame('2026-12-01 09:00:00', $this->leidoEn($aviso));
    }

    public function testNoMarcaLosQueTodaviaNoSalen()
    {
        list($marta) = $this->familia();
        $enEspera = $this->aviso($marta, 'en_espera');

        $this->marcar($marta, ['hasta' => $enEspera + 1]);

        $this->assertNull($this->leidoEn($enEspera));
    }

    public function testRechazaUnHastaQueNoEsUnNumeroPositivo()
    {
        list($marta) = $this->familia();
        foreach ([[], ['hasta' => '5'], ['hasta' => 0], ['hasta' => -3], ['hasta' => 2.5]] as $datos) {
            $this->marcar($marta, $datos);
            $this->comprobarError(422, 'datos_invalidos');
            $this->assertSame('hasta', $this->cuerpo()['error']['campo']);
        }
    }

    public function testSoloElEncargadoTieneBandeja()
    {
        list(, $ana) = $this->familia();

        $this->json('GET', '/mobile/v2/avisos');
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([$ana, $this->crearPersona('Mario', 3)] as $sinPermiso) {
            $this->pedir($sinPermiso, 'avisos');
            $this->comprobarError(403, 'sin_permiso');
            $this->marcar($sinPermiso, ['hasta' => 1]);
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    public function testInicioTraeElNumeroDeLaCampana()
    {
        list($marta) = $this->familia();
        $this->aviso($marta, 'enviado');
        $leido = $this->aviso($marta, 'enviado');
        $this->aviso($marta, 'en_espera');
        DB::table('avisos')->where('id', $leido)->update(['leido_en' => '2026-12-01 09:00:00']);

        $this->pedir($marta, 'inicio');

        $this->assertSame(1, $this->cuerpo()['avisos_sin_leer']);
    }

    public function testConMasAvisosNoHaceMasConsultas()
    {
        list($conUno) = $this->familia('Ana');
        list($conMuchos) = $this->familia('Luis');
        $this->aviso($conUno, 'enviado');
        for ($i = 0; $i < 30; $i++) {
            $this->aviso($conMuchos, 'enviado');
        }

        $consultas = $this->consultasAlPedir($conMuchos);

        $this->assertSame($this->consultasAlPedir($conUno), $consultas);
        $this->assertLessThanOrEqual(5, $consultas);
    }

    private function aviso($usuarioId, $estado, $enviadoEn = '2026-12-20 10:00:00')
    {
        return DB::table('avisos')->insertGetId([
            'user_id' => $usuarioId, 'tipo' => 'pago_pendiente', 'estado' => $estado,
            'pedido_en' => '2026-12-20 09:00:00', 'enviado_en' => $estado === 'enviado' ? $enviadoEn : null,
        ]);
    }

    private function esperado($id, $enviadoEn)
    {
        return [
            'id' => $id, 'tipo' => 'pago_pendiente',
            'titulo' => 'Tienes un pago pendiente', 'texto' => 'Toca para ver el detalle',
            'enviado_en' => (new DateTimeImmutable($enviadoEn))->format(DateTimeInterface::ATOM), 'leido' => false,
        ];
    }

    private function marcar($usuarioId, array $datos)
    {
        $this->json('POST', '/mobile/v2/avisos/leidos', $datos, [
            'Authorization' => 'Bearer ' . $this->token($usuarioId),
        ]);
    }

    private function leidoEn($avisoId)
    {
        return DB::table('avisos')->where('id', $avisoId)->value('leido_en');
    }

    private function consultasAlPedir($usuarioId)
    {
        $token = $this->token($usuarioId);
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->json('GET', '/mobile/v2/avisos', [], ['Authorization' => "Bearer $token"]);
        $this->assertResponseStatus(200);

        return count(DB::getQueryLog());
    }
}
