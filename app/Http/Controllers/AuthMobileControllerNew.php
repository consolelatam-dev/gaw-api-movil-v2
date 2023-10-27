<?php

namespace App\Http\Controllers;

use App\DocenteCursos;
use App\FichaInscripciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;
use App\User;
use Illuminate\Support\Collection;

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

            $degrees = null;
            

            if($user->isStudent()) {
                $degrees = $this->studentData($user, 1);
            } else if($user->isTeacher()) {
                $degrees = $this->teacherData($user);
                // $degrees = $user->docenteCursos;
            }

            $payload = new stdClass();
            $payload->user      = $user;
            $payload->degrees   = $degrees;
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

    public function teacherData($user) {
        $currentYear = date('Y');

        $query = DB::table('users as u')
            ->select(
                'g.id as gradoId',
                'g.nivel as gradoNivel',
                'g.nombre as gradoNombre',
                's.id as seccionId',
                's.letra as seccionLetra',
                'cu.id as cursoId',
                'cu.nombre as cursoNombre',
                'cu2.id as unidadCursoId',
                'cu2.name as unidadCursoNombre',
                'cu2.description as unidadCursoDescripcion',
                'cu2.value as unidadCursoValor',
                'cu2.open as unidadCursoEstado'
            )
            ->join('docente_cursos as dc', 'dc.user_id', '=', 'u.id')
            ->join('ciclo_grados as cg', 'cg.id', '=', 'dc.ciclo_grado_id')
            ->join('ciclos as c', 'c.id', '=', 'cg.ciclo_id')
            ->join('grados as g', 'g.id', '=', 'cg.grado_id')
            ->join('secciones as s', 's.id', '=', 'cg.seccion_id')
            ->join('cursos as cu', 'cu.id', '=', 'dc.curso_id')
            ->join('course_units as cu2', 'cu2.teacher_course_id', '=', 'dc.id')
            ->where('u.id', $user->id)
            ->where('c.ciclo', $currentYear)
            ->get();

        return $query;
    }

    public function studentData($user, $cicloId) {
        $currentYear = date('Y');

        $query = DB::table('users as u')
            ->select(
                'g.id as gradoId',
                'g.nivel as gradoNivel',
                'g.nombre as gradoNombre',
                's.id as seccionId',
                's.letra as seccionLetra',
                'cu.id as cursoId',
                'cu.nombre as cursoNombre',
                'cu2.id as unidadCursoId',
                'cu2.name as unidadCursoNombre',
                'cu2.description as unidadCursoDescripcion',
                'cu2.value as unidadCursoValor',
                'cu2.open as unidadCursoEstado'
            )
            ->join('ficha_inscripciones as fi', 'fi.estudiante_id', '=', 'u.id')
            ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
            ->join('ciclos as c', 'c.id', '=', 'cg.ciclo_id')
            ->join('grados as g', 'g.id', '=', 'cg.grado_id')
            ->join('secciones as s', 's.id', '=', 'cg.seccion_id')
            ->join('docente_cursos as dc', 'dc.ciclo_grado_id', '=', 'cg.id')
            ->join('cursos as cu', 'cu.id', '=', 'dc.curso_id')
            ->join('course_units as cu2', 'cu2.teacher_course_id', '=', 'dc.id')
            ->where('u.id', $user->id)
            ->where('c.ciclo', $currentYear)
            ->get();

            $cicloId = 2023;
            
            $cursos = new Collection();
            $fichas = FichaInscripciones::whereestudianteId($user->id)
                ->whereHas('cicloGrado', function($query) use ($cicloId){
                    $query->whereHas('ciclo', function($query2) use ($cicloId){
                        $query2->whereCiclo($cicloId);
                    });
                })
            ->whereEstado(1)
            ->with('cicloGrado')
            ->with('notas')
            ->take(1)->get();

            $grados = array();
            $ficha = $fichas[0];


            $cursos = array();
            $unidades = array();

            foreach($ficha->notas as $nota){
                foreach($nota->docentecurso->unidades as $unidad) {
                    $item = [
                        "id" => $unidad->id,
                        "id_curso" => $unidad->teacher_course_id,
                        "nombre" => $unidad->name,
                        "descripcion" => $unidad->description,
                        "valor" => $unidad->value,
                        "porcentaje" => $unidad->percentage,
                        "estado" => $unidad->open
                    ];
    
                    array_push($unidades, $item);
                }

                $item = [
                    "id" => $nota->docentecurso->curso_id,
                    "nombre" => $nota->docentecurso->curso->nombre,
                    "unidades" => $unidades
                ];
                array_push($cursos, $item);
            }

            $grado = [
                "id" => $ficha->ciclo_grado->grado_id,
                "level" => $ficha->ciclo_grado->grado->nivel,
                "name" => $ficha->ciclo_grado->grado->nombre,
                "cursos" => $cursos
            ];

            array_push($grados, $grado);
            
            //dd($ficha);
            return $grados;
    }
}
