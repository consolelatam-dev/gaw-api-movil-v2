<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

class DispositivoTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const DIRECCION = 'local-0a1b2c3d-telefono-de-marta';

    public function testRegistrarDosVecesDejaUnaSolaFila()
    {
        list($marta) = $this->familia();
        $token = $this->token($marta);

        $this->avisar($token, true);
        $this->assertResponseStatus(204);
        $this->avisar($token, true);
        $this->assertResponseStatus(204);

        $this->assertSame([$marta], $this->duenos());
    }

    public function testLlegaATodosSusTelefonos()
    {
        list($marta) = $this->familia();
        $this->avisar($this->token($marta), true);
        $this->avisar($this->token($marta), true, 'local-otro-telefono-de-marta');

        $this->assertSame(2, DB::table('dispositivos')->where('user_id', $marta)->count());
    }

    public function testMayusculasYMinusculasSonDireccionesDistintas()
    {
        list($marta) = $this->familia();
        $this->avisar($this->token($marta), true);
        $this->avisar($this->token($marta), true, strtoupper(self::DIRECCION));

        $this->assertSame(2, DB::table('dispositivos')->where('user_id', $marta)->count());
    }

    public function testSiEntraOtraPersonaElTelefonoPasaASerDeElla()
    {
        list($marta) = $this->familia('Ana');
        list($rosa) = $this->familia('Luis');
        $deMarta = $this->token($marta);
        $this->avisar($deMarta, true);
        $this->avisar($this->token($rosa), true);
        $this->assertSame([$rosa], $this->duenos());

        $this->cerrar($deMarta);
        $this->assertSame([$rosa], $this->duenos());
    }

    public function testQuienNoQuiereAvisosTampocoDejaLosDeQuienUsabaAntesElTelefono()
    {
        list($marta) = $this->familia('Ana');
        list($rosa) = $this->familia('Luis');
        $this->avisar($this->token($marta), true);

        $this->avisar($this->token($rosa), false);

        $this->assertResponseStatus(204);
        $this->assertSame([], $this->duenos());
    }

    public function testAlCerrarSesionSoloEseTelefonoDejaDeRecibir()
    {
        list($marta) = $this->familia();
        $uno = $this->token($marta);
        $this->avisar($uno, true);
        $this->avisar($this->token($marta), true, 'local-otro-telefono-de-marta');

        $this->cerrar($uno);

        $this->assertSame([], $this->duenos());
        $this->assertSame([$marta], $this->duenos('local-otro-telefono-de-marta'));
    }

    public function testSiLaSesionVenceElTelefonoSigueRecibiendo()
    {
        list($marta) = $this->familia();
        $token = $this->token($marta);
        $this->avisar($token, true);
        DB::table('sesiones_movil')->where('huella', hash('sha256', $token))->delete();

        $this->assertSame([$marta], $this->duenos());
    }

    public function testTambienElAlumnoYElDocenteYAlSalirDejanDeRecibir()
    {
        list(, $ana) = $this->familia();
        foreach ([$ana, $this->crearPersona('Mario', 3)] as $persona) {
            $token = $this->token($persona);
            $this->avisar($token, true);
            $this->assertResponseStatus(204);
            $this->assertSame([$persona], $this->duenos());

            $this->cerrar($token);
            $this->assertSame([], $this->duenos());
        }
    }

    public function testSinSesionNoSeRegistra()
    {
        $this->avisar('inventado', true);

        $this->comprobarError(401, 'sesion_invalida');
        $this->assertSame([], $this->duenos());
    }

    public function testRechazaDatosConOtraForma()
    {
        list($marta) = $this->familia();
        $token = $this->token($marta);
        $malos = [
            [],
            ['direccion' => self::DIRECCION],
            ['recibe' => true],
            ['direccion' => self::DIRECCION, 'recibe' => 'false'],
            ['direccion' => [self::DIRECCION], 'recibe' => true],
            ['direccion' => 'corta', 'recibe' => true],
            ['direccion' => 'con espacios y acentos: áéíóú', 'recibe' => true],
            ['direccion' => str_repeat('a', 513), 'recibe' => true],
        ];

        foreach ($malos as $datos) {
            $this->enviar($token, $datos);
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    private function avisar($token, $recibe, $direccion = self::DIRECCION)
    {
        $this->enviar($token, ['direccion' => $direccion, 'recibe' => $recibe]);
    }

    private function enviar($token, array $datos)
    {
        $this->json('PUT', '/mobile/v2/dispositivo', $datos, ['Authorization' => "Bearer $token"]);
    }

    private function cerrar($token)
    {
        $this->json('DELETE', '/mobile/v2/sesion', [], ['Authorization' => "Bearer $token"]);
        $this->assertResponseStatus(204);
    }

    private function duenos($direccion = self::DIRECCION)
    {
        return DB::table('dispositivos')->where('direccion', $direccion)->pluck('user_id')->all();
    }
}
