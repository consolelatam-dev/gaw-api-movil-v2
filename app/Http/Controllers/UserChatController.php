<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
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
            $user = User::find($id);
            $loggedInUser = $this->getUserChatInformation($user);

            if(!$loggedInUser){
                throw new Exception("No existe el usuario");
            }
            $this->result = true;
            $this->message = 'usuario conectado';
            $this->records = $loggedInUser;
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

    public function getUserChatInformation($user)
    {
        if ($user->isStudent()) {
            $result = DB::table('users')
                ->select(
                    'users.id',
                    'users.first_name',
                    'users.last_name',
                    'users.role',
                    'ciclo_grados.ciclo_id',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'cursos.id as curso_id'
                )
                ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
                ->join('notas', 'notas.ficha_inscripcion_id', '=', 'ficha_inscripciones.id')
                ->join('docente_cursos', 'docente_cursos.id', '=', 'notas.docente_curso_id')
                ->join('cursos', 'cursos.id', '=', 'docente_cursos.curso_id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'ficha_inscripciones.ciclo_grado_id')
                ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.ciclo_id')
                ->whereRaw('ciclos.ciclo = YEAR(NOW())')
                ->where('users.id', $user->id)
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
            $result = DB::table('users')
                ->select(
                    'users.id',
                    'users.first_name',
                    'users.last_name',
                    'users.role',
                    'ciclo_grados.ciclo_id',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'cursos.id as curso_id'
                )
                ->join('docente_cursos', 'docente_cursos.user_id', '=', 'users.id')
                ->join('cursos', 'cursos.id', '=', 'docente_cursos.curso_id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'docente_cursos.ciclo_grado_id')
                ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.ciclo_id')
                ->whereRaw('ciclos.ciclo = YEAR(NOW())')
                ->where('users.id', $user->id)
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
            $studentContacts = DB::table('users')
                ->select(
                    'users.id',
                    'users.first_name',
                    'users.last_name',
                    'users.role',
                    'ciclos.ciclo',
                    'ciclo_grados.ciclo_id',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'cursos.nombre as curso'
                )
                ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
                ->join('notas', 'notas.ficha_inscripcion_id', '=', 'ficha_inscripciones.id')
                ->join('docente_cursos', 'docente_cursos.id', '=', 'notas.docente_curso_id')
                ->join('cursos', 'cursos.id', '=', 'docente_cursos.curso_id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'ficha_inscripciones.ciclo_grado_id')
                ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.ciclo_id')
                ->whereIn('ciclo_grados.ciclo_id', $request->cicloId)
                ->whereIn('ciclo_grados.grado_id', $request->gradoId)
                ->whereIn('ciclo_grados.seccion_id', $request->seccionId)
                ->whereIn('cursos.id', $request->cursoId)
                ->where('users.id', '!=', $request->id);

            $userContactsList = DB::table('users')
                ->select(
                    'users.id',
                    'users.first_name',
                    'users.last_name',
                    'users.role',
                    'ciclos.ciclo',
                    'ciclo_grados.ciclo_id',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'cursos.nombre as curso'
                )
                ->join('docente_cursos', 'docente_cursos.user_id', '=', 'users.id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'docente_cursos.ciclo_grado_id')
                ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.ciclo_id')
                ->join('cursos', 'cursos.id', '=', 'docente_cursos.curso_id')
                ->whereIn('ciclo_grados.ciclo_id', $request->cicloId)
                ->whereIn('ciclo_grados.grado_id', $request->gradoId)
                ->whereIn('ciclo_grados.seccion_id', $request->seccionId)
                ->whereIn('cursos.id', $request->cursoId)
                ->where('users.id', '!=', $request->id)
                ->union($studentContacts)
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
}
