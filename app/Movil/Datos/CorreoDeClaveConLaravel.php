<?php

namespace App\Movil\Datos;

use App\Mail\EnlaceDeClave;
use App\Movil\Nucleo\Claves\CorreoDeClave;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use App\Parametros;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class CorreoDeClaveConLaravel implements CorreoDeClave
{
    public function enviar(Usuario $usuario, $token)
    {
        // La dirección sale de APP_URL y no del pedido: quien pide podría inventarla y recibir él el enlace (regla 10)
        $enlace = rtrim(config('app.url'), '/') . '/clave/' . $token;
        $colegio = Parametros::where('parametro', 'ESTABLECIMIENTO')->value('valor') ?: 'Tu colegio';

        try {
            Mail::to($usuario->correo)->send(new EnlaceDeClave($enlace, $colegio));
            // Una dirección rechazada no lanza ningún error: hay que preguntarlo
            if (Mail::failures()) {
                throw new RuntimeException('El servidor de correo rechazó la dirección.');
            }
        } catch (Exception $e) {
            Log::error('No salió el correo para elegir contraseña', [
                'usuario' => $usuario->id, 'excepcion' => get_class($e), 'mensaje' => $e->getMessage(),
            ]);
            throw new Rechazo(Rechazo::CORREO_NO_ENVIADO);
        }
    }
}
