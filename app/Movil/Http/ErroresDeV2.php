<?php

namespace App\Movil\Http;

use Exception;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Convierte una excepción en el error JSON que promete el contrato de /mobile/v2.
 */
class ErroresDeV2
{
    public function respuesta(Exception $excepcion)
    {
        if ($excepcion instanceof NotFoundHttpException) {
            return $this->error(404, 'ruta_no_encontrada', 'No encontramos lo que buscas.');
        }

        if ($excepcion instanceof MethodNotAllowedHttpException) {
            return $this->error(405, 'metodo_no_permitido', 'Algo salió mal. Revisa si hay una actualización de la app.')
                // El estándar HTTP pide decir qué métodos sí se aceptan
                ->withHeaders($excepcion->getHeaders());
        }

        if ($excepcion instanceof HttpException && $excepcion->getStatusCode() === 503) {
            return $this->error(503, 'en_mantenimiento', 'Estamos en mantenimiento. Intenta de nuevo en unos minutos.');
        }

        return $this->errorInterno($excepcion);
    }

    /**
     * La app muestra la referencia y con ella se encuentra la falla en el registro.
     * El detalle nunca viaja en la respuesta.
     */
    private function errorInterno(Exception $excepcion)
    {
        $referencia = bin2hex(random_bytes(4));

        Log::error("Error en /mobile/v2, referencia {$referencia}", [
            'excepcion' => get_class($excepcion),
            'lugar' => $excepcion->getFile() . ':' . $excepcion->getLine(),
        ]);

        return $this->error(
            500,
            'error_interno',
            'Tuvimos un problema. Intenta de nuevo en unos minutos.',
            ['referencia' => $referencia]
        );
    }

    private function error($estado, $codigo, $mensaje, array $extra = [])
    {
        return response()->json(['error' => ['codigo' => $codigo, 'mensaje' => $mensaje] + $extra], $estado);
    }
}
