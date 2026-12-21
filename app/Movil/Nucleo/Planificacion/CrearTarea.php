<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class CrearTarea
{
    private $loSuyo;
    private $planificacion;

    public function __construct(LoSuyo $loSuyo, Planificacion $planificacion)
    {
        $this->loSuyo = $loSuyo;
        $this->planificacion = $planificacion;
    }

    /** @return int el id de la tarea nueva, ya asignada a la sección (regla 37) */
    public function ejecutar(Usuario $usuario, $temaId, array $pedido, DateTimeInterface $ahora)
    {
        $unidadId = $this->loSuyo->unidadDeTema($usuario, $temaId, $ahora);
        $datos = DatosDeTarea::desde($pedido, $ahora);

        return $this->planificacion->transaccion(function () use ($unidadId, $temaId, $datos) {
            $this->planificacion->bloquearUnidad($unidadId)->revisarTarea((int) $temaId, null, $datos->centesimas);

            return $this->planificacion->crearTarea($temaId, $datos);
        });
    }
}
