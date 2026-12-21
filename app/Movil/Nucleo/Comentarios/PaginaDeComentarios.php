<?php

namespace App\Movil\Nucleo\Comentarios;

/** Una página de comentarios, del más viejo al más nuevo, y si hay más viejos todavía (regla 88). */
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
