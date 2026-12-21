<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** Reglas 18 a 26 de la etapa 3: el resumen de lo vencido de todos los hijos. */
class InicioTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    public function testPrimeroLosHijosConDeudaYDespuesPorNombre()
    {
        list($marta, $ana) = $this->familia('Ana');
        $luis = $this->crearPersona('Luis', 5);
        $this->vincular($luis, $marta);
        $fichaDeLuis = $this->inscribir($luis, $this->anio());
        $carla = $this->hermano('Carla');
        $this->vincular($carla, $marta);
        $this->cobrar($fichaDeLuis, $this->dia('-5 days'), ['monto' => 650.10]);
        $this->cobrar($fichaDeLuis, $this->dia('-35 days'), ['monto' => 650.20]);

        $this->pedir($marta, 'inicio');

        $this->assertResponseStatus(200);
        $this->assertSame([
            $this->hijo($luis, 'Luis', 2, 130030, $this->dia('-35 days')),
            $this->hijo($ana, 'Ana', 0, 0, null),
            $this->hijo($carla, 'Carla', 0, 0, null),
        ], $this->cuerpo()['hijos']);
    }

    public function testDaElMismoTotalQuePagos()
    {
        list($marta, $ana, $ficha) = $this->familia();
        $anterior = $this->inscribir($ana, $this->anio() - 1);
        $ayer = $this->dia('-1 day');
        $this->cobrar($ficha, $ayer);
        $this->cobrar($anterior, $this->dia('-400 days'), ['monto' => 100]);
        $this->cobrar($ficha, $ayer, ['estado' => 4, 'monto' => 195]);
        // Nada de esto está vencido
        $this->cobrar($ficha, $ayer, ['estado' => 1]);
        $this->cobrar($ficha, $ayer, ['estado' => 2]);
        $this->cobrar($ficha, $ayer, ['monto' => 0]);
        $this->cobrar($ficha, null);
        $this->cobrar($ficha, $this->dia('+5 days'));

        $this->pedir($marta, 'inicio');
        $hijo = $this->cuerpo()['hijos'][0];
        $this->pedir($marta, "alumnos/$ana/pagos");
        $pagos = $this->cuerpo();

        $this->assertSame(94500, $hijo['centavos_vencidos']);
        $this->assertSame($pagos['centavos_vencidos'], $hijo['centavos_vencidos']);
        $this->assertSame(count($pagos['vencidos']), $hijo['cobros_vencidos']);
        $this->assertSame($pagos['vencidos'][0]['vence'], $hijo['vencido_desde']);
    }

    public function testSoloSalenLosHijosDeQuienPide()
    {
        list($marta, $ana) = $this->familia('Ana');
        list(, , $fichaDeLuis) = $this->familia('Luis');
        $this->cobrar($fichaDeLuis, $this->dia('-5 days'));

        $this->pedir($marta, 'inicio');
        $this->assertSame([$this->hijo($ana, 'Ana', 0, 0, null)], $this->cuerpo()['hijos']);

        $this->pedir($this->crearPersona('Sin hijos', 6), 'inicio');
        $this->assertResponseStatus(200);
        $this->assertSame(['hijos' => [], 'avisos_sin_leer' => 0], $this->cuerpo());
    }

    public function testSoloEntraElEncargado()
    {
        list(, $ana) = $this->familia();

        $this->json('GET', '/mobile/v2/inicio');
        $this->comprobarError(401, 'sesion_invalida');
        foreach ([$ana, $this->crearPersona('Mario', 3)] as $sinPermiso) {
            $this->pedir($sinPermiso, 'inicio');
            $this->comprobarError(403, 'sin_permiso');
        }
    }

    public function testConMasHijosNoHaceMasConsultas()
    {
        list($conUno) = $this->familia('Ana');
        list($conSeis) = $this->familia('Luis');
        for ($i = 0; $i < 5; $i++) {
            $this->vincular($this->hermano("Hermano $i"), $conSeis);
        }

        $consultas = $this->consultasAlPedir($conSeis);

        $this->assertSame($this->consultasAlPedir($conUno), $consultas);
        $this->assertLessThanOrEqual(5, $consultas);
    }

    private function hijo($id, $nombres, $cobros, $centavos, $desde)
    {
        return [
            'id' => $id, 'nombres' => $nombres,
            'cobros_vencidos' => $cobros, 'centavos_vencidos' => $centavos, 'vencido_desde' => $desde,
        ];
    }

    private function consultasAlPedir($usuarioId)
    {
        $token = $this->token($usuarioId);
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->json('GET', '/mobile/v2/inicio', [], ['Authorization' => "Bearer $token"]);
        $this->assertResponseStatus(200);

        return count(DB::getQueryLog());
    }
}
