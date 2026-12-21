<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class CrearTema
{
    private $loSuyo;
    private $planificacion;

    public function __construct(LoSuyo $loSuyo, Planificacion $planificacion)
    {
        $this->loSuyo = $loSuyo;
        $this->planificacion = $planificacion;
    }

    /** @return int el id del tema nuevo */
    public function ejecutar(Usuario $usuario, $unidadId, array $pedido, DateTimeInterface $ahora)
    {
        $unidadId = $this->loSuyo->unidad($usuario, $unidadId, $ahora);
        $datos = DatosDeTema::desde($pedido);

        return $this->planificacion->transaccion(function () use ($unidadId, $datos) {
            $this->planificacion->bloquearUnidad($unidadId)->revisarTema(null, $datos);

            return $this->planificacion->crearTema($unidadId, $datos);
        });
    }
}
