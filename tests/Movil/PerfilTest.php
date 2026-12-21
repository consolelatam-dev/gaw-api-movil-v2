<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/FamiliaDePrueba.php';

/** B-27: perfil (reglas 1 a 4) y cambiar la contraseña (reglas 6 a 10). */
class PerfilTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const CLAVE = 'Clave-123';
    const NUEVA = 'Otra-Clave-456';

    public function testElEncargadoVeSusHijosYNoTieneGrado()
    {
        list($encargado) = $this->familia('Ana');

        $this->verPerfil($encargado);

        $this->assertResponseStatus(200);
        $this->assertEquals([
            'nombres' => 'Encargado de Ana', 'apellidos' => 'Pérez', 'correo' => "u$encargado@prueba.local",
            'rol' => 'encargado', 'grado' => null, 'hijos' => [['nombres' => 'Ana', 'apellidos' => 'Pérez']],
        ], $this->cuerpo());
    }

    public function testElAlumnoVeElGradoDeEsteAnioAunqueYaEsteInscritoEnElSiguiente()
    {
        list(, $alumno) = $this->familia('Ana');
        $this->inscribir($alumno, $this->anio() + 1);
        DB::table('grados')->where('id', $this->gradoDelCiclo($this->anio() + 1))->update(['nombre' => 'Cuarto']);

        $this->verPerfil($alumno);

        $this->assertEquals('Tercero A', $this->cuerpo()['grado']);
        $this->assertEquals([], $this->cuerpo()['hijos']);
    }

    public function testSiSoloEstaInscritoEnElSiguienteVeEseGrado()
    {
        $alumno = $this->crearPersona('Luis', 5);
        $this->inscribir($alumno, $this->anio() + 1);

        $this->verPerfil($alumno);

        $this->assertEquals('Tercero A', $this->cuerpo()['grado']);
    }

    public function testSoloDelAnioPasadoNoMuestraGrado()
    {
        $alumno = $this->crearPersona('Luis', 5);
        $this->inscribir($alumno, $this->anio() - 1);

        $this->verPerfil($alumno);

        $this->assertNull($this->cuerpo()['grado']);
    }

    public function testElDocenteSoloVeSusDatos()
    {
        $docente = $this->crearPersona('Mario', 3);

        $this->verPerfil($docente);

        $this->assertEquals('docente', $this->cuerpo()['rol']);
        $this->assertNull($this->cuerpo()['grado']);
        $this->assertEquals([], $this->cuerpo()['hijos']);
    }

    public function testCambiarLaClaveCierraLasDemasSesionesYLaDeLaAppAnterior()
    {
        $id = $this->conClave($this->crearPersona('Rosa', 6));
        $este = $this->token($id);
        $otro = $this->token($id);

        $this->cambiar($este, self::CLAVE, self::NUEVA);

        $this->assertResponseStatus(204);
        $fila = DB::table('users')->where('id', $id)->first();
        $this->assertTrue(password_verify(self::NUEVA, $fila->password));
        $this->assertNull($fila->remember_token);
        $this->conToken($este, 'GET', 'perfil');
        $this->assertResponseStatus(200);
        $this->conToken($otro, 'GET', 'perfil');
        $this->comprobarError(401, 'sesion_invalida');
    }

    public function testSeEntraConLaNuevaTalCualConSusEspacios()
    {
        $id = $this->conClave($this->crearPersona('Rosa', 6));

        $this->cambiar($this->token($id), self::CLAVE, ' con espacios ');
        $this->json('POST', '/mobile/v2/sesiones', ['correo' => "u$id@prueba.local", 'password' => ' con espacios ']);

        $this->assertResponseStatus(201);
    }

    public function testLaActualIncorrectaNoCambiaNada()
    {
        $id = $this->conClave($this->crearPersona('Rosa', 6));

        $this->cambiar($this->token($id), 'otra-cosa', self::NUEVA);

        $this->comprobarError(422, 'clave_actual_incorrecta');
        $this->assertEquals('clave_actual', $this->cuerpo()['error']['campo']);
        $this->assertTrue(password_verify(self::CLAVE, DB::table('users')->where('id', $id)->value('password')));
    }

    public function testLosFallosCuentanParaElMismoLimiteQueEntrar()
    {
        $id = $this->conClave($this->crearPersona('Rosa', 6));
        $token = $this->token($id);
        for ($i = 0; $i < 5; $i++) {
            $this->cambiar($token, 'otra-cosa', self::NUEVA);
        }

        $this->cambiar($token, self::CLAVE, self::NUEVA);
        $this->comprobarError(429, 'demasiados_intentos');
        $this->json('POST', '/mobile/v2/sesiones', ['correo' => "u$id@prueba.local", 'password' => self::CLAVE]);
        $this->comprobarError(429, 'demasiados_intentos');
    }

    public function testLosFallosAlEntrarTambienFrenanElCambio()
    {
        $id = $this->conClave($this->crearPersona('Rosa', 6));
        for ($i = 0; $i < 5; $i++) {
            $this->json('POST', '/mobile/v2/sesiones', ['correo' => "u$id@prueba.local", 'password' => 'otra-cosa']);
        }

        $this->cambiar($this->token($id), self::CLAVE, self::NUEVA);

        $this->comprobarError(429, 'demasiados_intentos');
    }

    public function testLaNuevaVaDe8A64CaracteresYHasta72Bytes()
    {
        $token = $this->token($this->conClave($this->crearPersona('Rosa', 6)));
        $casos = [
            'clave_corta' => '1234567',
            'clave_larga' => str_repeat('a', 65),
            // 64 caracteres, pero 128 bytes: bcrypt ignoraría la mitad
            'clave_larga ' => str_repeat('ñ', 64),
        ];
        foreach ($casos as $codigo => $nueva) {
            $this->cambiar($token, self::CLAVE, $nueva);
            $this->comprobarError(422, trim($codigo));
            $this->assertEquals('clave_nueva', $this->cuerpo()['error']['campo']);
        }

        $this->cambiar($token, self::CLAVE, str_repeat('a', 64));
        $this->assertResponseStatus(204);
    }

    public function testLaNuevaDebeSerDistinta()
    {
        $token = $this->token($this->conClave($this->crearPersona('Rosa', 6)));

        $this->cambiar($token, self::CLAVE, self::CLAVE);

        $this->comprobarError(422, 'clave_repetida');
    }

    public function testFaltanDatosOLleganConOtraForma()
    {
        $token = $this->token($this->conClave($this->crearPersona('Rosa', 6)));
        $pedidos = [[], ['clave_actual' => self::CLAVE], ['clave_actual' => [self::CLAVE], 'clave_nueva' => self::NUEVA]];
        foreach ($pedidos as $datos) {
            $this->json('PUT', '/mobile/v2/perfil/clave', $datos, $this->llave($token));
            $this->comprobarError(422, 'datos_invalidos');
        }
    }

    public function testSinSesionNoSeVeNiSeCambia()
    {
        $this->json('GET', '/mobile/v2/perfil');
        $this->comprobarError(401, 'sesion_invalida');
        $this->json('PUT', '/mobile/v2/perfil/clave', ['clave_actual' => self::CLAVE, 'clave_nueva' => self::NUEVA]);
        $this->comprobarError(401, 'sesion_invalida');
    }

    /** Quien tiene sesión entró con su correo: las personas de FamiliaDePrueba no tienen. */
    private function verPerfil($usuarioId)
    {
        DB::table('users')->where('id', $usuarioId)->update(['email' => "u$usuarioId@prueba.local"]);
        $this->pedir($usuarioId, 'perfil');
    }

    private function conClave($usuarioId)
    {
        DB::table('users')->where('id', $usuarioId)->update([
            'email' => "u$usuarioId@prueba.local",
            'password' => password_hash(self::CLAVE, PASSWORD_BCRYPT, ['cost' => 4]),
            'remember_token' => 'de-la-app-anterior',
        ]);

        return $usuarioId;
    }

    private function cambiar($token, $actual, $nueva)
    {
        $this->conToken($token, 'PUT', 'perfil/clave', ['clave_actual' => $actual, 'clave_nueva' => $nueva]);
    }

    private function conToken($token, $metodo, $ruta, array $datos = [])
    {
        $this->json($metodo, "/mobile/v2/$ruta", $datos, $this->llave($token));
    }

    private function llave($token)
    {
        return ['Authorization' => "Bearer $token"];
    }

    private function gradoDelCiclo($ciclo)
    {
        return DB::table('ciclo_grados')->where('id', $this->seccion($ciclo, 4))->value('grado_id');
    }
}
