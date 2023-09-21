<?php

namespace App\Http\Controllers\Chat;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Controllers\Controller;
use App\User;

class UserChatController extends Controller
{
    private $message;
    private $result;
    private $records;
    private $statusCode;

    public function loggedInUserChat($id)
    {
        try {
            if(is_numeric($id) && $id == (int)$id) {
                $user = User::find($id);
                $loggedInUser = $this->getUserChatInformation($user);
            } else {
                throw new \Exception("Parametros incorrectos");
            }

            if(!$loggedInUser){
                throw new \Exception("No existe el user");
            }
            $this->result = true;
            $this->message = 'user conectado';
            $this->records = $loggedInUser;
            $this->statusCode = 200;
        } catch (\Exception $th) {
            $this->result = false;
            $this->message = env('APP_DEBUG')
                ? $th->getMessage()
                : 'Por el momento no es posible acceder al sistema.';
            $this->statusCode = 400;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function getUserChatInformation($user)
    {
        if ($user->isStudent()) {
            $result = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'cg.ciclo_id',
                    'cg.grado_id',
                    'cg.seccion_id',
                    'c.id as curso_id'
                )
                ->join('ficha_inscripciones as fi', 'fi.estudiante_id', '=', 'u.id')
                ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
                ->join('docente_cursos as dc', 'dc.id', '=', 'n.docente_curso_id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
                ->join('ciclos as c2', 'c2.id', '=', 'cg.ciclo_id')
                ->whereRaw('c2.ciclo = YEAR(NOW())')
                ->where('u.id', $user->id)
                ->get();
                $uniqueId = $result->pluck('id')->unique();
                $uniqueFirstName = $result->pluck('first_name')->unique();
                $uniqueLastName = $result->pluck('last_name')->unique();
                $uniqueRole = $result->pluck('role')->unique();
                $uniqueCicloId = $result->pluck('ciclo_id')->unique();
                $uniqueGradoId = $result->pluck('grado_id')->unique()->flatten();
                $uniqueSeccionId = $result->pluck('seccion_id')->unique();
                $uniqueCursoId = $result->pluck('curso_id')->unique();
                
                $uniqueId = $uniqueId->count() > 1 ? $uniqueId : $uniqueId[0];
                $uniqueFirstName = $uniqueFirstName->count() > 1 ? $uniqueFirstName : $uniqueFirstName[0];
                $uniqueLastName = $uniqueLastName->count() > 1 ? $uniqueLastName : $uniqueLastName[0];
                $uniqueRole = $uniqueRole->count() > 1 ? $uniqueRole : $uniqueRole[0];
                $uniqueCicloId = $uniqueCicloId->count() > 1 ? $uniqueCicloId : [$uniqueCicloId[0]];
                $uniqueGradoId = $uniqueGradoId->count() > 1 ? $uniqueGradoId : [$uniqueGradoId[0]];
                $uniqueSeccionId = $uniqueSeccionId->count() > 1 ? $uniqueSeccionId : [$uniqueSeccionId[0]];
                $uniqueCursoId = $uniqueCursoId->count() > 1 ? $uniqueCursoId : [$uniqueCursoId[0]];
    
                $uniqueRegister = $result->unique('id')[0];
                $uniqueRegister->id = $uniqueId;
                $uniqueRegister->first_name = $uniqueFirstName;
                $uniqueRegister->last_name = $uniqueLastName;
                $uniqueRegister->role = $uniqueRole;
                $uniqueRegister->ciclo_id = $uniqueCicloId;
                $uniqueRegister->grado_id = $uniqueGradoId;
                $uniqueRegister->seccion_id = $uniqueSeccionId;
                $uniqueRegister->curso_id = $uniqueCursoId;

                return $uniqueRegister;
        }

        if ($user->isTeacher()) {
            $result = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'cg.ciclo_id',
                    'cg.grado_id',
                    'cg.seccion_id',
                    'c.id as curso_id'
                )
                ->join('docente_cursos as dc', 'dc.user_id', '=', 'u.id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'dc.ciclo_grado_id')
                ->join('ciclos as c2', 'c2.id', '=', 'cg.ciclo_id')
                ->whereRaw('c2.ciclo = YEAR(NOW())')
                ->where('u.id', $user->id)
                ->get();

            $uniqueId = $result->pluck('id')->unique();
            $uniqueFirstName = $result->pluck('first_name')->unique();
            $uniqueLastName = $result->pluck('last_name')->unique();
            $uniqueRole = $result->pluck('role')->unique();
            $uniqueCicloId = $result->pluck('ciclo_id')->unique();
            $uniqueGradoId = $result->pluck('grado_id')->unique()->flatten();
            $uniqueSeccionId = $result->pluck('seccion_id')->unique();
            $uniqueCursoId = $result->pluck('curso_id')->unique();
            
            $uniqueId = $uniqueId->count() > 1 ? $uniqueId : $uniqueId[0];
            $uniqueFirstName = $uniqueFirstName->count() > 1 ? $uniqueFirstName : $uniqueFirstName[0];
            $uniqueLastName = $uniqueLastName->count() > 1 ? $uniqueLastName : $uniqueLastName[0];
            $uniqueRole = $uniqueRole->count() > 1 ? $uniqueRole : $uniqueRole[0];
            $uniqueCicloId = $uniqueCicloId->count() > 1 ? $uniqueCicloId : [$uniqueCicloId[0]];
            $uniqueGradoId = $uniqueGradoId->count() > 1 ? $uniqueGradoId : [$uniqueGradoId[0]];
            $uniqueSeccionId = $uniqueSeccionId->count() > 1 ? $uniqueSeccionId : [$uniqueSeccionId[0]];
            $uniqueCursoId = $uniqueCursoId->count() > 1 ? $uniqueCursoId : [$uniqueCursoId[0]];

            $uniqueRegister = $result->unique('id')[0];
            $uniqueRegister->id = $uniqueId;
            $uniqueRegister->first_name = $uniqueFirstName;
            $uniqueRegister->last_name = $uniqueLastName;
            $uniqueRegister->role = $uniqueRole;
            $uniqueRegister->ciclo_id = $uniqueCicloId;
            $uniqueRegister->grado_id = $uniqueGradoId;
            $uniqueRegister->seccion_id = $uniqueSeccionId;
            $uniqueRegister->curso_id = $uniqueCursoId;

            return $uniqueRegister;
        }
    }

    public function chatUserContactList(Request $request) {
        try {
            // Obtiene los estudiantes que comparten ciclo, grado, seccion y c
            $fistQuery = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'g.nombre as grade',
                    's.letra as section'
                )
                ->join('ficha_inscripciones as fi', 'fi.estudiante_id', '=', 'u.id')
                ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
                ->join('docente_cursos as dc', 'dc.id', '=', 'n.docente_curso_id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
                ->join('grados as g', 'g.id', '=', 'cg.grado_id')
                ->join('secciones as s', 's.id', '=', 'cg.seccion_id')
                ->where('cg.ciclo_id', $request->cicloId)
                ->whereIn('cg.grado_id', $request->gradoId)
                ->whereIn('cg.seccion_id', $request->seccionId)
                ->whereIn('c.id', $request->cursoId)
                ->where('u.id', '!=', $request->id);

            // Obtiene los catedraticos que comparten ciclo, grado, seccion y cursos y concatena a los estudiantes
            $userContactsList = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'g.nombre as grade',
                    's.letra as section'
                )
                ->join('docente_cursos as dc', 'dc.user_id', '=', 'u.id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'dc.ciclo_grado_id')
                ->join('grados as g', 'g.id', '=', 'cg.grado_id')
                ->join('secciones as s', 's.id', '=', 'cg.seccion_id')
                ->where('cg.ciclo_id', $request->cicloId)
                ->whereIn('cg.grado_id', $request->gradoId)
                ->whereIn('cg.seccion_id', $request->seccionId)
                ->whereIn('c.id', $request->cursoId)
                ->where('u.id', '!=', $request->id)
                ->union($fistQuery)
                ->get();

            if (!$userContactsList) {
                throw new Exception('Error al obtener el listado de contactos');
            }

            $this->result = true;
            $this->message = 'listado de contactos';
            $this->records = $userContactsList;
            $this->statusCode = 200;
            
        } catch (\Throwable $th) {
            $this->result = false;
            $this->message = env('APP_DEBUG')
                ? $th->getMessage()
                : 'Por el momento no es posible acceder al sistema.';
            $this->statusCode = 400;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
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
                $this->message    = 'Se edito correctamente el password';
                $this->result     = true;
                $this->records    = [];
            } else {
                throw new \Exception("Password actual incorrecto.");
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 200;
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
