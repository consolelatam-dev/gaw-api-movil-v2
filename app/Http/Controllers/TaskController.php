<?php

namespace App\Http\Controllers;

use App\AssignedTask;
use App\Task;
use App\User;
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

    public function tasks(Request $request)
    {
        try {
            $userAuth = Auth::guard('mobile')->user();

            if(is_null($userAuth)) {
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
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $courseUnitId = $request->input('courseUnitId');
            $userId = $request->input('userId');

            if($userId != $userAuth->id) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            if($userAuth->isTeacher()) {
                $tasks = DB::table('tasks as t')
                    ->select('t.*')
                    ->join('topics as t2', 't2.id', '=', 't.topic_id')
                    ->join('course_units as cu', 'cu.id', '=', 't2.course_unit_id')
                    ->join('docente_cursos as dc', 'dc.id', '=', 'cu.teacher_course_id')
                    ->where([
                        ['dc.user_id', '=', $userId],
                        ['dc.estado', '=', 1],
                        ['cu.id', '=', $courseUnitId],
                        ['cu.open', '=', 1]
                    ])
                    ->get();

                    $tasks = $tasks->map(function($task) {
                        return $this->addStatusFieldToTask($task);
                    });

                $this->statusCode = 200;
                $this->result = true;
                $this->message = 'Tareas';
                $this->records = $tasks;
            } else if($userAuth->isStudent()) {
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
                $this->result     = true;
                $this->message    = 'Tasks';
                $this->records    = $tasks;
            }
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

    public function add(Request $request)
    {
        try {
            $userAuth = Auth::guard('mobile')->user();

            if(is_null($userAuth)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = [];
                return;
            }

            $validator = Validator::make($request->all(), [
                'topic_id'      => 'required',
                'title'         => 'required|max:64',
                'description'   => 'nullable|string|max:255',
                'value'         => 'required|numeric',
                'active_since'  => 'date|nullable',
                'active_until'  => 'required|date',
                'accept_delays' => 'boolean',
                'status'        => 'nullable',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parámetros incorrectos';
                $this->records    = [];
                return;
            }

            if(!$userAuth->isTeacher()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Este rol no puede realizar esta acción';
                $this->records    = [];
                return;
            }

            $task = new Task($request->except('status'));
            $totalPointsTasksPerTopic = DB::table('topics as t')
                ->select(DB::raw('SUM(t2.value) as total'))
                ->join('tasks as t2', 't2.topic_id', '=', 't.id')
                ->where('t.id', $task->topic_id)
                ->get()
                ->first()
                ->total;
            
            $topicCredits = DB::table('topics as t')
                ->select('t.credits')
                ->where('t.id', $task->topic_id)
                ->get()
                ->first()
                ->credits;
            
            if(($task->value + $totalPointsTasksPerTopic) >= $topicCredits) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'No puedes agregar más tareas a este tema';
                $this->records    = [];
                return;
            }

            $savedTask = $task->save();

            if(!$savedTask) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al crear la tarea, inténtelo más tarde';
                $this->records    = [];
                return;
            }
                
            $students = $task->topic->courseUnit->teacherCourse->ciclogrado->fichasActivas;

            DB::beginTransaction();

            if(!$students) {
                DB::rollbak();
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Error al asignar tarea a estudiantes';
                $this->records = [];
            }

            foreach ($students as $student) {
                $assigned = new AssignedTask;
                $assigned->task_id = $task->id;
                $assigned->user_id = $student->estudiante_id;
                $assigned->save();
            }

            $modifiedTask = $this->addStatusFieldToTask($task);

            DB::commit();
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Add task';
            $this->records = $modifiedTask;
        } catch (\Exception $e) {
            DB::rollback();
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

    public function show(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'userId' => 'required|numeric',
                'taskId' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $userId = $request->input('userId');
            $taskId = $request->input('taskId');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = [];
                return;
            }

            if($user->isStudent()) {
                $task = Task::select('tasks.*', 'at2.status')
                    ->join('assigned_tasks as at2', 'at2.task_id', '=', 'tasks.id')
                    ->where([
                        ['at2.user_id', '=', $userId],
                        ['at2.task_id', '=', $taskId]
                    ])
                    ->get();
                $task = is_null($task) ? [] : $task;
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'show task';
            $this->records    = $task;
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

    private function addStatusFieldToTask($task) {
        $taskWithState = new stdClass();
        $taskWithState->id            = $task->id;
        $taskWithState->topic_id      = $task->topic_id;
        $taskWithState->title         = $task->title;
        $taskWithState->description   = $task->description;
        $taskWithState->value         = $task->value;
        $taskWithState->active_since  = $task->active_since;
        $taskWithState->active_until  = $task->active_until;
        $taskWithState->accept_delays = $task->accept_delays;
        $taskWithState->created_at    = (string) $task->created_at;
        $taskWithState->updated_at    = (string) $task->updated_at;
        $taskWithState->deleted_at    = $task->deleted_at ? (string) $task->delete_at : null;
        $taskWithState->status        = null;
        return $taskWithState;
    }
}
