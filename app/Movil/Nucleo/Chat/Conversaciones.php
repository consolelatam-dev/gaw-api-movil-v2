<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeInterface;

interface Conversaciones
{
    /** @return int cuántas conversaciones de esa persona tienen algo sin leer, no cuántos mensajes */
    public function conAlgoSinLeer($usuarioId);

    /**
     * La de ese alumno con ese docente en esa clase. Si no existe la crea, aunque los dos la abran a la vez.
     *
     * @return array ['id' => int, 'nueva' => bool]
     */
    public function abrir(Contacto $contacto, DateTimeInterface $ahora);

    /** @return Conversacion|null */
    public function buscar($id);
}
