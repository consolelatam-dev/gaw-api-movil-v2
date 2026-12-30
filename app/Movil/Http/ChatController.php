<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Chat\VerSinLeer;
use Illuminate\Http\Request;

class ChatController
{
    public function sinLeer(Request $request, VerSinLeer $verSinLeer)
    {
        $chat = $verSinLeer->ejecutar($request->attributes->get(ExigirSesion::SESION)['usuario']);

        return response()->json(['activo' => $chat['activo'], 'sin_leer' => $chat['sinLeer']]);
    }
}
