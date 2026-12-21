<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Docencia\CalificarEntrega;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** El docente califica una entrega o corrige la nota. Las reglas están en el núcleo. */
class CalificacionController
{
    use MuestraCursos;

    public function poner(Request $request, CalificarEntrega $calificar, $tareaId, $alumnoId)
    {
        // Solo el cuerpo JSON: así un número llega como número y no como texto
        $pedido = $request->isJson() ? $request->json()->all() : [];
        $entrega = $calificar->ejecutar(
            $this->usuario($request),
            $tareaId,
            $alumnoId,
            is_array($pedido) ? $pedido : [],
            new DateTimeImmutable()
        );

        return response()->json($this->entrega($entrega) + ['direccion' => $entrega->direccion]);
    }
}
