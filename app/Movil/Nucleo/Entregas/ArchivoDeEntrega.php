<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Rechazo;
use DateTimeInterface;

/** Revisa y sube el archivo de una entrega. Lo usan entregar y cambiar, para que acepten lo mismo (reglas 52 a 54 y 63). */
class ArchivoDeEntrega
{
    /** Lo que /mobile anuncia desde siempre. El servidor puede tener un tope menor. */
    const MAXIMO_BYTES = 10000000;
    const EXTENSIONES = ['jpg', 'jpeg', 'png', 'bmp', 'gif', 'pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx'];

    /** Un emoji no cabe en la base (utf8 de 3 bytes). Los dos últimos son los invisibles que unen o acompañan emojis. */
    const EMOJIS = '/[\x{10000}-\x{10FFFF}\x{200D}\x{FE0F}]/u';

    private $almacen;
    /** @var callable devuelve un número de 0 a 9999 */
    private $azar;

    /** @param callable|null $azar solo las pruebas lo cambian, para saber qué número sale */
    public function __construct(Almacen $almacen, callable $azar = null)
    {
        $this->almacen = $almacen;
        $this->azar = $azar ?: function () {
            return random_int(0, 9999);
        };
    }

    /**
     * @param ArchivoRecibido|null $archivo null si el pedido no traía archivo
     * @param int $topeDelServidor lo que deja pasar PHP en este servidor
     */
    public function revisar($archivo, $topeDelServidor)
    {
        $tope = min(self::MAXIMO_BYTES, $topeDelServidor);
        if (!$archivo) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'archivo');
        }
        if ($archivo->excedeElTope || $archivo->bytes > $tope) {
            throw Rechazo::conDatos(Rechazo::ARCHIVO_MUY_GRANDE, ['maximo_bytes' => (int) $tope]);
        }
        if ($archivo->bytes === 0 || !in_array($archivo->extensionReal, self::EXTENSIONES, true)) {
            throw new Rechazo(Rechazo::ARCHIVO_NO_ACEPTADO);
        }
    }

    /** @return string la dirección desde la que se descarga */
    public function subir(TareaPorEntregar $tarea, ArchivoRecibido $archivo, DateTimeInterface $ahora)
    {
        return $this->almacen->guardar($tarea->carpeta(), $this->nombreEnElAlmacen($tarea, $archivo, $ahora), $archivo);
    }

    public function borrar($direccion)
    {
        $this->almacen->borrar($direccion);
    }

    /**
     * "mi tarea.pdf" queda "mi_tarea__1797189815" + asignación + 4 cifras al azar + ".pdf" (reglas 98 y 99).
     * La asignación es distinta para cada alumno: dos compañeros nunca chocan, aunque lleguen en el mismo segundo.
     * El azar cubre dos cambios del mismo alumno en el mismo segundo. Después de "__" van solo cifras, como en
     * /mobile, para que Entrega saque el nombre original igual que antes.
     */
    private function nombreEnElAlmacen(TareaPorEntregar $tarea, ArchivoRecibido $archivo, DateTimeInterface $ahora)
    {
        // No se usa basename: se come la primera letra si lleva tilde ("Álgebra.pdf" quedaba "lgebra.pdf")
        $carpetas = explode('/', str_replace('\\', '/', $archivo->nombre));
        $nombre = end($carpetas);
        $punto = strrpos($nombre, '.');
        $base = $punto === false ? $nombre : substr($nombre, 0, $punto);
        // Si el nombre no es UTF-8 válido, preg_replace da null y queda como si no tuviera nombre
        $base = trim(preg_replace(self::EMOJIS, '', $base));
        $base = str_replace(' ', '_', $base === '' ? 'entrega' : $base);
        $extension = $this->extension($punto === false ? '' : substr($nombre, $punto + 1), $archivo);

        $unico = $ahora->getTimestamp() . $tarea->asignacionId . sprintf('%04d', call_user_func($this->azar));

        return $base . '__' . $unico . '.' . $extension;
    }

    /**
     * La que escribió el alumno, si es una de las aceptadas. Si no, la del contenido: un texto llamado "tarea.html" se
     * abriría como página web. No se usa siempre la del contenido porque confunde algunos Excel viejos con Word.
     */
    private function extension($escrita, ArchivoRecibido $archivo)
    {
        return in_array(strtolower($escrita), self::EXTENSIONES, true) ? $escrita : $archivo->extensionReal;
    }
}
