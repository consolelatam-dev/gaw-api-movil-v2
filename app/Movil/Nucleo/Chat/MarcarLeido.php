<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;

class MarcarLeido
{
    private $puerta;
    private $conversaciones;

    public function __construct(PuertaDeConversacion $puerta, Conversaciones $conversaciones)
    {
        $this->puerta = $puerta;
        $this->conversaciones = $conversaciones;
    }

    /**
     * También en las de solo lectura: si no, el número de la pestaña no bajaría nunca.
     *
     * @param array $pedido hasta, el id del último mensaje que vio la persona, como llegó en el JSON
     */
    public function ejecutar(Usuario $usuario, $conversacionId, array $pedido)
    {
        $conversacion = $this->puerta->buscar($usuario, $conversacionId);
        $hasta = isset($pedido['hasta']) ? $pedido['hasta'] : null;
        if (!is_int($hasta) || $hasta < 1) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'hasta');
        }

        $this->conversaciones->marcarLeida($conversacion->id, $usuario->id, $hasta);
    }
}
