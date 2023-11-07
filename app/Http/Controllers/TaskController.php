<?php

namespace App\Http\Controllers;

use App\Task;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function index(Request $request)
    {
        try {
            $auth = Auth::guard('mobile')->user();

            if(!$auth) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = [];
                return;
            }

            $validator = Validator::make($request->all(), [
                'userId' => 'required|numeric',
                'cicloGradoId' => 'required|numeric'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Parametros incorrectos';
                $this->records = [];
                return;
            }

            $userId = $request->input('userId');
            $cicloGradoId = $request->input('cicloGradoId');

            if($auth->isTeacher()) {
                $this->statusCode = 200;
                $this->result = true;
                $this->message = 'Tareas';
                $this->records = Task::select(DB::raw('tasks.*'))
                ->join('topics as t', 't.id', '=', 'tasks.topic_id')
                ->join('course_units as cu', 'cu.id', '=', 't.course_unit_id')
                ->join('docente_cursos as dc', 'dc.id', '=', 'cu.teacher_course_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'dc.ciclo_grado_id')
                ->join('users as u', 'u.id', '=', 'dc.user_id')
                ->whereRaw('u.id = ' . $userId . ' and cg.id = ' . $cicloGradoId)
                ->orderBy('tasks.created_at', 'desc')
                ->get();
            } else if($auth->isStudent()) {
                $this->statusCode = 200;
                $this->result = true;
                $this->message = 'Tareas';
                $this->records = Task::select(DB::raw('tasks.*'))
                ->join();
            }
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records = [];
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
