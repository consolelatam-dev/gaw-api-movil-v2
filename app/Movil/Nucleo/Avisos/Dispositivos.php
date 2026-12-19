<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

/** Los teléfonos que reciben avisos. La dirección es la que se usa para enviarles uno. */
interface Dispositivos
{
    /** Si la dirección ya era de otra persona, pasa a ser de esta. */
    public function registrar($usuarioId, $direccion, $huellaDeSesion, DateTimeInterface $ahora);

    public function quitar($direccion);

    public function quitarLosDeSesion($huellaDeSesion);
}
