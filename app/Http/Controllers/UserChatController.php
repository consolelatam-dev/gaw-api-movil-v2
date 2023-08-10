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
                ? $e->getMessage()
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
            return DB::table('users')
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
        }

        if ($user->isTeacher()) {
            return DB::table('users')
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
        }
    }

    public function chatUserContactList(Request $request) {
        try {
            $studentContacts = DB::table('users')
                ->select(
                    'users.id',
                    'users.first_name',
                    'users.last_name',
                    'ciclos.ciclo',
                    'ciclo_grados.ciclo_id',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'cursos.nombre'
                )
                ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
                ->join('notas', 'notas.ficha_inscripcion_id', '=', 'ficha_inscripciones.id')
                ->join('docente_cursos', 'docente_cursos.id', '=', 'notas.docente_curso_id')
                ->join('cursos', 'cursos.id', '=', 'docente_cursos.curso_id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'ficha_inscripciones.ciclo_grado_id')
                ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.ciclo_id')
                ->where([
                    ['ciclo_grados.ciclo_id', '=', $request->cicloId],
                    ['ciclo_grados.grado_id', '=', $request->gradoId],
                    ['ciclo_grados.seccion_id', '=', $request->seccionId],
                    ['cursos.id', '=', $request->cursoId]
                ]);

            $userContactsList = DB::table('users')
                ->select(
                    'users.id',
                    'users.first_name',
                    'users.last_name',
                    'ciclos.ciclo',
                    'ciclo_grados.ciclo_id',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'cursos.nombre'
                )
                ->join('docente_cursos', 'docente_cursos.user_id', '=', 'users.id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'docente_cursos.ciclo_grado_id')
                ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.ciclo_id')
                ->join('cursos', 'cursos.id', '=', 'docente_cursos.curso_id')
                ->where([
                    ['ciclo_grados.ciclo_id', '=', $request->cicloId],
                    ['ciclo_grados.grado_id', '=', $request->gradoId],
                    ['ciclo_grados.seccion_id', '=', $request->seccionId],
                    ['cursos.id', '=', $request->cursoId]
                ])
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
                ? $e->getMessage()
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
