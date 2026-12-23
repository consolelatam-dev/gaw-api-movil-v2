<?php

namespace App\Traits;

use Illuminate\Http\Exception\HttpResponseException;

/** Corta el pedido con la forma de respuesta de siempre. Se llama fuera del try: adentro, el catch la convertiría en un 500. */
trait RechazaPedidos
{
    private function rechazar($estado, $mensaje)
    {
        throw new HttpResponseException(response()->json(['result' => false, 'message' => $mensaje, 'records' => []], $estado));
    }
}
