<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Entregas\Almacen;
use App\Movil\Nucleo\Entregas\ArchivoRecibido;
use DateTimeInterface;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Los mismos lugares que usa /mobile: el disco do_spaces, la carpeta de FILE_DIRECTORY y la dirección de
 * DO_SPACES_ENDPOINT_CDN. En local, el servicio "archivos" de Docker imita a Spaces.
 */
class AlmacenEnSpaces implements Almacen
{
    const DISCO = 'do_spaces';

    private $visibilidad;
    private $visibleEn;

    /**
     * @param string $visibilidad private o public
     * @param string|null $visibleEn solo en local: cómo se llega al almacén desde afuera de Docker
     */
    public function __construct($visibilidad, $visibleEn = null)
    {
        $this->visibilidad = $visibilidad;
        $this->visibleEn = $visibleEn;
    }

    public function guardar($carpeta, $nombre, ArchivoRecibido $archivo)
    {
        $carpeta = trim(env('FILE_DIRECTORY') . '/' . $carpeta, '/');
        $guardado = Storage::disk(self::DISCO)->putFileAs($carpeta, new File($archivo->ruta), $nombre, $this->visibilidad);
        if (!$guardado) {
            throw new RuntimeException('No se pudo guardar la entrega en el almacén.');
        }

        return $this->inicio() . '/' . $guardado;
    }

    public function borrar($direccion)
    {
        $clave = $this->clave($direccion);
        if ($clave !== null) {
            Storage::disk(self::DISCO)->delete($clave);
        }
    }

    /**
     * Laravel 5.3 no sabe firmar: lo hace la librería de Amazon, sin conectarse a nada. Se firma hacia el almacén y no
     * hacia el CDN, que guarda copias y podría seguir dando el archivo después de vencer.
     */
    public function enlace($direccion, DateTimeInterface $vence)
    {
        $clave = $this->clave($direccion);
        if ($clave === null) {
            // Guardado en otro lugar, antes de este almacén: no se puede firmar, y ya era público
            return $direccion;
        }
        $cliente = Storage::disk(self::DISCO)->getDriver()->getAdapter()->getClient();
        $pedido = $cliente->getCommand('GetObject', [
            'Bucket' => env('DO_SPACES_BUCKET'),
            'Key' => $clave,
            '@use_path_style_endpoint' => $this->visibleEn !== null,
        ]);
        $enlace = (string) $cliente->createPresignedRequest($pedido, $vence)->getUri();

        return $this->visibleEn === null ? $enlace : $this->desdeAfuera($enlace);
    }

    /** El proxy local le devuelve al almacén el nombre con el que se firmó: por eso la firma sigue valiendo. */
    private function desdeAfuera($enlace)
    {
        return $this->visibleEn . substr($enlace, strlen(rtrim(env('DO_SPACES_ENDPOINT'), '/')));
    }

    /** @return string|null dónde está dentro del almacén. Null si no es de este almacén */
    private function clave($direccion)
    {
        $inicio = $this->inicio() . '/';

        return strpos($direccion, $inicio) === 0 ? substr($direccion, strlen($inicio)) : null;
    }

    private function inicio()
    {
        return rtrim(env('DO_SPACES_ENDPOINT_CDN'), '/');
    }
}
