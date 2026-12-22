<?php

namespace App\Movil\Nucleo\Entregas;

use DateTimeInterface;

/** Donde quedan los archivos entregados (Spaces en los servidores). */
interface Almacen
{
    /** @return string la dirección del archivo. Si se guardó privado, sola no alcanza para abrirlo */
    public function guardar($carpeta, $nombre, ArchivoRecibido $archivo);

    public function borrar($direccion);

    /** @return string una dirección que abre ese archivo sin sesión, pero solo hasta $vence */
    public function enlace($direccion, DateTimeInterface $vence);
}
