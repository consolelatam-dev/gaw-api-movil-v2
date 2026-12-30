<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeInterface;

interface AvisosDeChat
{
    /**
     * @return AvisoDeChat[] como estaban antes de apartarlos
     */
    public function tomar($personas, DateTimeInterface $ahora, DateTimeInterface $apartadosHasta);

    /**
     * Deja el aviso para otra hora, o sin nada por avisar si $desde es null. No hace nada si mientras tanto la persona
     * lo leyó o llegó otro mensaje: el aviso de ese mensaje no se puede perder.
     */
    public function dejar(
        AvisoDeChat $aviso,
        DateTimeInterface $apartadoHasta,
        DateTimeInterface $desde = null,
        $intentos = 0
    );
}
