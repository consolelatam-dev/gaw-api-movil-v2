<?php

namespace App\Http\Controllers\Api\Mobile;

use App\DocenteCursos;
use App\FichaInscripciones;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\UserParents;
use Illuminate\Support\Facades\Auth;
use Throwable;

class LoginController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['__invoke']]);
    }

    public function __invoke(Request $request)
    {
        try {
            $token = Auth::attempt($request->only('email', 'password'));
            $user = Auth::user();
            $records = ($token) ? [
                'token' => $token,
                'strategicValidation' => $this->strategicValidation($user->id, $user->role),
                'user' => $user
            ] : null;
            $message = ($token) ? 'Login exitoso' : 'Credenciales Inválidas';
            $result = true;
        } catch (Throwable $th) {
            $message = 'Ha ocurrido un error por favor, inténtelo de nuevo o comuníquese con el proveedor';
            $result = false;
            $records = null;
        } finally {
            return response()->json($this->customResponse($result, $message, $records));
        }
    }

    private function customResponse($result, $message, $records = null)
    {
        return [
            'result' => $result,
            'message' => $message,
            'records' => $records
        ];
    }

    /**
     * Valida estratégicamente si un maestro puede tener acceso
     */
    private function strategicValidation($userId, $role)
    {
        switch ($role) {
            case 1:
                return true;
                break;
            case 3:
                # code teacher...
                return DocenteCursos::where('user_id', $userId);
                break;
            case 5:
                # code student...
                return FichaInscripciones::where('estudiante_id', $userId);
                break;
            case 6:
                # code parent...
                return UserParents::where('parent_id', $userId);
                break;
            default:
                return false;
                break;
        }
    }
}
