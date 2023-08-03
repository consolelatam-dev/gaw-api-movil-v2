<?php

namespace App\Http\Controllers;

use App\CicloGrados;
use App\Ciclos;
use App\Traits\ResponseStandardization;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMobileController extends Controller
{
    use ResponseStandardization;

    public function login(Request $request)
    {
        $credentials = [
            'email' => $request['email'],
            'password' => $request['password']
        ];

        // Continue with here
        if (!$token = Auth::guard('mobile')->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $authenticated = Auth::guard('mobile')->user();

        $authenticated->remember_token = $token;
        $authenticated->save();


        return $this->successResponse([
            'logged' => User::with('docenteCursos.courseUnits', 'inscriptions.cicloGrado')->find($authenticated->id),
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('mobile')->factory()->getTTL() * 60
        ]);
    }

    public function logged()
    {
        $token = request('token');
        $auth = Auth::guard('mobile')->setToken($token)->user();
        if($auth->remember_token != $token){
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return $this->successResponse(User::with('docenteCursos.courseUnits', 'inscriptions.cicloGrado')->find($auth->id));
    }

    public function logout()
    {
        $user = Auth::user();
        $user->remember_token = null;
        $user->save();
        Auth::guard('mobile')->logout();
        return $this->successResponse();
    }

    public function version()
    {
        return $this->successResponse([
            'min' => "0.1.0"
        ]);
    }
}
