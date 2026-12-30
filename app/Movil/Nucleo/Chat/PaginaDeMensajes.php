<?php

namespace App\Movil\Nucleo\Chat;

class PaginaDeMensajes
{
    /** @var Mensaje[] del más viejo al más nuevo */
    public $mensajes;
    /** Quedan más en la dirección que se pidió: más nuevos con `despues_de`, más viejos en los otros casos. */
    public $hayMas;
    public $soloLectura;

    public function __construct(array $mensajes, $hayMas, $soloLectura)
    {
        $this->mensajes = $mensajes;
        $this->hayMas = (bool) $hayMas;
        $this->soloLectura = (bool) $soloLectura;
    }
}
