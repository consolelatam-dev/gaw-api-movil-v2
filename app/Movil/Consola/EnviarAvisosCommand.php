<?php

namespace App\Movil\Consola;

use App\Movil\Nucleo\Avisos\Corridas;
use App\Movil\Nucleo\Avisos\EnviarAvisosDePago;
use DateTimeImmutable;
use Illuminate\Console\Command;

class EnviarAvisosCommand extends Command
{
    use ConHoraDePrueba;

    protected $signature = 'movil:enviar-avisos
        {--a-las= : solo en local, para probar como si fuera otra hora: "20:00" o "tomorrow 10:00"}';
    protected $description = 'Envía un grupo de los avisos de pago que están en espera';

    public function handle(EnviarAvisosDePago $enviarAvisos, Corridas $corridas)
    {
        $hora = $this->hora();
        if (!$hora) {
            return 1;
        }

        $cuenta = $enviarAvisos->ejecutar($hora);
        // Al final: si algo falla antes, no se anota y Cobranza alerta. La hora real, no la inventada con --a-las
        $corridas->anotar(new DateTimeImmutable());
        $this->mostrar($cuenta);

        return 0;
    }
}
