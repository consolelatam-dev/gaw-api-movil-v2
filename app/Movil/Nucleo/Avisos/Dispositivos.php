<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

/** Los teléfonos que reciben avisos. La dirección es la que se usa para enviarles uno. */
interface Dispositivos
{
    /** Si la dirección ya era de otra persona, pasa a ser de esta. */
    public function registrar($usuarioId, $direccion, $huellaDeSesion, DateTimeInterface $ahora);

    /**
     * @param int[] $usuariosIds
     * @return array por id de persona, las direcciones de sus teléfonos. Quien no tiene ninguno no aparece
     */
    public function direccionesDe(array $usuariosIds);

    public function quitar($direccion);

    public function quitarLosDeSesion($huellaDeSesion);
}
