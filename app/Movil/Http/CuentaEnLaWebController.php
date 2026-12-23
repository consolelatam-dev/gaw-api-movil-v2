<?php

namespace App\Movil\Http;

use App\Fotos\FotoRechazada;
use App\Fotos\Fotos;
use App\Movil\Nucleo\Perfil\EditarDatos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\CambiarClave;
use App\Movil\Nucleo\Sesiones\Cuentas;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Mi cuenta en la web (W-18): mis datos y mi contraseña. Siempre la de quien tiene la sesión. */
class CuentaEnLaWebController
{
    use PedidoDeLaWeb;

    const DATOS = ['nombres', 'apellidos', 'correo', 'telefonos', 'direccion'];

    public function editar(Request $request, EditarDatos $editarDatos, Fotos $fotos)
    {
        try {
            $elegidas = $fotos->recibir($request, 'foto');
        } catch (FotoRechazada $e) {
            return response()->json(['error' => ['codigo' => 'foto_rechazada', 'mensaje' => $e->getMessage()]], 422);
        }

        $anterior = $request->user()->foto;
        $nueva = $elegidas ? $fotos->guardar(Fotos::PERFIL, $elegidas[0]) : null;
        try {
            $editarDatos->ejecutar(
                $this->usuario($request),
                $request->only(self::DATOS),
                $request->input('clave_actual'),
                $nueva
            );
        } catch (Exception $e) {
            // Nada quedó guardado: que tampoco quede la foto suelta
            $fotos->borrar(Fotos::PERFIL, $nueva);
            throw $e;
        }
        if ($nueva) {
            $fotos->borrar(Fotos::PERFIL, $anterior);
        }

        return response()->json(['mensaje' => 'Tus datos se guardaron.']);
    }

    public function cambiarClave(Request $request, CambiarClave $cambiarClave)
    {
        $actual = $request->input('clave_actual');
        $nueva = $request->input('clave_nueva');
        if (!is_string($actual) || !is_string($nueva) || $actual === '') {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }
        $cambiarClave->ejecutar($this->usuario($request), Cuentas::NINGUNA_SESION, $actual, $nueva);

        Auth::logout();
        $request->session()->flush();

        return response()->json(['mensaje' => 'Listo. Entra con tu contraseña nueva.']);
    }
}
