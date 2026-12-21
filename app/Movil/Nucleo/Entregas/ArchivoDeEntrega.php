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
        $nombre = basename(str_replace('\\', '/', $archivo->nombre));
        $punto = strrpos($nombre, '.');
        $base = $punto === false ? $nombre : substr($nombre, 0, $punto);
        $extension = $punto === false ? '.' . $archivo->extensionReal : substr($nombre, $punto);
        $base = str_replace(' ', '_', $base === '' ? 'entrega' : $base);

        $unico = $ahora->getTimestamp() . $tarea->asignacionId . sprintf('%04d', call_user_func($this->azar));

        return $base . '__' . $unico . $extension;
    }
}
