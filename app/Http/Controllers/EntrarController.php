<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CerrarSesionSiCambioLaClave;
use App\Http\Requests\LoginRequest;
use App\Movil\Nucleo\LimiteDeIntentos;
use App\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/** Entrar y salir de la web. Los fallos se cuentan junto con los de la app: ver MovilServiceProvider. */
class EntrarController extends Controller
{
    private $limite;

    public function __construct(LimiteDeIntentos $limite)
    {
        $this->limite = $limite;
    }

    public function entrar(LoginRequest $request)
    {
        try {
            return $this->intentar($request);
        } catch (Exception $e) {
            Log::error('No se pudo entrar en la web', ['excepcion' => get_class($e), 'mensaje' => $e->getMessage()]);

            return $this->no('Por el momento no es posible acceder al sistema.');
        }
    }

    public function salir()
    {
        $this->cerrar();

        return redirect('/');
    }

    private function intentar(LoginRequest $request)
    {
        $correo = $request->input('email');
        if ($this->limite->segundosDeEspera($correo) > 0) {
            return $this->no('Demasiados intentos. Espera un minuto y prueba de nuevo.');
        }
        if (!Auth::attempt(['email' => $correo, 'password' => $request->input('password')])) {
            $this->limite->anotarFallo($correo);

            return $this->no('Correo o contraseña incorrectos');
        }
        $this->limite->olvidar($correo);

        $usuario = Auth::user();
        if (!$usuario->isAdminUser()) {
            $this->cerrar();

            return $this->no('Usted no tiene permisos para acceder a la plaforma de administración.');
        }
        CerrarSesionSiCambioLaClave::recordar(session(), $usuario->password);
        $this->recordarCaja($usuario);
        // La llave del chat: la pantalla la guarda al entrar
        $usuario->jwt_web = Auth::guard('mobile')->login($usuario);

        return $this->respuesta(true, 'Autenticado exitosamente', $usuario);
    }

    /** Caja lee de la sesión qué caja tiene asignada esta persona. */
    private function recordarCaja(User $usuario)
    {
        $cajero = User::where('role', '<', 3)->with('caja')->find($usuario->id);
        if ($cajero && $cajero->caja) {
            session()->put('cajero', $cajero);
        }
    }

    private function cerrar()
    {
        Auth::logout();
        session()->flush();
    }

    private function no($mensaje)
    {
        return $this->respuesta(false, $mensaje, []);
    }

    private function respuesta($entro, $mensaje, $datos)
    {
        return response()->json(['result' => $entro, 'message' => $mensaje, 'records' => $datos]);
    }
}
