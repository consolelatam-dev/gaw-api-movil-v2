<?php

namespace App\Traits;

use App\DocenteCursos;
use Illuminate\Http\Exception\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Guardar, finalizar y cerrar notas en la web. Dos cambios a la vez en la misma clase van uno detrás del otro,
 * también si uno llega desde la app: los dos bloquean la misma fila de docente_cursos.
 */
trait CambiaNotasDeClase
{
    /**
     * @param callable $cambiar recibe la clase ya bloqueada, revisa, guarda y devuelve el mensaje. Tiene que leer las notas
     *                          ahí adentro: lo leído antes del bloqueo puede ser viejo.
     */
    private function cambiarNotas(DocenteCursos $clase, callable $cambiar)
    {
        try {
            $mensaje = DB::transaction(function () use ($clase, $cambiar) {
                return $cambiar(DocenteCursos::where('id', $clase->id)->lockForUpdate()->firstOrFail());
            });
        } catch (HttpResponseException $rechazo) {
            // Una regla no dejó seguir (ver rechazar): ya trae su respuesta
            throw $rechazo;
        } catch (\Exception $e) {
            Log::error('No se pudieron cambiar las notas', [
                'clase' => $clase->id, 'excepcion' => get_class($e), 'mensaje' => $e->getMessage(),
            ]);

            return response()->json([
                'result' => false, 'message' => env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!', 'records' => [],
            ], 500);
        }

        return response()->json(['result' => true, 'message' => $mensaje, 'records' => []]);
    }
}
