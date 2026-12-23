<?php

use Illuminate\Foundation\Testing\DatabaseTransactions;

require_once __DIR__ . '/../Movil/FamiliaDePrueba.php';
require_once __DIR__ . '/UsuariosDePrueba.php';

/** Code review 3, regla 1: lo que una persona escribe en sus datos se muestra como texto y nunca se ejecuta. */
class ListasDePersonasTest extends TestCase
{
    use DatabaseTransactions;
    use FamiliaDePrueba;
    use UsuariosDePrueba;

    const CODIGO = '<img src=x onerror=alert(1)>';
    const COMO_TEXTO = '&lt;img src=x onerror=alert(1)&gt;';

    /** Lista, rol de quien aparece y si pone cada teléfono en su línea. */
    public function listas()
    {
        return [
            'administradores' => ['admin', 1, false],
            'secretarias' => ['secretarias', 2, false],
            'docentes' => ['profesores', 3, false],
            'alumnos' => ['estudiantes', 5, true],
            'alumnos por inscribir' => ['listadodeinscripcion', 5, true],
            'encargados' => ['encargados', 6, true],
        ];
    }

    /** @dataProvider listas */
    public function testLoEscritoSeMuestraComoTexto($lista, $rol, $enLineas)
    {
        $id = $this->personaConCodigo($rol);
        $this->comoRol(1);

        $fila = $this->filaDe($lista, 'CodigoDePrueba');

        $this->assertSame($id, (int) $fila['id']);
        $this->assertSame('Zona ' . self::COMO_TEXTO, $fila['direccion']);
        $this->assertSame(self::COMO_TEXTO . ($enLineas ? '<br />' : ',') . '5555', $fila['telefonos']);
        $this->assertContains(self::COMO_TEXTO, $fila['nombre_completo']);
        $this->assertContains('<a class="btn', $fila['action']);
    }

    public function testElBuscadorDeEncargadosTambien()
    {
        $this->personaConCodigo(6, '"><b>5');
        $this->comoRol(2);

        $this->json('GET', 'paginate/encargadoInscripcion?search=CodigoDePrueba');

        $encargado = json_decode($this->response->getContent(), true)['records'][0];
        $this->assertSame('&quot;&gt;&lt;b&gt;5<br/>5555', $encargado['telefonos']);
        $this->assertContains(self::COMO_TEXTO, $encargado['nombre_completo']);
        $this->assertContains('data-phone="&quot;&gt;&lt;b&gt;5,5555"', $encargado['chooseManager']);
        $this->assertNotContains('<img', $encargado['chooseManager']);
    }

    /** Las cajas se asignan a administradores y secretarias, que sí pueden cambiar su nombre. */
    public function testLaListaParaAsignarCajasTambien()
    {
        $id = $this->personaConCodigo(2);
        $this->comoRol(1);

        $this->json('GET', 'paginate/getadminysecretariassincaja');

        $filas = array_column(json_decode($this->response->getContent(), true)['data'], null, 'id');
        $this->assertContains(self::COMO_TEXTO, $filas[$id]['nombre_completo']);
        $this->assertContains('<label class="label', $filas[$id]['puesto']);
    }

    private function personaConCodigo($rol, $telefono = self::CODIGO)
    {
        $id = $this->crearPersona('CodigoDePrueba', $rol);
        DB::table('users')->where('id', $id)->update([
            'last_name' => self::CODIGO, 'direccion' => 'Zona ' . self::CODIGO, 'telefonos' => $telefono . ',5555',
            // Primera de su lista
            'created_at' => '2099-01-01 00:00:00',
        ]);

        return $id;
    }

    private function filaDe($lista, $nombre)
    {
        $this->json('GET', 'paginate/' . $lista . '?draw=1&start=0&length=10');
        foreach (json_decode($this->response->getContent(), true)['data'] as $fila) {
            if (strpos($fila['nombre_completo'], $nombre) !== false) {
                return $fila;
            }
        }
        $this->fail("$nombre no está en la lista $lista");
    }
}
