<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Sesiones\Usuario;
use Illuminate\Http\Request;

/** Quién pide, cuando entró por la web de gaw y no por la app. */
trait PedidoDeLaWeb
{
    private function usuario(Request $request)
    {
        $usuario = $request->user();

        return new Usuario($usuario->id, $usuario->first_name, $usuario->last_name, $usuario->email, $usuario->role);
    }
}
