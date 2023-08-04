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

    public function loggedInUserChat()
    {
        try {
            $id = Auth::user()->id;
            $loggedInUser = DB::table('users')
                ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
                ->join('ciclo_grados', 'ciclo_grados.id', '=', 'ficha_inscripciones.ciclo_grado_id')
                ->select(
                    'users.id',
                    'users.first_name',
                    'users.last_name',
                    'users.role',
                    'ciclo_grados.grado_id',
                    'ciclo_grados.seccion_id',
                    'ciclo_grados.ciclo_id',
                    'ficha_inscripciones.ciclo_grado_id'
                )
                ->where('users.id', $id)
                ->orderBy('ficha_inscripciones.id', 'DESC')
                ->limit(1)
                ->get();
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
}
