<?php

namespace App\Http\Controllers;

use App\User;
use App\CicloGrados;
use App\Ciclos;
use App\DocenteCursos;
use App\FichaInscripciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use stdClass;

class AuthMobileController extends Controller {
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

            $usuario = Auth::guard('mobile')->user();

            if(!$usuario->isTeacher() && !$usuario->isStudent()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Rol inválido';
                $this->records    = new stdClass();
                return;
            }

            $usuario->remember_token = $token;
            $usuario->save();

            $grados = null;
            $ciclo = Ciclos::currentCycle()->id;

            if($usuario->isStudent()) {
                $grados = $this->studentData($usuario, $ciclo);
            } else if($usuario->isTeacher()) {
                $grados = $this->teacherData($usuario, $ciclo);
            }

            $payload = new stdClass();
            $payload->usuario  = $usuario;
            $payload->grados   = $grados;
            $payload->token     = $token;
            $payload->expiresIn = auth('mobile')->factory()->getTTL() * 60;
            $payload->state     = !$usuario->isStudent() ? null : "estado";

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

            $grados = null;
            $ciclo = date('Y');

            if($user->isStudent()) {
                $grados = $this->studentData($user, $ciclo);
            } else if($user->isTeacher()) {
                $grados = $this->teacherData($user, $ciclo);
            }

            $payload = new stdClass();
            $payload->usuario   = $user;
            $payload->grados    = $grados;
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
            $newToken = auth('mobile')->refresh();
            $user = Auth::user();
            $user->remember_token = $newToken;
            $user->save();

            $bodyResponse            = new stdClass();
            $bodyResponse->token     = $newToken;
            $bodyResponse->tokenType = 'bearer';
            $bodyResponse->expiresIn = auth('mobile')->factory()->getTTL() * 60;

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Token';
            $this->records    = $bodyResponse;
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

    public function teacherData($user, $ciclo) {
        $grados = new Collection();
        $docente = $user->id;

        CicloGrados::select(\DB::raw('ciclo_grados.*'))
            ->where('ciclo_id', $ciclo)
            ->join('docente_cursos', function ($join) use ($docente) {
                $join->on('docente_cursos.ciclo_grado_id', '=', 'ciclo_grados.id')
                    ->where('docente_cursos.user_id', $docente);
            })
            ->groupBy('ciclo_grados.id')
            ->each(function (CicloGrados $grado) use ($grados, $docente) {
                $grados->push([
                    'id' => $grado->grado->id,
                    'nivel' => $grado->grado->nivel,
                    'name' => $grado->gradocompleto,
                    'cursos' => DocenteCursos::docenteCursosGrado($docente, $grado->id)
                ]);

            });

        return $grados;

        $docenteCursos = new Collection();

        DocenteCursos::whereUserId($user->id)
            ->whereHas('ciclogrado.ciclo', function($query) use ($ciclo) {
                $query->whereCiclo($ciclo);
            })
            ->groupBy('ciclo_grado_id')
            ->with(['ciclogrado', 'curso', 'unidades'])
            ->get();

        $grados = [];

        foreach ($docenteCursos as $docenteCurso) {
            $curso = [
                'id' => $docenteCurso->curso->id,
                'nombre' => $docenteCurso->curso->nombre,
                'unidades' => $docenteCurso->unidades,
            ];

            $grado = [
                'id' => $docenteCurso->ciclogrado->grado->id,
                'nivel' => $docenteCurso->ciclogrado->grado->nivel,
                'nombre' => $docenteCurso->ciclogrado->grado->nombre,
                'cursos' => $curso,
            ];

            array_push($grados, $grado);
        }

        return $grados;
    }

    public function studentData($user, $ciclo) {
        $fichas = FichaInscripciones::whereEstudianteId($user->id)
            ->whereHas('cicloGrado.ciclo', function($query) use ($ciclo) {
                $query->whereCiclo($ciclo);
            })
            ->with(['cicloGrado', 'notas'])
            ->take(1)
            ->get();

        $docenteCurso = $fichas[0];
        $grados = [];
        $cursos = [];

        foreach ($docenteCurso->notas as $nota) {
            $curso = [
                'id' => $nota->docentecurso->curso->id,
                'nombre' => $nota->docentecurso->curso->nombre,
                'unidades' => $nota->docentecurso->unidades,
            ];
            array_push($cursos, $curso);
        }

        $grado = [
            'id' => $docenteCurso->ciclogrado->grado_id,
            'nivel' => $docenteCurso->ciclogrado->grado->nivel,
            'nombre' => $docenteCurso->ciclogrado->grado->nombre,
            'cursos' => $cursos,
        ];

        array_push($grados, $grado);
        return $grados;
    }
}
