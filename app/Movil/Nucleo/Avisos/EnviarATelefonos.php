<?php

namespace App\Movil\Nucleo\Avisos;

/** Manda un aviso a todos los teléfonos de una persona, y olvida los que ya no existen. */
class EnviarATelefonos
{
    private $dispositivos;
    private $enviador;

    public function __construct(Dispositivos $dispositivos, Enviador $enviador)
    {
        $this->dispositivos = $dispositivos;
        $this->enviador = $enviador;
    }

    /**
     * Con que un teléfono lo acepte ya está enviado: repetirlo por el que falló haría sonar dos veces a los otros.
     *
     * @return string ACEPTADO; NO_SE_PUDO si vale la pena reintentar; YA_NO_EXISTE si no queda ningún teléfono
     */
    public function ejecutar(array $direcciones, Mensaje $mensaje)
    {
        $respuestas = [];
        foreach ($direcciones as $direccion) {
            $respuesta = $this->enviador->enviar($direccion, $mensaje);
            if ($respuesta === Enviador::YA_NO_EXISTE) {
                $this->dispositivos->quitar($direccion);
            }
            $respuestas[] = $respuesta;
        }
        foreach ([Enviador::ACEPTADO, Enviador::NO_SE_PUDO] as $resultado) {
            if (in_array($resultado, $respuestas, true)) {
                return $resultado;
            }
        }

        return Enviador::YA_NO_EXISTE;
    }
}
