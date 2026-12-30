<?php

use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Avisos\Mensaje;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Console\Kernel;

class EnviadorDePrueba implements Enviador
{
    public $enviados = [];
    public $respuestas = [];
    public $alEnviar;
    public $ultimo;

    public function enviar($direccion, Mensaje $mensaje)
    {
        $this->enviados[] = $direccion;
        $this->ultimo = $mensaje;
        if ($this->alEnviar) {
            call_user_func($this->alEnviar);
        }

        return isset($this->respuestas[$direccion]) ? $this->respuestas[$direccion] : self::ACEPTADO;
    }
}

trait EnviosDePrueba
{
    private $enviador;

    /** @before */
    public function usarEnviadorDePrueba()
    {
        $this->enviador = new EnviadorDePrueba();
        $this->app->instance(Enviador::class, $this->enviador);
    }

    private function telefono($usuarioId, $direccion)
    {
        DB::table('dispositivos')->insert([
            'user_id' => $usuarioId, 'direccion' => $direccion,
            'sesion_huella' => str_repeat('a', 64), 'visto_en' => date('Y-m-d H:i:s'),
        ]);
    }

    /** Los eventos del programador que corren ese comando, y no otro que empiece igual. */
    private function programados($comando)
    {
        $this->app->make(Kernel::class);

        return array_values(array_filter($this->app->make(Schedule::class)->events(), function ($evento) use ($comando) {
            return preg_match('/ ' . preg_quote($comando, '/') . '$/', $evento->command) === 1;
        }));
    }
}
