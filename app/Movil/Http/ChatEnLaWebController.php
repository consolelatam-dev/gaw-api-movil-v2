<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Chat\EnviarMensaje;
use App\Movil\Nucleo\Chat\PuertaDelChat;
use Illuminate\Http\Request;

class ChatEnLaWebController
{
    use AtiendeChats;
    use PedidoDeLaWeb;

    public function pantalla(Request $request, PuertaDelChat $puerta)
    {
        $usuario = $this->usuario($request);
        $puerta->revisar($usuario);

        return view('layouts.chats.index', [
            'esDocente' => $usuario->rol() === 'docente',
            'maximo' => EnviarMensaje::MAXIMO,
            'ciclo' => date('Y'),
            'hoy' => date('d/m/Y'),
        ]);
    }
}
