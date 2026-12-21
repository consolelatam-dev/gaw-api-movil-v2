<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\Entrega;
use Exception;

/** Cómo quedó la entrega y, si el archivo viejo no se pudo borrar, por qué (regla 65). */
class CambioDeEntrega
{
    /** @var Entrega */
    public $entrega;
    /** @var Exception|null */
    public $fallaAlBorrarElAnterior;

    public function __construct(Entrega $entrega, Exception $fallaAlBorrarElAnterior = null)
    {
        $this->entrega = $entrega;
        $this->fallaAlBorrarElAnterior = $fallaAlBorrarElAnterior;
    }
}
