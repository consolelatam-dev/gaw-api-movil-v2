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

    /**
     * Las que tienen mensajes, también las de años pasados y las de personas dadas de baja.
     *
     * @param int|null $antesDe solo las de último mensaje menor; null para empezar por la más reciente
     * @return ConversacionEnLista[] de la más reciente a la más vieja, como mucho $cuantas
     */
    public function deUsuario($usuarioId, $antesDe, $cuantas);

    /** Nunca retrocede, y no pasa del último mensaje que hay. Lo que llegue después sigue sin leer. Leído todo, ya no se avisa. */
    public function marcarLeida($id, $usuarioId, $hasta);
}
