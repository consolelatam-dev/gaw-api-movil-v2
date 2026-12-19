<?php

namespace App\Movil\Nucleo\Avisos;

/** Lo que se lee en el teléfono. Nunca lleva nombres ni montos: la pantalla bloqueada la ve cualquiera. */
class Mensaje
{
    public $titulo;
    public $texto;

    private function __construct($titulo, $texto)
    {
        $this->titulo = $titulo;
        $this->texto = $texto;
    }

    public static function pagoPendiente()
    {
        return new self('Tienes un pago pendiente', 'Toca para ver el detalle');
    }
}
