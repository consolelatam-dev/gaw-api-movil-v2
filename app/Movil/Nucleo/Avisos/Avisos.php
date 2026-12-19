<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

/** Los avisos pedidos: es la cola de los que esperan y el historial de los que ya terminaron. */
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

    /**
     * Aparta los más viejos que ya pueden salir y les cuenta un intento. Hasta $apartadosHasta nadie más los toma:
     * así dos procesos a la vez no envían el mismo.
     *
     * @return AvisoPorEnviar[]
     */
    public function tomar($tipo, $cuantos, $maximoDeIntentos, DateTimeInterface $ahora, DateTimeInterface $apartadosHasta);

    public function reintentarDesde($id, DateTimeInterface $desde);

    /** @param string $estado Aviso::ENVIADO, FALLO o CANCELADO */
    public function terminar($id, $estado, DateTimeInterface $enviadoEn = null);

    /** @return int cuántos seguían en espera desde antes de $pedidosAntesDe */
    public function darPorFallidos(DateTimeInterface $pedidosAntesDe);
}
