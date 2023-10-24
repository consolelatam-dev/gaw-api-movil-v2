<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use stdClass;

class AuthMobileControllerNew extends Controller {
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function login(Request $request) {
        try {
            $credentials = [
                'email'    => $request['email'],
                'password' => $request['password'],
            ];

            $token = Auth::guard('mobile')->attempt($credentials);

            if(!$token) {
                throw new \Exception('Las credenciales no son válidas.');
            }

            $user = Auth::guard('mobile')->user();

            if(!$user->isTeacher() && !$user->isStudent()) {
                throw new \Exception('Rol inválido');
            }

            $user->remember_token = $token;
            $user->save();

            $payload = new stdClass();
            $payload->user      = $user;
            $payload->token     = $token;
            $payload->expiresIn = auth('mobile')->factory()->getTTL() * 60;
            $payload->state     = !$user->isStudent() ? null : "estado";

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'login';
            $this->records    = $payload;
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = $e->getMessage();
            $this->records    = new stdClass();
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function logout() {
        try {
            $user = Auth::user();
            $user->remember_token = null;
            $user->save();
            Auth::guard('mobile')->logout();

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'logout';
            $this->records    = new stdClass();
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = $e->getMessage();
            $this->records    = new stdClass();
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function logged(Request $request) {
        try {
            $token = $request->bearerToken();
            $user  = Auth::guard('mobile')->setToken($token)->user();

            if($user->remember_token != $token) {
                throw new \Exception('No autorizado');
            }

            $payload = new stdClass();
            $payload->user      = $user;
            $payload->token     = $token;
            $payload->expiresIn = auth('mobile')->factory()->getTTL() * 60;
            $payload->state     = !$user->isStudent() ? null : "estado";

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'logged';
            $this->records    = $payload;
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = $e->getMessage();
            $this->records    = new stdClass();
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function renew(Request $request) {
        $user = auth()->user();
        $user->token()->revoke();
        $token = $user->createToken('remember_token')->accessToken;

        dd($token);

        // return response()->json(['access_token' => $token]);
    }

    public function changePassword(Request $request) {
        try {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->oldPassword])) {
                $user = User::find(Auth::user()->id);

                $user->password = \Hash::make($request->newPassword);
                $storedUser = $user->save();

                if(!$storedUser) {
                    throw new \Exception('Ha ocurrido un error');
                }

                $user->remember_token = null;
                $user->save();

                $this->statusCode = 200;
                $this->result     = true;
                $this->message    = 'Se edito correctamente el password';
                $this->records    = [];
            } else {
                throw new \Exception("Password actual incorrecto.");
            }
        } catch (\Exception $e) {
            $this->statusCode = 200;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->records    = [];
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }
}
