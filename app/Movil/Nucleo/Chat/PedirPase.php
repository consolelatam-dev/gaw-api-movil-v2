<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;

class PedirPase
{
    // No aflojar: se firma lo que llega, y con otra forma se podría conseguir la firma de un canal ajeno o de un aviso
    const CONEXION = '/\A[0-9]{1,20}\.[0-9]{1,20}\z/';

    private $puerta;
    private $tiempoReal;

    public function __construct(PuertaDelChat $puerta, TiempoReal $tiempoReal)
    {
        $this->puerta = $puerta;
        $this->tiempoReal = $tiempoReal;
    }

    /**
     * @param array $pedido conexion, el número que el socket le dio a la app, como llegó en el JSON
     * @return array ['canal' => string, 'pase' => string]
     */
    public function ejecutar(Usuario $usuario, array $pedido)
    {
        $this->puerta->revisar($usuario);
        if ($this->tiempoReal->direccion() === null) {
            throw new Rechazo(Rechazo::SIN_TIEMPO_REAL);
        }
        $conexion = isset($pedido['conexion']) ? $pedido['conexion'] : null;
        if (!is_string($conexion) || !preg_match(self::CONEXION, $conexion)) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'conexion');
        }

        return $this->tiempoReal->pase($conexion, $usuario->id);
    }
}
