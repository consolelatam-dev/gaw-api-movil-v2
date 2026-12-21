<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Entregas\ArchivoRecibido;
use App\Movil\Nucleo\Entregas\EntregarTarea;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use RuntimeException;

/** El alumno entrega una tarea. Las reglas están en el núcleo; aquí solo se lee lo que mandó el teléfono. */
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
