<?php

namespace App\Movil\Http;

use Illuminate\Http\Request;

trait CuerpoJson
{
    /** Solo el cuerpo JSON: así un número llega como número y no como texto. */
    private function pedido(Request $request)
    {
        $pedido = $request->isJson() ? $request->json()->all() : [];

        return is_array($pedido) ? $pedido : [];
    }
}
