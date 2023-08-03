<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Collection;

class UserChatController extends Controller
{
    private $message;
    private $result;
    private $records;
    private $statusCode;

    public function loggedInUserChat($id)
    {
        try {
            $users = User::select(
                'user.id',
                'user.first_name',
                'user.last_name',
                'user.role',
                'ciclo_grados.grado_id',
                'ciclo_grados.'
                "countries.name as country_name"
            )
            ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'user.id')
            ->join('ciclo_grados', 'ciclo_grados.id', '=', 'ficha_inscripciones.ciclo_grado_id')
            ->where('user.id', $id)
            ->orderBy('ficha_inscripciones.id', 'DESC')
            ->limit(1);
            ->get();

            User::select(\DB::raw('user.*'))
                ->where('id', $id)
                ->join('ficha_inscripciones', function($join){
                    $join->on('ciclo_grados.id','=',)
                })
            //$user = User::with('ficha')->find($id);
            
            if(!$user){
                throw new Exception("No existe el usuario");
            }
            $this->result = true;
            $this->message = 'Usuario conectado';
            $this->records = $user;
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
