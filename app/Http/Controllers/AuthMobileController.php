<?php

namespace App\Http\Controllers;

use App\User;
use App\CicloGrados;
use App\Ciclos;
use App\DocenteCursos;
use App\FichaInscripciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Collection;
use stdClass;

class AuthMobileController extends Controller {
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function login(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'password' => 'required',
            ]);

            if($validator->fails()) {
                $this->responseDefaultError('Parámetros incorrectos.', []);
                return;
            }
            
            $token = Auth::guard('mobile')->attempt([
                'email' => $request['email'],
                'password' => $request['password']
            ]);

            if(!$token) {
                $this->responseDefaultError('Las credenciales no son válidas', new stdClass());
                return;
            }

            $usuario = Auth::guard('mobile')->user();

            if(!$usuario->isTeacher() && !$usuario->isStudent()) {
                $this->responseDefaultError('Rol inválido', new stdClass());
                return;
            }

            $usuario->remember_token = $token;
            $usuario->save();

            $grados = null;

            if($usuario->isStudent()) {
                $ciclo = date('Y');
                $grados = $this->studentData($usuario, $ciclo);
            } else if($usuario->isTeacher()) {
                $cicloId = Ciclos::currentCycle()->id;
                $grados = $this->teacherData($usuario, $cicloId);
            }

            $payload = new stdClass();
            $user = new stdClass();

            $user->id = $usuario->id;
            $user->first_name = $usuario->first_name;
            $user->last_name = $usuario->last_name;
            $user->email = $usuario->email;
            $user->fecha_nacimiento = $usuario->fecha_nacimiento;
            $user->telefonos = $usuario->telefonos;
            $user->direccion = $usuario->direccion;
            $user->cui = $usuario->cui;
            $user->carnet = $usuario->carnet;
            $user->foto = $usuario->foto;
            $user->role = $usuario->role;
            $user->disciplina_tempt = $usuario->disciplina_tempt;
            $user->online = $usuario->online;
            $user->created_at = (string) $usuario->created_at;
            $user->updated_at = (string) $usuario->updated_at;
            $user->deleted_at = $usuario->deleted_at ? (string) $usuario->deleted_at : null;
            $user->edad = $usuario->edad;
            $user->sexo = $usuario->sexo;
            $user->path_profile = $usuario->path_profile;
            $user->full_address = $usuario->full_address;
            $user->municipio = $usuario->municipio;

            $payload->usuario  = $user;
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

            if($user->isStudent()) {
                $ciclo = date('Y');
                $grados = $this->studentData($user, $ciclo);
            } else if($user->isTeacher()) {
                $cicloId = Ciclos::currentCycle()->id;
                $grados = $this->teacherData($user, $cicloId);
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
        try {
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
                    $docenteCursos = DocenteCursos::docenteCursosGrado($docente, $grado->id);
    
                    $cursos = $docenteCursos->map(function($docenteCurso) {
                        $curso = new stdClass();
                        $curso = $docenteCurso->curso;
                        $curso->unidades = $docenteCurso->courseUnits;
                        return $curso;
                    });
    
                    $grados->push([
                        'id' => $grado->grado->id,
                        'nivel' => $grado->grado->nivel,
                        'name' => $grado->gradocompleto,
                        'cursos' => $cursos,
                    ]);
                });
        } catch (\Exception $e) {
            $grados = new Collection();
        } finally {
            return $grados;
        }
    }

    public function studentData($user, $ciclo) {
        try {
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
                    'descripcion' => $nota->docentecurso->curso->descripcion,
                    'activo' => $nota->docentecurso->curso->activo,
                    'created_at' => (string) $nota->docentecurso->curso->created_at,
                    'updated_at' => (string) $nota->docentecurso->curso->updated_at,
                    'deleted_at' => $nota->docentecurso->curso->deleted_at ? (string) $nota->docentecurso->curso->deleted_at : null,
                    'afecta_promedio' => $nota->docentecurso->curso->afecta_promedio,
                    'id_hash' => $nota->docentecurso->curso->id_hash,
                    'unidades' => $nota->docentecurso->courseUnits,
                ];
                array_push($cursos, $curso);
            }

            $grado = [
                'id' => $docenteCurso->ciclogrado->grado_id,
                'nivel' => $docenteCurso->ciclogrado->grado->nivel,
                'name' => $docenteCurso->ciclogrado->gradocompleto,
                'cursos' => $cursos,
            ];

            array_push($grados, $grado);
        } catch (\Exception $e) {
            $grados = [];
        } finally {
            return $grados;
        }
    }

    private function responseDefaultError($message, $records) {
        $this->statusCode = 400;
        $this->result     = false;
        $this->message    = $message;
        $this->records    = $records;
    }
}
