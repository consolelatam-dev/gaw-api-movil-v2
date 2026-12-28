<?php

namespace App\Movil\Nucleo\Avisos;

interface Enviador
{
    const ACEPTADO = 'aceptado';
    const YA_NO_EXISTE = 'ya_no_existe';
    const NO_SE_PUDO = 'no_se_pudo';

    /**
     * Si no hay conexión responde NO_SE_PUDO, sin lanzar una excepción: los demás avisos del grupo deben seguir.
     *
     * @return string uno de los tres de arriba
     */
    public function enviar($direccion, Mensaje $mensaje);
}
