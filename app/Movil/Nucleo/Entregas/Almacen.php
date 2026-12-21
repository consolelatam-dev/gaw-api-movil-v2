<?php

namespace App\Movil\Nucleo\Entregas;

/** Donde quedan los archivos entregados (Spaces en los servidores). */
interface Almacen
{
    /** @return string la dirección desde la que se descarga */
    public function guardar($carpeta, $nombre, ArchivoRecibido $archivo);

    public function borrar($direccion);
}
