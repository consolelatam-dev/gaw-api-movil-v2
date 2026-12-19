<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

/** Los avisos pedidos. Aquí solo se guardan: enviarlos es otro paso. */
interface Avisos
{
    /**
     * Aparta a esas personas mientras corre $accion. Si otro quiere avisarles a la vez, espera su turno
     * y al revisar ya encuentra el aviso: sin esto, dos clics al mismo tiempo avisarían dos veces.
     *
     * @param int[] $usuariosIds
     * @return mixed lo que devuelva $accion
     */
    public function apartando(array $usuariosIds, callable $accion);

    /** @param int[] $usuariosIds */
    public function dejarEnEspera(array $usuariosIds, $tipo, $autorId, DateTimeInterface $ahora);
}
