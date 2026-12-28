<?php

namespace App\Movil\Nucleo\Entregas;

/** El archivo que mandó el teléfono, ya revisado por PHP. El tipo sale del contenido, no del nombre. */
class ArchivoRecibido
{
    public $nombre;
    public $extensionReal;
    public $tipo;
    public $bytes;
    public $ruta;
    public $excedeElTope = false;

    public function __construct($nombre, $extensionReal, $tipo, $bytes, $ruta)
    {
        $this->nombre = (string) $nombre;
        $this->extensionReal = $extensionReal === null ? null : strtolower($extensionReal);
        $this->tipo = (string) $tipo;
        $this->bytes = (int) $bytes;
        $this->ruta = $ruta;
    }

    public static function descartadoPorGrande()
    {
        $archivo = new self('', null, '', 0, null);
        $archivo->excedeElTope = true;

        return $archivo;
    }
}
