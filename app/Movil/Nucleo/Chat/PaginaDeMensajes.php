<?php

namespace App\Movil\Nucleo\Chat;

class PaginaDeMensajes
{
    /** @var Mensaje[] del más viejo al más nuevo */
    public $mensajes;
    public $hayMas;
    public $soloLectura;

    public function __construct(array $mensajes, $hayMas, $soloLectura)
    {
        $this->mensajes = $mensajes;
        $this->hayMas = (bool) $hayMas;
        $this->soloLectura = (bool) $soloLectura;
    }
}
