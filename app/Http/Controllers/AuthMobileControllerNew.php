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
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Las credenciales no son válidas';
                $this->records    = new stdClass();
                return;
            }

            $user = Auth::guard('mobile')->user();

            if(!$user->isTeacher() && !$user->isStudent()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Rol inválido';
                $this->records    = new stdClass();
                return;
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
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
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
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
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
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'No autorizado';
                $this->records    = new stdClass();
                return;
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
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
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

    public function renew() {
        try {
            
        } catch (\Exception $e) {

        } finally {

        }
    }

    public function changePassword(Request $request) {
        try {
            $authenticated = Auth::attempt([
                'email' => $request->email,
                'password' => $request->oldPassword
            ]);

            if(!$authenticated) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parámetros incorrectos';
                $this->records    = [];
                return;
            }

            $user = User::find(Auth::user()->id);
            $user->password = \Hash::make($request->newPassword);
            $storedUser = $user->save();

            if(!$storedUser) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error, comuníquese con soporte técnico';
                $this->records    = [];
                return;
            }

            $user->remember_token = null;
            $user->save();

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Contraseña actualizada';
            $this->records    = [];
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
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
