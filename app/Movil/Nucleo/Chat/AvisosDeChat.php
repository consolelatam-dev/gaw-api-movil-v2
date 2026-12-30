<?php

namespace App\Movil\Nucleo\Chat;

use DateTimeInterface;

interface AvisosDeChat
{
    /**
     * Aparta los que ya tocan, de hasta $personas personas y siempre todos los de cada una, para que otra corrida no
     * los tome. Los que llevan más tiempo esperando, primero.
     *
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
