<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use stdClass;

class TaskController extends Controller
{
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function index(Request $request)
    {
        
    }

    public function tasksPerUnitCourse(Request $request)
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
                'courseUnitId' => 'required|numeric',
                'userId' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Parametros incorrectos';
                $this->records = [];
                return;
            }

            $courseUnitId = $request->input('courseUnitId');
            $userId = $request->input('userId');

            if($userId != $auth->id) {
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Parametros incorrectos';
                $this->records = [];
                return;
            }

            if($auth->isTeacher()) {
                $tasks = DB::table('tasks as t')
                    ->select('t.*')
                    ->join('topics as t2', 't2.id', '=', 't.topic_id')
                    ->join('course_units as cu', 'cu.id', '=', 't2.course_unit_id')
                    ->join('docente_cursos as dc', 'dc.id', '=', 'cu.teacher_course_id')
                    ->where([
                        ['dc.user_id', '=', $userId],
                        ['cu.id', '=', $courseUnitId],
                        ['cu.open', '=', 1]
                    ])
                    ->get();

                    $tasks = $tasks->map(function($task) {
                        $modifiedTask = new stdClass();

                        $modifiedTask->id            = $task->id;
                        $modifiedTask->topic_id      = $task->topic_id;
                        $modifiedTask->title         = $task->title;
                        $modifiedTask->description   = $task->description;
                        $modifiedTask->value         = $task->value;
                        $modifiedTask->active_since  = $task->active_since;
                        $modifiedTask->active_until  = $task->active_until;
                        $modifiedTask->accept_delays = $task->accept_delays;
                        $modifiedTask->created_at    = $task->created_at;
                        $modifiedTask->updated_at    = $task->updated_at;
                        $modifiedTask->deleted_at    = $task->deleted_at;
                        $modifiedTask->status        = null;
                        return $modifiedTask;
                    });

                $this->statusCode = 200;
                $this->result = true;
                $this->message = 'Tareas';
                $this->records = $tasks;
            } else if($auth->isStudent()) {
                $tasks = DB::table('tasks as t')
                    ->select('t.*', 'at2.status')
                    ->join('assigned_tasks as at2', 'at2.task_id', '=', 't.id')
                    ->join('users as u', 'u.id', '=', 'at2.user_id')
                    ->join('topics as t2', 't2.id', '=', 't.topic_id')
                    ->join('course_units as cu', 'cu.id', '=', 't2.course_unit_id')
                    ->where([
                        ['u.id', '=', $userId],
                        ['cu.id', '=', $courseUnitId],
                        ['cu.open', '=', 1]
                    ])
                    ->get();
                $this->statusCode = 200;
                $this->result = true;
                $this->message = 'Tareas';
                $this->records = $tasks;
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
