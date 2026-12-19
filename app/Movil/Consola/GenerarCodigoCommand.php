<?php

namespace App\Movil\Consola;

use App\Movil\Nucleo\Activacion\GenerarCodigo;
use App\Movil\Nucleo\Rechazo;
use Illuminate\Console\Command;

/** Atajo para probar en local. En la web, los códigos salen de Gestión > Acceso a la app. */
class GenerarCodigoCommand extends Command
{
    protected $signature = 'movil:codigo {usuario : id de la persona en users}';
    protected $description = 'Genera un código de activación para un alumno o encargado';

    public function handle(GenerarCodigo $generarCodigo)
    {
        try {
            $generado = $generarCodigo->ejecutar((int) $this->argument('usuario'));
        } catch (Rechazo $rechazo) {
            $this->error('Ese id no es de un alumno ni de un encargado.');

            return 1;
        }

        $usuario = $generado['usuario'];
        $this->info($generado['codigo']);
        $this->line("{$usuario->nombreCorto()}, {$usuario->rol()}. Vence el {$generado['venceEn']->format('d/m/Y')}.");

        return 0;
    }
}
