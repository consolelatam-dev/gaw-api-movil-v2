<?php

namespace App\Movil\Consola;

use App\Movil\Nucleo\Chat\EnviarAvisosDeChat;
use Illuminate\Console\Command;

class EnviarAvisosDeChatCommand extends Command
{
    use ConHoraDePrueba;

    protected $signature = 'movil:enviar-avisos-de-chat
        {--a-las= : solo en local, para probar como si fuera otra hora: "17:00" o "monday 07:00"}';
    protected $description = 'Avisa a quienes tienen mensajes del chat sin leer';

    public function handle()
    {
        if (!config('movil.chat')) {
            $this->line('El chat está apagado.');

            return 0;
        }
        $hora = $this->hora();
        if (!$hora) {
            return 1;
        }
        // Recién aquí: con el chat apagado puede no haber credencial de Firebase, y crearlo fallaría
        $this->mostrar($this->laravel->make(EnviarAvisosDeChat::class)->ejecutar($hora));

        return 0;
    }
}
