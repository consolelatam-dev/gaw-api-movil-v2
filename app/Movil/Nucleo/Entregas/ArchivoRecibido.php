<?php

namespace App\Movil\Nucleo\Entregas;

/** El archivo que mandó el teléfono, ya revisado por PHP. El tipo sale del contenido, no del nombre. */
class ArchivoRecibido
{
    /** El nombre que tenía en el teléfono. */
    public $nombre;
    /** La extensión que corresponde al contenido, como "pdf". Null si no se reconoce. */
    public $extensionReal;
    /** Como "application/pdf", también según el contenido. */
    public $tipo;
    public $bytes;
    /** Dónde lo dejó PHP mientras dura el pedido. */
    public $ruta;
    /** PHP lo descartó por pasar su tope: no hay contenido. */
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
