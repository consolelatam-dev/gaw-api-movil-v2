<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Entrega;

/** La entrega de un alumno, con lo que hace falta para calificarla. */
class EntregaPorCalificar
{
    public $asignacionId;
    /** Lo que vale la tarea: la nota no puede pasar de ahí. */
    public $valor;
    /** @var Entrega */
    public $entrega;

    public function __construct($asignacionId, $valor, Entrega $entrega)
    {
        $this->asignacionId = (int) $asignacionId;
        $this->valor = (float) $valor;
        $this->entrega = $entrega;
    }

    public function sinEntregar()
    {
        return $this->entrega->estado === Entrega::SIN_ENTREGAR;
    }

    /** @return int|null la nota guardada, por 100 */
    public function centavos()
    {
        return Centavos::de($this->entrega->nota);
    }
}
