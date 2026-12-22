<?php

namespace App\Movil\Consola;

use App\Movil\Nucleo\Avisos\Corridas;
use App\Movil\Nucleo\Avisos\EnviarAvisosDePago;
use DateTimeImmutable;
use Illuminate\Console\Command;

/** Lo corre el programador de tareas cada minuto (app/Console/Kernel.php). */
class EnviarAvisosCommand extends Command
{
    protected $signature = 'movil:enviar-avisos
        {--a-las= : solo en local, para probar como si fuera otra hora: "20:00" o "tomorrow 10:00"}';
    protected $description = 'Envía un grupo de los avisos de pago que están en espera';

    public function handle(EnviarAvisosDePago $enviarAvisos, Corridas $corridas)
    {
        $hora = $this->option('a-las');
        if ($hora && !$this->laravel->environment('local', 'testing')) {
            $this->error('--a-las solo se puede usar en local.');

            return 1;
        }

        $cuenta = $enviarAvisos->ejecutar(new DateTimeImmutable($hora ?: 'now'));
        // Al final: si algo falla antes, no se anota y Cobranza alerta. La hora real, no la inventada con --a-las
        $corridas->anotar(new DateTimeImmutable());
        foreach ($cuenta as $resultado => $cantidad) {
            $this->line(str_replace('_', ' ', $resultado) . ": $cantidad");
        }
        if (!$cuenta) {
            $this->line('Nada por enviar a esta hora.');
        }

        return 0;
    }
}
