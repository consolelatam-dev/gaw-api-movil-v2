<?php

namespace App\Movil\Nucleo\Comentarios;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

interface Comentarios
{
    /**
     * @param int|null $antesDe solo los de id menor; null para empezar por los más nuevos
     * @return Comentario[] del más nuevo al más viejo, como mucho $cuantos
     */
    public function anteriores($tareaId, $antesDe, $cuantos);

    /** @return Comentario el comentario ya guardado */
    public function agregar($tareaId, Usuario $autor, $texto, DateTimeInterface $ahora);
}
