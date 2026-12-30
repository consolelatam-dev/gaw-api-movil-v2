<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeInterface;

interface Mensajes
{
    /**
     * @param int|null $antesDe solo los de id menor; null para empezar por los más nuevos
     * @return Mensaje[] del más nuevo al más viejo, como mucho $cuantos
     */
    public function anteriores($conversacionId, $antesDe, $cuantos);

    /** @return Mensaje[] los de id mayor, del más viejo al más nuevo, como mucho $cuantos */
    public function posteriores($conversacionId, $despuesDe, $cuantos);

    /** @return Mensaje|null el que esa persona ya envió con ese número, en cualquier conversación */
    public function conNumero($autorId, $numeroUnico);

    /**
     * Guarda el mensaje, suma uno a los sin leer del otro y anota desde cuándo avisarle, o ninguna de las tres cosas.
     * Si esa persona ya usó el número, no guarda nada y devuelve el primero.
     *
     * @return array ['mensaje' => Mensaje, 'nuevo' => bool]
     */
    public function guardar(
        Conversacion $conversacion,
        $autorId,
        $texto,
        $numeroUnico,
        DateTimeInterface $ahora,
        DateTimeInterface $avisarDesde
    );
}
