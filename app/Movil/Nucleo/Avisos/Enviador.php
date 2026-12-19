<?php

namespace App\Movil\Nucleo\Avisos;

/** Quien lleva el aviso hasta el teléfono. En producción será Firebase. */
interface Enviador
{
    /** Lo recibió quien lo entrega. No quiere decir que la persona lo vio. */
    const ACEPTADO = 'aceptado';
    /** Ese teléfono ya no tiene la app: no hay que volver a usar la dirección. */
    const YA_NO_EXISTE = 'ya_no_existe';
    /** Algo falló ahora, pero más tarde puede funcionar. */
    const NO_SE_PUDO = 'no_se_pudo';

    /**
     * Si no hay conexión responde NO_SE_PUDO, sin lanzar una excepción: los demás avisos del grupo deben seguir.
     *
     * @return string uno de los tres de arriba
     */
    public function enviar($direccion, Mensaje $mensaje);
}
