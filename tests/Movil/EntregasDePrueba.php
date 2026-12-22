<?php

use App\Movil\Nucleo\Entregas\Almacen;
use App\Movil\Nucleo\Entregas\ArchivoRecibido;
use Illuminate\Http\UploadedFile;

/** Anota lo que se guardaría en Spaces, sin guardar nada. */
class AlmacenDePrueba implements Almacen
{
    public $guardados = [];
    public $borrados = [];
    /** @var callable|null corre mientras "sube" el archivo, para imitar a otro pedido que llega a la vez */
    public $mientrasSube;
    /** @var string|null esta dirección falla al borrarla, como si Spaces no respondiera */
    public $noSePuedeBorrar;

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
        if ($direccion === $this->noSePuedeBorrar) {
            throw new RuntimeException('Spaces no responde');
        }
        $this->borrados[] = $direccion;
    }

    public function enlace($direccion, DateTimeInterface $vence)
    {
        return $direccion . '?vence=' . $vence->getTimestamp();
    }
}

/** Lo que comparten las pruebas de entregar y de cambiar una entrega. */
trait EntregasDePrueba
{
    /** @var AlmacenDePrueba */
    private $almacen;
    private $temporales = [];

    /** Lo mínimo que PHP reconoce como PDF por su contenido. */
    private function pdf()
    {
        return "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n";
    }

    private function usarAlmacenDePrueba()
    {
        $this->almacen = new AlmacenDePrueba();
        $this->app->instance(Almacen::class, $this->almacen);
    }

    private function borrarTemporales()
    {
        array_map('unlink', array_filter($this->temporales, 'file_exists'));
    }

    private function entregar($usuarioId, $tareaId, UploadedFile $archivo = null, array $server = [], $ruta = 'entrega')
    {
        $this->call('POST', "/mobile/v2/tareas/$tareaId/$ruta", [], [], $archivo ? ['archivo' => $archivo] : [], $server + [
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
