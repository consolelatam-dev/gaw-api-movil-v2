<?php

namespace App\Movil\Nucleo\Activacion;

use DateTimeInterface;

/** Un código por persona. Nunca recibe el código, solo su huella. */
interface Codigos
{
    /** @return \App\Movil\Nucleo\Sesiones\Usuario|null */
    public function buscarPersona($usuarioId);

    /**
     * Reemplaza el código anterior de cada persona, si tenía, y anota quién los generó: todo o nada.
     *
     * @param string[] $huellas la clave es el id de la persona
     * @param int|null $autorId null si se generó desde la consola
     */
    public function guardar(array $huellas, $autorId, DateTimeInterface $ahora, DateTimeInterface $venceEn);

    /** @return \App\Movil\Nucleo\Sesiones\Usuario|null de quién es, si todavía sirve */
    public function buscarDueno($huella, DateTimeInterface $ahora);

    /**
     * Gasta el código, cambia el correo y la clave, y cierra las sesiones de esa persona: todo o nada.
     * Lanza Rechazo si el código ya no sirve o si el correo es de otra cuenta.
     */
    public function activar($huella, $correo, $claveCifrada, DateTimeInterface $ahora);
}
