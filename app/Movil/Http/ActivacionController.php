<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Activacion\ActivarCuenta;
use App\Movil\Nucleo\Rechazo;
use Illuminate\Http\Request;

class ActivacionController
{
    /** Es POST para que el código viaje en el cuerpo: en la dirección quedaría en los registros del servidor. */
    public function consultar(Request $request, ActivarCuenta $activarCuenta)
    {
        list($codigo) = $this->textos($request, ['codigo']);

        return response()->json(['nombre' => $activarCuenta->consultar($codigo, $request->ip())]);
    }

    public function activar(Request $request, ActivarCuenta $activarCuenta)
    {
        list($codigo, $correo, $clave) = $this->textos($request, ['codigo', 'correo', 'password']);
        $activarCuenta->activar($codigo, $correo, $clave, $request->ip());

        return response('', 204);
    }

    private function textos(Request $request, array $campos)
    {
        return array_map(function ($campo) use ($request) {
            $valor = $request->input($campo);
            if (!is_string($valor) || $valor === '') {
                throw new Rechazo(Rechazo::DATOS_INVALIDOS);
            }

            return $valor;
        }, $campos);
    }
}
