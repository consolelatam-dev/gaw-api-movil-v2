<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Avisos\Mensaje;

/**
 * Para desarrollar sin Firebase: anota el aviso en un archivo y nada sale de esta computadora.
 * entorno/enviar-avisos.py lee ese archivo y lo muestra en el emulador.
 */
class EnviadorLocal implements Enviador
{
    private $archivo;

    public function __construct($archivo)
    {
        $this->archivo = $archivo;
    }

    public function enviar($direccion, Mensaje $mensaje)
    {
        $linea = json_encode(
            ['direccion' => $direccion, 'titulo' => $mensaje->titulo, 'texto' => $mensaje->texto],
            JSON_UNESCAPED_UNICODE
        );

        return file_put_contents($this->archivo, "$linea\n", FILE_APPEND | LOCK_EX) ? self::ACEPTADO : self::NO_SE_PUDO;
    }
}
