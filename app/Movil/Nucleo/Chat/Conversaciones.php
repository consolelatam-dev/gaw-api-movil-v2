<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeInterface;

interface Conversaciones
{
    /** @return int cuántas conversaciones de esa persona tienen algo sin leer, no cuántos mensajes */
    public function conAlgoSinLeer($usuarioId);

    /**
     * @return array ['id' => int, 'nueva' => bool]
     */
    public function abrir(Contacto $contacto, DateTimeInterface $ahora);

    /** @return Conversacion|null */
    public function buscar($id);

    /**
     * @param int|null $antesDe solo las de último mensaje menor; null para empezar por la más reciente
     * @return ConversacionEnLista[] de la más reciente a la más vieja, como mucho $cuantas
     */
    public function deUsuario($usuarioId, $antesDe, $cuantas);

    public function marcarLeida($id, $usuarioId, $hasta);
}
