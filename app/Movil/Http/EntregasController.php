<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Entregas\ArchivoRecibido;
use App\Movil\Nucleo\Entregas\CambiarEntrega;
use App\Movil\Nucleo\Entregas\EntregarTarea;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/** El alumno entrega una tarea o la cambia. Las reglas están en el núcleo; aquí solo se lee lo que mandó el teléfono. */
class EntregasController
{
    use MuestraCursos;

    public function entregar(Request $request, EntregarTarea $entregar, TopeDeSubida $tope, $tareaId)
    {
        $entrega = $entregar->ejecutar(
            $this->usuario($request),
            $tareaId,
            $this->archivo($request, $tope),
            $tope->bytes(),
            new DateTimeImmutable()
        );

        return response()->json($this->entrega($entrega) + ['direccion' => $entrega->direccion], 201);
    }

    public function cambiar(Request $request, CambiarEntrega $cambiar, TopeDeSubida $tope, $tareaId)
    {
        $cambio = $cambiar->ejecutar(
            $this->usuario($request),
            $tareaId,
            $this->archivo($request, $tope),
            $tope->bytes(),
            new DateTimeImmutable()
        );
        if ($cambio->fallaAlBorrarElAnterior) {
            // El alumno ya tiene su entrega nueva: queda un archivo huérfano en el almacén, no un error suyo (regla 65)
            Log::warning("No se pudo borrar una entrega reemplazada de la tarea {$tareaId}", [
                'excepcion' => get_class($cambio->fallaAlBorrarElAnterior),
                'mensaje' => $cambio->fallaAlBorrarElAnterior->getMessage(),
            ]);
        }
        $entrega = $cambio->entrega;

        return response()->json($this->entrega($entrega) + ['direccion' => $entrega->direccion]);
    }

    /** @return ArchivoRecibido|null */
    private function archivo(Request $request, TopeDeSubida $tope)
    {
        $archivo = $request->file('archivo');
        if ($archivo === null) {
            $descartado = $tope->pedidoDescartado((int) $request->server('CONTENT_LENGTH'));

            return $descartado ? ArchivoRecibido::descartadoPorGrande() : null;
        }
        if (!$archivo instanceof UploadedFile) {
            return null;
        }
        if (in_array($archivo->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return ArchivoRecibido::descartadoPorGrande();
        }
        if (!$archivo->isValid()) {
            // Llegó a medias o PHP no pudo guardarlo: es una falla, no algo que el alumno pueda corregir
            throw new RuntimeException('PHP no recibió el archivo completo: ' . $archivo->getErrorMessage());
        }

        return new ArchivoRecibido(
            $archivo->getClientOriginalName(),
            $archivo->guessExtension(),
            $archivo->getMimeType(),
            $archivo->getSize(),
            $archivo->getRealPath()
        );
    }
}
