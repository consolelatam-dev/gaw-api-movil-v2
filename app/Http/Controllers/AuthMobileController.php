<?php

namespace App\Http\Controllers;

use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMobileController extends Controller
{
    use ResponseStandardization;

    public function __construct()
    {
        $this->middleware('auth:mobile', ['except' => ['login']]);
    }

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

        return $this->successResponse([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('mobile')->factory()->getTTL() * 60
        ]);
    }

    public function logged()
    {
        return $this->successResponse(Auth::guard('mobile')->user());
    }
}
