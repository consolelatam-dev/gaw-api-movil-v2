<?php

use App\Mail\SolicitarPassword;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';

/** W-17: recuperar la contraseña en la web (S-04). Las reglas están numeradas en reglas-w-17.md. */
class RecuperarClaveTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;

    const CORREO = 'rosa@prueba.local';
    const CLAVE = 'la-de-siempre';

    protected function setUp()
    {
        parent::setUp();
        Mail::fake();
    }

    /** Defecto S-04: cualquiera, sin sesión, le cambia la contraseña a otro (regla 6). */
    public function testPedirlaCambiaLaClaveEnElActo()
    {
        $id = $this->cuenta(3);

        $respuesta = $this->pedir(self::CORREO);

        $this->assertTrue($respuesta['result']);
        $this->assertFalse($this->sirve($id, self::CLAVE));
    }

    /** Defecto: la contraseña nueva viaja escrita en el correo, con 6 caracteres (reglas 6 y 12). */
    public function testElCorreoLlevaLaClaveNueva()
    {
        $id = $this->cuenta(3);

        $this->pedir(self::CORREO);

        Mail::assertSent(SolicitarPassword::class, function ($correo) use ($id) {
            return strlen($correo->password) === 6 && $this->sirve($id, $correo->password);
        });
    }

    /** Defecto: la respuesta dice si el correo existe (regla 7). */
    public function testDiceSiElCorreoExiste()
    {
        $this->cuenta(3);

        $this->assertNotEquals($this->pedir(self::CORREO), $this->pedir('nadie@prueba.local'));
    }

    /** Defecto: también al encargado, que no entra en la web (regla 9). */
    public function testTambienLeCambiaLaClaveAlEncargado()
    {
        $id = $this->cuenta(6);

        $this->pedir(self::CORREO);

        $this->assertFalse($this->sirve($id, self::CLAVE));
    }

    /** Defecto: no hay límite de correos (regla 8). */
    public function testNoHayLimiteDePedidos()
    {
        $id = $this->cuenta(3);
        for ($i = 0; $i < 4; $i++) {
            $antes = $this->cifrada($id);
            $this->pedir(self::CORREO);
            $this->assertNotSame($antes, $this->cifrada($id));
        }
    }

    /** Decisión B: hoy el alumno que nunca tuvo contraseña consigue una por este camino. */
    public function testElAlumnoSinClaveConsigueUna()
    {
        $id = $this->cuenta(5);
        DB::table('users')->where('id', $id)->update(['password' => null]);

        $this->pedir(self::CORREO);

        $this->assertNotNull($this->cifrada($id));
    }

    /** Defecto: con el código de una solicitud, y sin sesión, se cambia la contraseña de otro (regla 16). */
    public function testUnaSolicitudDeCredencialesCambiaLaClaveSinSesion()
    {
        $id = $this->cuenta(3);
        DB::table('solicitud_credenciales')->insert([
            'usuario_asignado' => $id, 'codigo_solicitud' => 'R12ABCDP23', 'tipousuario' => 1,
            'first_name' => 'Rosa', 'last_name' => 'Pérez', 'email' => self::CORREO,
        ]);

        $this->call('POST', 'api/config/asignarpasswordausuariosolicitocredencial', [
            'codigo_solicitud' => 'R12ABCDP23', 'password' => 'la-del-intruso', 'password_confirmation' => 'la-del-intruso',
        ]);

        $this->assertTrue($this->sirve($id, 'la-del-intruso'));
    }

    private function cuenta($rol)
    {
        $id = $this->crearPersona('Rosa', $rol);
        DB::table('users')->where('id', $id)->update(['email' => self::CORREO, 'password' => bcrypt(self::CLAVE)]);

        return $id;
    }

    /** El código de hoy confirma una transacción que no abrió: sin una de más, cerraría la de la prueba. */
    private function pedir($correo)
    {
        $nivel = DB::transactionLevel();
        DB::beginTransaction();
        $this->call('POST', 'api/config/solicitarpassword', ['email_recuperacion' => $correo]);
        if (DB::transactionLevel() > $nivel) {
            DB::commit();
        }
        $this->assertSame($nivel, DB::transactionLevel());

        return json_decode($this->response->getContent(), true);
    }

    private function sirve($id, $clave)
    {
        return password_verify($clave, $this->cifrada($id));
    }

    private function cifrada($id)
    {
        return DB::table('users')->where('id', $id)->value('password');
    }
}
