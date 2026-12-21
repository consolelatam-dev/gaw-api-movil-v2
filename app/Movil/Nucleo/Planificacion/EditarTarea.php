<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class EditarTarea
{
    private $loSuyo;
    private $planificacion;

    public function __construct(LoSuyo $loSuyo, Planificacion $planificacion)
    {
        $this->loSuyo = $loSuyo;
        $this->planificacion = $planificacion;
    }

    /** "tema_id" puede ser otro tema, pero de la misma unidad (regla 36). */
    public function ejecutar(Usuario $usuario, $tareaId, array $pedido, DateTimeInterface $ahora)
    {
        $unidadId = $this->loSuyo->unidadDeTarea($usuario, $tareaId, $ahora);
        $temaId = isset($pedido['tema_id']) ? $pedido['tema_id'] : null;
        if (!is_int($temaId)) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        $this->planificacion->transaccion(function () use ($unidadId, $tareaId, $temaId, $pedido, $ahora) {
            $unidad = $this->planificacion->bloquearUnidad($unidadId);
            $guardada = $this->planificacion->tarea($tareaId);
            $datos = DatosDeTarea::desde($pedido, $ahora, $guardada->vence);
            $unidad->revisarTarea($temaId, $guardada->id, $datos->centesimas);
            // Regla 33
            if ($guardada->notaMasAlta !== null && $datos->centesimas < $guardada->notaMasAlta) {
                throw Rechazo::enCampo(Rechazo::MENOS_QUE_UNA_NOTA, 'valor');
            }
            $this->planificacion->cambiarTarea($guardada->id, $temaId, $datos);
        });
    }
}
