<?php

namespace App\Http\Controllers;

use App\AssignedTask;
use App\Task;
use App\Movil\Nucleo\Planificacion\Textos;
use App\TaskDTO;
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

    public function index(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'course_unit_id' => 'required|numeric',
                'user_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $courseUnitId = $request->input('course_unit_id');
            $userId = $request->input('user_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || $userAuth->id != $user->id) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = [];
                return;
            }

            $tasks = [];

            if($userAuth->isTeacher()) {
                $tasks = Task::whereHas('topic', function($query) use ($courseUnitId) {
                    $query->whereHas('courseUnit', function($query) use ($courseUnitId) {
                        $query->whereId($courseUnitId);
                    });
                })->with('assigned', 'assigned.user')
                ->get();

                $formattedTask = [];
                $formattedAssigned = [];

                foreach ($tasks as $task) {
                    foreach ($task->assigned as $assigned) {
                        $user = new stdClass();
                        $user->id = $assigned->user->id;
                        $user->first_name = $assigned->user->first_name;
                        $user->last_name = $assigned->user->last_name;
                        $user->email = $assigned->user->email;
                        $user->fecha_nacimiento = $assigned->user->fecha_nacimiento;
                        $user->telefonos = $assigned->user->telefonos;
                        $user->direccion = $assigned->user->direccion;
                        $user->cui = $assigned->user->cui;
                        $user->carnet = $assigned->user->carnet;
                        $user->foto = $assigned->user->foto;
                        $user->role = $assigned->user->role;
                        $user->disciplina_tempt = $assigned->user->disciplina_tempt;
                        $user->online = $assigned->user->online;
                        $user->created_at = (string) $assigned->user->created_at;
                        $user->updated_at = (string) $assigned->user->updated_at;
                        $user->deleted_at = $assigned->user->deleted_at ? (string) $assigned->user->deleted_at : null;
                        $user->edad = $assigned->user->edad;
                        $user->sexo = $assigned->user->sexo;
                        $user->path_profile = $assigned->user->path_profile;
                        $user->full_address = $assigned->user->full_address;
                        $user->municipio = $assigned->user->municipio;

                        $assigned->user = $user;
                        array_push($formattedAssigned, $assigned);
                    }
                    $task->assigned = $formattedAssigned;
                    array_push($formattedTask, $task);
                }
                $tasks = $formattedTask;
            } else if($userAuth->isStudent()) {
                $tasks = Task::whereHas('topic', function($query) use ($courseUnitId) {
                    $query->whereHas('courseUnit', function($query) use ($courseUnitId) {
                        $query->whereId($courseUnitId);
                    });
                })->with(['assigned' => function ($query) use ($userId) {
                    $query->whereUserId($userId);
                }])
                ->get();
            }

            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tareas';
            $this->records = $tasks;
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

    public function store(Request $request)
    {
        try {
            $userAuth = Auth::guard('mobile')->user();

            if(is_null($userAuth)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $validator = Validator::make($request->all(), [
                'topic_id'      => 'required',
                'title'         => 'required|max:' . Textos::TITULO,
                'description'   => 'nullable|string|max:' . Textos::DESCRIPCION,
                'value'         => 'required|numeric',
                'active_since'  => 'date|nullable',
                'active_until'  => 'required|date',
                'accept_delays' => 'boolean',
                'status'        => 'nullable',
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parámetros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            if(!$userAuth->isTeacher()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Este rol no puede agregar tareas';
                $this->records    = new stdClass();
                return;
            }

            $task = new Task($request->except(['id', 'created_at', 'updated_at', 'deleted_at', 'status']));
            $totalPointsTasksPerTopic = $this->getTotalPointsTaskPerTopic($task->topic_id);
            $topicCredits = $this->getTotalCreditsPerTopic($task->topic_id);

            if(is_null($task) || is_null($totalPointsTasksPerTopic) || is_null($topicCredits)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al crear la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($task->value + $totalPointsTasksPerTopic) > $topicCredits) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más tareas a este tema, supera el limite de creditos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $savedTask = $task->save();

            if(!$savedTask) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al guardar la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
                
            $students = $task->topic->courseUnit->teacherCourse->ciclogrado->fichasActivas;

            DB::beginTransaction();

            if(!$students) {
                DB::rollbak();
                $this->statusCode = 404;
                $this->result = false;
                $this->message = 'Error al asignar tarea a estudiantes';
                $this->records = new stdClass();
            }

            foreach ($students as $student) {
                $assigned = new AssignedTask;
                $assigned->task_id = $task->id;
                $assigned->user_id = $student->estudiante_id;
                $assigned->save();
            }

            $task = new TaskDTO(
                $task->id,
                $task->topic_id,
                $task->title,
                $task->description,
                $task->value,
                $task->active_since,
                $task->active_until,
                $task->accept_delays,
                (string) $task->created_at,
                (string) $task->updated_at,
                is_null($task->deleted_at) ? null : (string) $task->deleted_at,
                null
            );

            DB::commit();
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tarea agregada';
            $this->records = $task;
        } catch (\Exception $e) {
            DB::rollback();
            $this->statusCode = 400;
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records = new stdClass();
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
                'user_id' => 'required|numeric',
                'task_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $taskId = $request->input('task_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            if($user->isTeacher()) {
                $task = Task::select('tasks.*')
                    ->where('id', $taskId)
                    ->get();
                
                if(is_null($task) || $task->isEmpty()) {
                    $this->statusCode = 400;
                    $this->result     = false;
                    $this->message    = 'Ha ocurrido un error al obtener la tarea';
                    $this->records    = new stdClass();
                    return;
                }

                $task = $task->first();

                $taskDTO = new TaskDTO(
                    $task->id,
                    $task->topic_id,
                    $task->title,
                    $task->description,
                    $task->value,
                    $task->active_since,
                    $task->active_until,
                    $task->accept_delays,
                    (string) $task->created_at,
                    (string) $task->updated_at,
                    is_null($task->deleted_at) ? null : (string) $task->deleted_at,
                    null
                );

                $task = is_null($taskDTO) ? new stdClass() : $taskDTO;
            } else if($user->isStudent()) {
                $task = Task::select('tasks.*', 'at2.status')
                    ->join('assigned_tasks as at2', 'at2.task_id', '=', 'tasks.id')
                    ->where([
                        ['at2.user_id', '=', $userId],
                        ['at2.task_id', '=', $taskId]
                    ])
                    ->get();

                if(is_null($task) || $task->isEmpty()) {
                    $this->statusCode = 400;
                    $this->result     = false;
                    $this->message    = 'Ha ocurrido un error al obtener la tarea';
                    $this->records    = new stdClass();
                    return;
                }

                $task = $task->first();
                $task = is_null($task) ? new stdClass() : $task;
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tarea';
            $this->records    = $task;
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

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'task' => 'required|array',
                'task.title' => 'max:' . Textos::TITULO,
                'task.description' => 'nullable|string|max:' . Textos::DESCRIPCION,
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $task   = new Task($request->input('task'));

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || $userAuth->id != $user->id) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            if(!$user->isTeacher()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Este rol no puede actualizar tareas';
                $this->records    = new stdClass();
                return;
            }

            $taskToUpdate = Task::find($task->id);

            if(is_null($taskToUpdate)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'El id de la tarea no existe';
                $this->records    = new stdClass();
                return;
            }

            $beforeTaskValue = $taskToUpdate->value;

            $taskToUpdate->topic_id = $task->topic_id;
            $taskToUpdate->title = $task->title;
            $taskToUpdate->description = $task->description;
            $taskToUpdate->value = $task->value;
            $taskToUpdate->active_since = $task->active_since;
            $taskToUpdate->active_until = $task->active_until;
            $taskToUpdate->accept_delays = $task->accept_delays;

            $totalPointsTasksPerTopic = $this->getTotalPointsTaskPerTopic($taskToUpdate->topic_id) - $beforeTaskValue;
            $topicCredits = $this->getTotalCreditsPerTopic($taskToUpdate->topic_id);

            if(is_null($totalPointsTasksPerTopic) || is_null($topicCredits)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($taskToUpdate->value + $totalPointsTasksPerTopic) > $topicCredits) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más tareas a este tema, supera el limite de creditos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $updatedTask = $taskToUpdate->save();

            if(!$updatedTask) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar la tarea, inténtelo más tarde';
                $this->result     = new stdClass();
                return;
            }

            $taskToUpdate = new TaskDTO(
                $taskToUpdate->id,
                $taskToUpdate->topic_id,
                $taskToUpdate->title,
                $taskToUpdate->description,
                $taskToUpdate->value,
                $taskToUpdate->active_since,
                $taskToUpdate->active_until,
                $taskToUpdate->accept_delays,
                (string) $taskToUpdate->created_at,
                (string) $taskToUpdate->updated_at,
                is_null($taskToUpdate->deleted_at) ? null : $taskToUpdate->deleted_at,
                null
            );

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tarea actualizada';
            $this->records    = $taskToUpdate;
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

    public function delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'task_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $taskId = $request->input('task_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || $userAuth->id != $user->id) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            if(!$user->isTeacher()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Este rol no puede eliminar tareas';
                $this->records    = new stdClass();
                return;
            }

            $task = Task::find($taskId);

            if(is_null($task)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $deletedTask = $task->delete();
            
            if(!$deletedTask) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $task = new TaskDTO(
                $task->id,
                $task->topic_id,
                $task->title,
                $task->description,
                $task->value,
                $task->active_since,
                $task->active_until,
                $task->accept_delays,
                (string) $task->created_at,
                (string) $task->updated_at,
                is_null($task->deleted_at) ? null : (string) $task->deleted_at,
                null
            );

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tarea eliminada';
            $this->records    = $task;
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

    public function listOfAssignedToTask(Request $request)
    {
        try {
            $taskId = $request->input('task_id');
            $response = Task::with(['assigned', 'assigned.user'])->find($taskId);
            $assignedTasks = [];
    
            foreach ($response->assigned as $assigned) {
                $assignedTask = new stdClass();
                $statusTask = [0 => 'no entregado', 1 => 'no entregado', 2 => 'entregado', 3 => 'calificado'];
    
                $assignedTask->first_name = $assigned->user->first_name;
                $assignedTask->last_name = $assigned->user->last_name;
                $assignedTask->value = $response->value;
                $assignedTask->status = $statusTask[$assigned->status];
                $assignedTask->path = $assigned->path;
                $assignedTask->delivered_at = $assigned->delivered_at;
    
                array_push($assignedTasks, $assignedTask);
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tareas asignadas';
            $this->records    = $assignedTasks;
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records    = [];
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    private function getTotalPointsTaskPerTopic($topicId) {
        $total = DB::table('topics as t')
            ->select(DB::raw('SUM(t2.value) as total'))
            ->join('tasks as t2', 't2.topic_id', '=', 't.id')
            ->where('t.id', $topicId)
            ->get()
            ->first()
            ->total;
        return is_null($total) ? 0 : $total;
    }

    private function getTotalCreditsPerTopic($topicId) {
        $credits = DB::table('topics as t')
            ->select('t.credits')
            ->where('t.id', $topicId)
            ->get()
            ->first()
            ->credits;
        return is_null($credits) ? 0 : $credits;
    }

    // METODOS DE LA PARTE MOVIL UTILIZADOS POR LA WEB
    public function indexWeb(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'course_unit_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $courseUnitId = $request->input('course_unit_id');
            $user = Auth::user();

            if(is_null($user)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = [];
                return;
            }

            $userId = $user->id;
            $tasks = [];

            if($user->isTeacher()) {
                $tasks = Task::whereHas('topic', function($query) use ($courseUnitId) {
                    $query->whereHas('courseUnit', function($query) use ($courseUnitId) {
                        $query->whereId($courseUnitId);
                    });
                })->with('assigned', 'assigned.user')
                ->get();

                $formattedTask = [];
                $formattedAssigned = [];

                foreach ($tasks as $task) {
                    foreach ($task->assigned as $assigned) {
                        $user = new stdClass();
                        $user->id = $assigned->user->id;
                        $user->first_name = $assigned->user->first_name;
                        $user->last_name = $assigned->user->last_name;
                        $user->email = $assigned->user->email;
                        $user->fecha_nacimiento = $assigned->user->fecha_nacimiento;
                        $user->telefonos = $assigned->user->telefonos;
                        $user->direccion = $assigned->user->direccion;
                        $user->cui = $assigned->user->cui;
                        $user->carnet = $assigned->user->carnet;
                        $user->foto = $assigned->user->foto;
                        $user->role = $assigned->user->role;
                        $user->disciplina_tempt = $assigned->user->disciplina_tempt;
                        $user->online = $assigned->user->online;
                        $user->created_at = (string) $assigned->user->created_at;
                        $user->updated_at = (string) $assigned->user->updated_at;
                        $user->deleted_at = $assigned->user->deleted_at ? (string) $assigned->user->deleted_at : null;
                        $user->edad = $assigned->user->edad;
                        $user->sexo = $assigned->user->sexo;
                        $user->path_profile = $assigned->user->path_profile;
                        $user->full_address = $assigned->user->full_address;
                        $user->municipio = $assigned->user->municipio;

                        $assigned->user = $user;
                        array_push($formattedAssigned, $assigned);
                    }
                    $task->assigned = $formattedAssigned;
                    array_push($formattedTask, $task);
                }
                $tasks = $formattedTask;
            } else if($user->isStudent()) {
                $tasks = Task::whereHas('topic', function($query) use ($courseUnitId) {
                    $query->whereHas('courseUnit', function($query) use ($courseUnitId) {
                        $query->whereId($courseUnitId);
                    });
                })->with(['assigned' => function ($query) use ($userId) {
                    $query->whereUserId($userId);
                }])
                ->get();
            }

            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tareas';
            $this->records = $tasks;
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

    public function storeWeb(Request $request)
    {
        try {
            $user = Auth::user();

            if(is_null($user)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $validator = Validator::make($request->all(), [
                'topic_id'      => 'required',
                'title'         => 'required|max:' . Textos::TITULO,
                'description'   => 'nullable|string|max:' . Textos::DESCRIPCION,
                'value'         => 'required|numeric',
                'active_since'  => 'date|nullable',
                'active_until'  => 'required|date',
                'accept_delays' => 'boolean',
                'status'        => 'nullable',
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parámetros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            if(!$user->isTeacher()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Este rol no puede agregar tareas';
                $this->records    = new stdClass();
                return;
            }

            $task = new Task($request->except(['id', 'created_at', 'updated_at', 'deleted_at', 'status']));
            $totalPointsTasksPerTopic = $this->getTotalPointsTaskPerTopic($task->topic_id);
            $topicCredits = $this->getTotalCreditsPerTopic($task->topic_id);

            if(is_null($task) || is_null($totalPointsTasksPerTopic) || is_null($topicCredits)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al crear la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($task->value + $totalPointsTasksPerTopic) > $topicCredits) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más tareas a este tema, supera el limite de creditos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $savedTask = $task->save();

            if(!$savedTask) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al guardar la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
                
            $students = $task->topic->courseUnit->teacherCourse->ciclogrado->fichasActivas;

            DB::beginTransaction();

            if(!$students) {
                DB::rollbak();
                $this->statusCode = 404;
                $this->result = false;
                $this->message = 'Error al asignar tarea a estudiantes';
                $this->records = new stdClass();
            }

            foreach ($students as $student) {
                $assigned = new AssignedTask;
                $assigned->task_id = $task->id;
                $assigned->user_id = $student->estudiante_id;
                $assigned->save();
            }

            $task = new TaskDTO(
                $task->id,
                $task->topic_id,
                $task->title,
                $task->description,
                $task->value,
                $task->active_since,
                $task->active_until,
                $task->accept_delays,
                (string) $task->created_at,
                (string) $task->updated_at,
                is_null($task->deleted_at) ? null : (string) $task->deleted_at,
                null
            );

            DB::commit();
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tarea agregada';
            $this->records = $task;
        } catch (\Exception $e) {
            DB::rollback();
            $this->statusCode = 400;
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records = new stdClass();
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function updateWeb(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'task' => 'required|array',
                'task.title' => 'max:' . Textos::TITULO,
                'task.description' => 'nullable|string|max:' . Textos::DESCRIPCION,
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $task   = new Task($request->input('task'));
            $user = Auth::user();

            if(is_null($user)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            if(!$user->isTeacher()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Este rol no puede actualizar tareas';
                $this->records    = new stdClass();
                return;
            }

            $taskToUpdate = Task::find($task->id);

            if(is_null($taskToUpdate)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'El id de la tarea no existe';
                $this->records    = new stdClass();
                return;
            }

            $beforeTaskValue = $taskToUpdate->value;

            $taskToUpdate->topic_id = $task->topic_id;
            $taskToUpdate->title = $task->title;
            $taskToUpdate->description = $task->description;
            $taskToUpdate->value = $task->value;
            $taskToUpdate->active_since = $task->active_since;
            $taskToUpdate->active_until = $task->active_until;
            $taskToUpdate->accept_delays = $task->accept_delays;

            $totalPointsTasksPerTopic = $this->getTotalPointsTaskPerTopic($taskToUpdate->topic_id) - $beforeTaskValue;
            $topicCredits = $this->getTotalCreditsPerTopic($taskToUpdate->topic_id);

            if(is_null($totalPointsTasksPerTopic) || is_null($topicCredits)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar la tarea, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($taskToUpdate->value + $totalPointsTasksPerTopic) > $topicCredits) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más tareas a este tema, supera el limite de creditos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $updatedTask = $taskToUpdate->save();

            if(!$updatedTask) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar la tarea, inténtelo más tarde';
                $this->result     = new stdClass();
                return;
            }

            $taskToUpdate = new TaskDTO(
                $taskToUpdate->id,
                $taskToUpdate->topic_id,
                $taskToUpdate->title,
                $taskToUpdate->description,
                $taskToUpdate->value,
                $taskToUpdate->active_since,
                $taskToUpdate->active_until,
                $taskToUpdate->accept_delays,
                (string) $taskToUpdate->created_at,
                (string) $taskToUpdate->updated_at,
                is_null($taskToUpdate->deleted_at) ? null : $taskToUpdate->deleted_at,
                null
            );

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tarea actualizada';
            $this->records    = $taskToUpdate;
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
}
