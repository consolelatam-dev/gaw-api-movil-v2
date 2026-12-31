<?php

namespace App\Movil\Http;

use Illuminate\Http\Request;

class ChatController
{
    use AtiendeChats;

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
