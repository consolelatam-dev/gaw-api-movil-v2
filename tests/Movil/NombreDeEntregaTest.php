<?php

use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Entregas\ArchivoDeEntrega;
use App\Movil\Nucleo\Entregas\ArchivoRecibido;
use App\Movil\Nucleo\Entregas\TareaPorEntregar;

require_once __DIR__ . '/EntregasDePrueba.php';

/** Reglas 98 a 100 de la etapa 7 (B-11): dos entregas nunca quedan con el mismo archivo. */
class NombreDeEntregaTest extends TestCase
{
    private $almacen;
    private $ahora;

    protected function setUp()
    {
        parent::setUp();
        $this->almacen = new AlmacenDePrueba();
        $this->ahora = new DateTimeImmutable('@1797189815');
    }

    public function testDosCompanerosConElMismoNombreEnElMismoSegundoNoChocan()
    {
        $archivos = $this->archivosConAzar([7, 7]);

        $deAna = $archivos->subir($this->tarea(6991), $this->pdf('tarea.pdf'), $this->ahora);
        $deLuis = $archivos->subir($this->tarea(6992), $this->pdf('tarea.pdf'), $this->ahora);

        $this->assertStringEndsWith('/tarea__179718981569910007.pdf', $deAna);
        $this->assertStringEndsWith('/tarea__179718981569920007.pdf', $deLuis);
    }

    public function testDosCambiosDelMismoAlumnoEnElMismoSegundoNoChocan()
    {
        $archivos = $this->archivosConAzar([15, 4821]);

        $primero = $archivos->subir($this->tarea(6991), $this->pdf('tarea.pdf'), $this->ahora);
        $segundo = $archivos->subir($this->tarea(6991), $this->pdf('tarea.pdf'), $this->ahora);

        $this->assertNotEquals($primero, $segundo);
    }

    public function testLaCarpetaNoCambiaYSeSigueViendoElNombreOriginal()
    {
        $direccion = $this->archivosConAzar([4821])->subir($this->tarea(6991), $this->pdf('mi tarea.pdf'), $this->ahora);

        $carpeta = 'tasks/ciclo-2026/grado-3/seccion-1/curso-21';
        $this->assertEquals(["$carpeta/mi_tarea__179718981569914821.pdf"], $this->almacen->guardados);
        $this->assertEquals('mi_tarea.pdf', (new Entrega(2, null, null, $direccion))->archivo);
    }

    /** Code review 2, regla 4 */
    public function testQuitaLosEmojisYNoAceptaUnaExtensionInventada()
    {
        $casos = [
            ["tarea 😀.pdf", 'pdf', 'tarea', 'pdf'],
            ["❤️😀.pdf", 'pdf', "❤", 'pdf'],
            ["😀.pdf", 'pdf', 'entrega', 'pdf'],
            ["mal\xFF.pdf", 'pdf', 'entrega', 'pdf'],
            ['Matemática.PDF', 'pdf', 'Matemática', 'PDF'],
            ['Álgebra.pdf', 'pdf', 'Álgebra', 'pdf'],
            ['C:\\mis tareas\\Álgebra.pdf', 'pdf', 'Álgebra', 'pdf'],
            ['tarea.html', 'txt', 'tarea', 'txt'],
            ['tarea.pdf.html', 'txt', 'tarea.pdf', 'txt'],
            ['tarea.', 'txt', 'tarea', 'txt'],
            ['foto.jpg', 'jpeg', 'foto', 'jpg'],
            ['notas.xls', 'doc', 'notas', 'xls'],
        ];
        foreach ($casos as list($nombre, $delContenido, $base, $extension)) {
            $archivo = new ArchivoRecibido($nombre, $delContenido, 'x/y', 100, '/tmp/no-se-lee');

            $direccion = $this->archivosConAzar([7])->subir($this->tarea(6991), $archivo, $this->ahora);

            $this->assertStringEndsWith("/{$base}__179718981569910007.$extension", $direccion);
        }
    }

    public function testSinAzarFijoTambienSaleUnNombreValido()
    {
        $direccion = (new ArchivoDeEntrega($this->almacen))->subir($this->tarea(6991), $this->pdf('tarea.pdf'), $this->ahora);

        $this->assertRegExp('#/tarea__17971898156991\d{4}\.pdf\z#', $direccion);
    }

    /** @param int[] $numeros lo que devuelve el azar, en orden */
    private function archivosConAzar(array $numeros)
    {
        return new ArchivoDeEntrega($this->almacen, function () use (&$numeros) {
            return array_shift($numeros);
        });
    }

    private function tarea($asignacionId)
    {
        return new TareaPorEntregar(40, $asignacionId, 0, false, 2026, 3, 1, 21);
    }

    private function pdf($nombre)
    {
        return new ArchivoRecibido($nombre, 'pdf', 'application/pdf', 100, '/tmp/no-se-lee');
    }
}
