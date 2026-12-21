<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Rechazo;

/** Lo que el docente mandó para un tema, ya revisado campo por campo (reglas 26 y 28). */
class DatosDeTema
{
    public $titulo;
    /** @var string|null */
    public $descripcion;
    public $puntos;

    private function __construct($titulo, $descripcion, $puntos)
    {
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->puntos = $puntos;
    }

    public static function desde(array $pedido)
    {
        $puntos = isset($pedido['puntos']) ? $pedido['puntos'] : null;
        if (!is_int($puntos)) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }
        if ($puntos < 1) {
            throw Rechazo::enCampo(Rechazo::PUNTOS_INVALIDOS, 'puntos');
        }

        return new self(
            Textos::titulo(isset($pedido['titulo']) ? $pedido['titulo'] : null),
            Textos::opcional(isset($pedido['descripcion']) ? $pedido['descripcion'] : null, 'descripcion'),
            $puntos
        );
    }
}
