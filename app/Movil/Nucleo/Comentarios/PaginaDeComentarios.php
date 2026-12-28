<?php

namespace App\Movil\Nucleo\Comentarios;

class PaginaDeComentarios
{
    /** @var Comentario[] */
    public $comentarios;
    public $hayMas;

    public function __construct(array $comentarios, $hayMas)
    {
        $this->comentarios = $comentarios;
        $this->hayMas = (bool) $hayMas;
    }
}
