<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Regla 30: el tema se queda en su unidad. Por eso el pedido no la trae. */
class EditarTema
{
    private $loSuyo;
    private $planificacion;

    public function __construct(LoSuyo $loSuyo, Planificacion $planificacion)
    {
        $this->loSuyo = $loSuyo;
        $this->planificacion = $planificacion;
    }

    public function ejecutar(Usuario $usuario, $temaId, array $pedido, DateTimeInterface $ahora)
    {
        $unidadId = $this->loSuyo->unidadDeTema($usuario, $temaId, $ahora);
        $datos = DatosDeTema::desde($pedido);

        $this->planificacion->transaccion(function () use ($unidadId, $temaId, $datos) {
            $this->planificacion->bloquearUnidad($unidadId)->revisarTema((int) $temaId, $datos);
            $this->planificacion->cambiarTema($temaId, $datos);
        });
    }
}
