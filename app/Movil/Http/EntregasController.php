<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Entregas\CambiarEntrega;
use App\Movil\Nucleo\Entregas\EntregarTarea;
use Illuminate\Http\Request;

/** El alumno entrega una tarea o la cambia. Las reglas están en el núcleo; aquí solo se lee lo que mandó el teléfono. */
class EntregasController
{
    use MuestraCursos;
    use RecibeEntregas;

    public function entregar(Request $request, EntregarTarea $entregar, TopeDeSubida $tope, $tareaId)
    {
        return response()->json($this->entrega($this->guardarEntrega($request, $entregar, $tope, $tareaId)), 201);
    }

    public function cambiar(Request $request, CambiarEntrega $cambiar, TopeDeSubida $tope, $tareaId)
    {
        return response()->json($this->entrega($this->guardarCambio($request, $cambiar, $tope, $tareaId)));
    }
}
