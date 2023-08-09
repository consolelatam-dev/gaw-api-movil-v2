<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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
                    'ciclos.ciclo'
                )
                ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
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
                    'docente_cursos.curso_id',
                    'ciclo_grados.ciclo_id',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'ciclos.ciclo'
                )
                ->join('docente_cursos', 'docente_cursos.user_id', '=', 'users.id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'docente_cursos.ciclo_grado_id')
                ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.ciclo_id')
                ->whereRaw('ciclos.ciclo = YEAR(NOW())')
                ->where('users.id', $user->id)
                ->get();
        }
    }

    public function chatUserContactList() {
        try {
            $studentContacts = DB::table('users')
            ->select(
                'users.id',
                'users.first_name',
                'users.last_name',
                'users.role',
                'ciclo_grados.id as ciclo_grado_id',
                'ciclo_grados.ciclo_id',
                'ciclo_grados.grado_id',
                'ciclo_grados.seccion_id',
                'ciclos.ciclo'
            )
            ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
            ->join('ciclo_grados', 'ciclo_grados.id', '=', 'ficha_inscripciones.ciclo_grado_id')
            ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.id')
            ->where([
                ['ciclo_grados.ciclo_id', '=', '6'],
                ['ciclo_grados.grado_id', '=', '7'],
                ['ciclo_grados.seccion_id', '=', '1']
            ]);

            $teacherContacts = DB::table('users')
            ->select(
                'users.id',
                'users.first_name',
                'users.last_name',
                'users.role',
                'ciclo_grados.id as ciclo_grado_id',
                'ciclo_grados.ciclo_id',
                'ciclo_grados.grado_id',
                'ciclo_grados.seccion_id',
                'ciclos.ciclo'
            )
            ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
            ->join('ciclo_grados', 'ciclo_grados.id', '=', 'ficha_inscripciones.ciclo_grado_id')
            ->join('ciclos', 'ciclos.id', '=', 'ciclo_grados.id')
            ->where([
                ['ciclo_grados.ciclo_id', '=', '6'],
                ['ciclo_grados.grado_id', '=', '7'],
                ['ciclo_grados.seccion_id', '=', '1']
            ]);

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
