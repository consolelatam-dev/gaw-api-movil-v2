<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Entregas\Almacen;
use App\Movil\Nucleo\Entregas\ArchivoRecibido;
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

    public function guardar($carpeta, $nombre, ArchivoRecibido $archivo)
    {
        $carpeta = trim(env('FILE_DIRECTORY') . '/' . $carpeta, '/');
        // Público, como en /mobile: la app del docente y la web lo abren por su dirección
        $guardado = Storage::disk(self::DISCO)->putFileAs($carpeta, new File($archivo->ruta), $nombre, 'public');
        if (!$guardado) {
            throw new RuntimeException('No se pudo guardar la entrega en el almacén.');
        }

        return $this->inicio() . '/' . $guardado;
    }

    public function borrar($direccion)
    {
        $inicio = $this->inicio() . '/';
        if (strpos($direccion, $inicio) === 0) {
            Storage::disk(self::DISCO)->delete(substr($direccion, strlen($inicio)));
        }
    }

    private function inicio()
    {
        return rtrim(env('DO_SPACES_ENDPOINT_CDN'), '/');
    }
}
