<?php

namespace App\Movil\Nucleo\Activacion;

use DateTimeInterface;

interface Codigos
{
    /** @return \App\Movil\Nucleo\Sesiones\Usuario|null */
    public function buscarPersona($usuarioId);

    /**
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
