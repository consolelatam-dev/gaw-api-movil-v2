<?php

namespace App\Movil\Nucleo\Chat;

interface TiempoReal
{
    /** @return string|null a dónde se conecta la app; null si el colegio no tiene socket */
    public function direccion();

    /** @return array ['canal' => string, 'pase' => string] */
    public function pase($conexion, $usuarioId);

    /** Nunca lanza un error: cuando se llama, el mensaje ya está guardado. */
    public function avisar($usuarioId, $conversacionId);
}
