<?php

namespace App\Http\Controllers;

use App\AssignedTask;
use App\Ciclos;
use App\User;
use App\Helpers\FileUploadHandler;
use App\Movil\Http\ApagarAppAnterior;
use App\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use stdClass;

class AssignedTaskController extends Controller
{
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function index(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $userId = $request->input('user_id');
            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = [];
                return;
            }

            if(!$user->isStudent()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Este rol no puede tener tareas asignadas';
                $this->records    = [];
                return;
            }

            $assignedTasks = $user->assignedTasks()->whereHas('task', function($query){
                $query->whereHas('topic', function($query){
                    $query->whereHas('courseUnit', function($query) {
                        return $query->whereOpen(true);
                    });
                });
            })
            ->with('task.topic.courseUnit')
            ->get();

            if(is_null($assignedTasks)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener las tareas asignadas';
                $this->records    = [];
                return;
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
                'assigned_task_id' => 'required|numeric'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $assignedTaskId = $request->input('assigned_task_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $assignedTask = AssignedTask::with('task.comments.user')->find($assignedTaskId);

            if(is_null($assignedTask)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener la tarea';
                $this->records    = new stdClass();
                return;
            }
            
            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tarea';
            $this->records    = $assignedTask;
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

    public function deliver(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'grado_id' => 'required|numeric',
                'curso_id' => 'required|numeric',
                'task_id'  => 'required|numeric',
                'file_upload' => 'required|file|mimes:jpeg,png,bmp,gif,pdf,doc,docx,txt,xls,xlsx'
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userId) || is_null($userAuth) || $userAuth->id != $user->id) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $file = $request->file('file_upload');
            $fileUploadHandler = new FileUploadHandler();

            if($file->getSize() > $fileUploadHandler->maxFileSize()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'El tamaño máximo permitido para un archivo es de 10MB';
                $this->records    = new stdClass();
                return;
            }

            $gradoId = $request->input('grado_id');
            $cursoId = $request->input('curso_id');
            $taskId = $request->input('task_id');
            $currentCycle = Ciclos::currentCycle();

            $assignedTask = AssignedTask::where('task_id', $taskId)
                ->where('user_id', $userId)
                ->first();
            $currentTask = Task::whereId($taskId)->first();
            
            if(is_null($assignedTask) || is_null($currentTask)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Tarea no existe o no ha sido asignada a este estudiante';
                $this->records    = new stdClass();
                return;
            }

            if($assignedTask->status == 2 || $assignedTask->status == 3) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'La tarea ya ha sido entregada';
                $this->records    = new stdClass();
                return;
            }

            if(Carbon::now()->format('Y-m-d H:i:s') > $currentTask->active_until  && $currentTask->accept_delays == 0) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'La fecha de entrega a terminado';
                $this->records    = new stdClass();
                return;
            }

            $userInformationDirectory = DB::table('ficha_inscripciones as fi')
                ->select('c.ciclo as ciclo', 'cg.grado_id as grado', 'cg.seccion_id as seccion', 'c2.id as curso')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
                ->join('ciclos as c', 'c.id', '=', 'cg.ciclo_id')
                ->join('docente_cursos as dc', 'dc.ciclo_grado_id', '=', 'cg.id')
                ->join('cursos as c2', 'c2.id', '=', 'dc.curso_id')
                ->where('fi.estudiante_id', $userId)
                ->where('c.ciclo', $currentCycle->ciclo)
                ->where('cg.grado_id', $gradoId)
                ->where('c2.id', $cursoId)
                ->first();

            if(is_null($userInformationDirectory) || empty($userInformationDirectory)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al generar la ruta del archivo, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            $partialDirectory = env('FILE_DIRECTORY');
            $partialDirectory .= '/tasks';
            $partialDirectory .= '/ciclo-'. $userInformationDirectory->ciclo;
            $partialDirectory .= '/grado-'. $userInformationDirectory->grado;
            $partialDirectory .= '/seccion-'. $userInformationDirectory->seccion;
            $partialDirectory .= '/curso-'. $userInformationDirectory->curso;

            $uploadedFile = $fileUploadHandler->upload($partialDirectory, $file);
    
            if(!$uploadedFile) {
                $this->statusCode = 404;
                $this->result = false;
                $this->message = 'Ha ocurrido un error al subir la tarea, inténtelo más tarde';
                $this->records = new stdClass();
                return;
            }

            $uploadedFilePath = $fileUploadHandler->uploadedFilePath();

            $assignedTask->mime = $file->getClientMimeType();
            $assignedTask->path = env('DO_SPACES_ENDPOINT_CDN') .'/'.$uploadedFilePath;
            $assignedTask->status = 2;
            $assignedTask->delivered_at = Carbon::now();
            $assignedTask->save();
    
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tarea subida con éxito';
            $this->records = $assignedTask;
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
                'grado_id' => 'required|numeric',
                'curso_id' => 'required|numeric',
                'task_id'  => 'required|numeric',
                'file_upload' => 'required|file|mimes:jpeg,png,bmp,gif,pdf,doc,docx,txt,xls,xlsx'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userId) || is_null($userAuth) || $userAuth->id != $user->id) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $file = $request->file('file_upload');
            $fileUploadHandler = new FileUploadHandler();

            if($file->getSize() > $fileUploadHandler->maxFileSize()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'El tamaño máximo permitido para un archivo es de 10MB';
                $this->records    = new stdClass();
                return;
            }

            $gradoId = $request->input('grado_id');
            $cursoId = $request->input('curso_id');
            $taskId = $request->input('task_id');
            $currentCycle = Ciclos::currentCycle();

            $assignedTask = AssignedTask::where('task_id', $taskId)
                ->where('user_id', $userId)
                ->first();
            
            if(is_null($assignedTask)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Tarea no existe o no ha sido asignada a este estudiante';
                $this->records    = new stdClass();
                return;
            }

            if($assignedTask->status == 3) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La tarea ya ha sido calificada no se puede editar';
                $this->records    = new stdClass();
                return;
            }

            $userInformationDirectory = DB::table('ficha_inscripciones as fi')
                ->select('c.ciclo as ciclo', 'cg.grado_id as grado', 'cg.seccion_id as seccion', 'c2.id as curso')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
                ->join('ciclos as c', 'c.id', '=', 'cg.ciclo_id')
                ->join('docente_cursos as dc', 'dc.ciclo_grado_id', '=', 'cg.id')
                ->join('cursos as c2', 'c2.id', '=', 'dc.curso_id')
                ->where('fi.estudiante_id', $userId)
                ->where('c.ciclo', $currentCycle->ciclo)
                ->where('cg.grado_id', $gradoId)
                ->where('c2.id', $cursoId)
                ->first();

            if(is_null($userInformationDirectory) || empty($userInformationDirectory)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al generar la ruta del archivo, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $fileUploadHandler->deleteFile($assignedTask->path);

            $partialDirectory = 'tasks';
            $partialDirectory .= '/ciclo-'. $userInformationDirectory->ciclo;
            $partialDirectory .= '/grado-'. $userInformationDirectory->grado;
            $partialDirectory .= '/seccion-'. $userInformationDirectory->seccion;
            $partialDirectory .= '/curso-'. $userInformationDirectory->curso;

            $uploadedFile = $fileUploadHandler->upload($partialDirectory, $file);
    
            if(!$uploadedFile) {
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Ha ocurrido un error al subir la tarea, inténtelo más tarde';
                $this->records = new stdClass();
                return;
            }

            $uploadedFilePath = $fileUploadHandler->uploadedFilePath();

            $assignedTask->mime = $file->getClientMimeType();
            $assignedTask->path = env('DO_SPACES_ENDPOINT_CDN') .'/'.$uploadedFilePath;
            $assignedTask->status = 2;
            $assignedTask->delivered_at = Carbon::now();
            $assignedTask->save();
    
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tarea editada con éxito';
            $this->records = $assignedTask;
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

    public function download(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'task_id'  => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userId) || is_null($userAuth) || $userAuth->id != $user->id) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $taskId = $request->input('task_id');

            $assignedTask = AssignedTask::where('task_id', $taskId)
                ->where('user_id', $userId)
                ->first();

            if(is_null($assignedTask)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Tarea no existe o no ha sido asignada a este estudiante';
                $this->records    = new stdClass();
                return;
            }

            if($assignedTask->status == 0 || $assignedTask->status == 1) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La tarea no ha sido entregada';
                $this->records    = new stdClass();
                return;
            }
    
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tarea descargada con exito';
            $this->records = $assignedTask;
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

    public function setScoreTask(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'student_id' => 'required|numeric',
                'task_id'  => 'required|numeric',
                'score' => 'required|numeric'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $studentId = $request->input('student_id');
            $taskId = $request->input('task_id');
            $score = $request->input('score');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userId) || is_null($userAuth) || $userAuth->id != $user->id) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            if(!$user->isTeacher()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Este rol no puede calificar tareas';
                $this->records    = new stdClass();
                return;
            }

            $task = Task::where('id', $taskId)->first();
            $assignedTask = AssignedTask::where([
                ['user_id', '=', $studentId],
                ['task_id', '=', $taskId],
            ])
            ->first();

            if(is_null($task) || is_null($assignedTask)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La tarea no existe';
                $this->records    = new stdClass();
                return;
            }

            if($assignedTask->status == 3) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La tarea ya esta calificada';
                $this->records    = new stdClass();
                return;
            }

            if($score > $task->value) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La calificación es mayor al valor máximo de la tarea';
                $this->records    = new stdClass();
                return;
            }

            $assignedTask->score = $score;
            $assignedTask->status = 3;
            $assignedTask->save();

            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'La tarea se ha calificado exitosamente';
            $this->records = $assignedTask;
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

    public function allFiles(Request $request) {
        $directory = $request->input('directory');
        $fileUploadHandler = new FileUploadHandler();

        $this->statusCode = 200;
        $response = [
            $this->result = true,
            $this->message = 'Todos los archivos',
            $this->records = $fileUploadHandler->listFiles($directory),
        ];
        return response()->json($response, $this->statusCode);
    }

    public function deleteFile(Request $request) {
        $fileName = $request->input('path_file');
        $fileUploadHandler = new FileUploadHandler();
        $deletedFile = $fileUploadHandler->deleteFile($fileName);

        if(!$deletedFile) return;
        
        $this->statusCode = 200;
        $response = [
            $this->result = true,
            $this->message = 'Archivo eliminado',
            $this->records = new stdClass(),
        ];
        return response()->json($response, $this->statusCode);
    }

    public function listOfStudentsByCourse(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'task_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $user = Auth::guard('mobile')->user();

            if(is_null($user)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $taskId = $request->input('task_id');
            $task = Task::find($taskId);

            if(is_null($task) || empty($task)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el listado de alumnos asociados al curso';
                $this->records    = new stdClass();
                return;
            }

            $fichasActivas = $task->topic->courseUnit->teacherCourse->ciclogrado->fichasActivas;
            
            if(is_null($fichasActivas) || empty($fichasActivas)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el listado de alumnos asociados al curso';
                $this->records    = new stdClass();
                return;
            }

            $students = [];
            foreach ($fichasActivas as $ficha) {
                $student = new stdClass();
                
                $student->id = $ficha->estudiante->id;
                $student->first_name = $ficha->estudiante->first_name;
                $student->last_name = $ficha->estudiante->last_name;

                array_push($students, $student);
            }

            if(is_null($students) || empty($students)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el listado de alumnos asociados al curso';
                $this->records    = new stdClass();
                return;
            }
    
            $response = [
                $this->statusCode = 200,
                $this->result = true,
                $this->message = 'Listado de alumnos',
                $this->records = $students,
            ];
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

    public function manualTaskAssignment(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'task_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $userId = $request->input('user_id');
            $taskId = $request->input('task_id');

            $task = Task::find($taskId);
            if(is_null($task)) {
                $this->statusCode = 404;
                $this->result = false;
                $this->message = 'La tarea no existe.';
                $this->records = [];
                return;
            }

            $student = User::find($userId);
            if(is_null($student) || $student->role != 5) {
                $this->statusCode = 404;
                $this->result = false;
                $this->message = 'El estudiante no existe.';
                $this->records = [];
                return;
            }

            $assignedTask = AssignedTask::whereUserId($userId)
                ->whereTaskId($taskId)->first();

            if(!is_null($assignedTask)) {
                $this->statusCode = 404;
                $this->result = false;
                $this->message = 'El estudiante ya tiene asignada esta tarea.';
                $this->records = [];
                return;
            }

            $assigned = new AssignedTask(['task_id' => $task->id, 'user_id' => $student->id]);
            $assigned->save();
            
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'La tarea se asigno correctamente';
            $this->records = [];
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

    // METODOS DE LA PARTE MOVIL UTILIZADOS POR LA WEB
    public function deliverTaskWeb(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'grado_id' => 'required|numeric',
                'curso_id' => 'required|numeric',
                'task_id'  => 'required|numeric',
                'file_upload' => 'required|file|mimes:jpeg,png,bmp,gif,pdf,doc,docx,txt,xls,xlsx'
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $user = Auth::user();

            if(is_null($user)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $userId = $user->id;
            $file = $request->file('file_upload');
            $fileUploadHandler = new FileUploadHandler();

            if($file->getSize() > $fileUploadHandler->maxFileSize()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'El tamaño máximo permitido para un archivo es de 10MB';
                $this->records    = new stdClass();
                return;
            }

            $gradoId = $request->input('grado_id');
            $cursoId = $request->input('curso_id');
            $taskId = $request->input('task_id');
            $currentCycle = Ciclos::currentCycle();

            $assignedTask = AssignedTask::where('task_id', $taskId)
                ->where('user_id', $userId)
                ->first();
            $currentTask = Task::whereId($taskId)->first();
            
            if(is_null($assignedTask) || is_null($currentTask)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Tarea no existe o no ha sido asignada a este estudiante';
                $this->records    = new stdClass();
                return;
            }

            if($assignedTask->status == 2 || $assignedTask->status == 3) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'La tarea ya ha sido entregada';
                $this->records    = new stdClass();
                return;
            }

            if(Carbon::now()->format('Y-m-d H:i:s') > $currentTask->active_until  && $currentTask->accept_delays == 0) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'La fecha de entrega a terminado';
                $this->records    = new stdClass();
                return;
            }

            $userInformationDirectory = DB::table('ficha_inscripciones as fi')
                ->select('c.ciclo as ciclo', 'cg.grado_id as grado', 'cg.seccion_id as seccion', 'c2.id as curso')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
                ->join('ciclos as c', 'c.id', '=', 'cg.ciclo_id')
                ->join('docente_cursos as dc', 'dc.ciclo_grado_id', '=', 'cg.id')
                ->join('cursos as c2', 'c2.id', '=', 'dc.curso_id')
                ->where('fi.estudiante_id', $userId)
                ->where('c.ciclo', $currentCycle->ciclo)
                ->where('cg.grado_id', $gradoId)
                ->where('c2.id', $cursoId)
                ->first();

            if(is_null($userInformationDirectory) || empty($userInformationDirectory)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al generar la ruta del archivo, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            $partialDirectory = env('FILE_DIRECTORY');
            $partialDirectory .= '/tasks';
            $partialDirectory .= '/ciclo-'. $userInformationDirectory->ciclo;
            $partialDirectory .= '/grado-'. $userInformationDirectory->grado;
            $partialDirectory .= '/seccion-'. $userInformationDirectory->seccion;
            $partialDirectory .= '/curso-'. $userInformationDirectory->curso;

            // Privada si la app Flutter ya está apagada: la web la abre con un enlace que vence (ArchivosController)
            $visibility = ApagarAppAnterior::estaEncendido() ? 'private' : 'public';
            $uploadedFile = $fileUploadHandler->upload($partialDirectory, $file, $visibility);
    
            if(!$uploadedFile) {
                $this->statusCode = 404;
                $this->result = false;
                $this->message = 'Ha ocurrido un error al subir la tarea, inténtelo más tarde';
                $this->records = new stdClass();
                return;
            }

            $uploadedFilePath = $fileUploadHandler->uploadedFilePath();

            $assignedTask->mime = $file->getClientMimeType();
            $assignedTask->path = env('DO_SPACES_ENDPOINT_CDN') .'/'.$uploadedFilePath;
            $assignedTask->status = 2;
            $assignedTask->delivered_at = Carbon::now();
            $assignedTask->save();
    
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tarea subida con éxito';
            $this->records = $assignedTask;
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

    public function setScoreTaskWeb(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'student_id' => 'required|numeric',
                'task_id'  => 'required|numeric',
                'score' => 'required|numeric'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $user = Auth::user();
            $studentId = $request->input('student_id');
            $taskId = $request->input('task_id');
            $score = $request->input('score');

            if(is_null($user)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            if(!$user->isTeacher()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Este rol no puede calificar tareas';
                $this->records    = new stdClass();
                return;
            }

            $task = Task::where('id', $taskId)->first();
            $assignedTask = AssignedTask::where([
                ['user_id', '=', $studentId],
                ['task_id', '=', $taskId],
            ])
            ->first();

            if(is_null($task) || is_null($assignedTask)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La tarea no existe';
                $this->records    = new stdClass();
                return;
            }

            if($assignedTask->status == 3) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La tarea ya esta calificada';
                $this->records    = new stdClass();
                return;
            }

            if($score > $task->value) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'La calificación es mayor al valor máximo de la tarea';
                $this->records    = new stdClass();
                return;
            }

            $assignedTask->score = $score;
            $assignedTask->status = 3;
            $assignedTask->save();

            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'La tarea se ha calificado exitosamente';
            $this->records = $assignedTask;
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

    public function listOfStudentsByCourseWeb(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'task_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $user = Auth::user();

            if(is_null($user)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $taskId = $request->input('task_id');
            $task = Task::find($taskId);

            if(is_null($task) || empty($task)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el listado de alumnos asociados al curso';
                $this->records    = new stdClass();
                return;
            }

            $fichasActivas = $task->topic->courseUnit->teacherCourse->ciclogrado->fichasActivas;
            
            if(is_null($fichasActivas) || empty($fichasActivas)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el listado de alumnos asociados al curso';
                $this->records    = new stdClass();
                return;
            }

            $students = [];
            foreach ($fichasActivas as $ficha) {
                $student = new stdClass();
                
                $student->id = $ficha->estudiante->id;
                $student->first_name = $ficha->estudiante->first_name;
                $student->last_name = $ficha->estudiante->last_name;

                array_push($students, $student);
            }

            if(is_null($students) || empty($students)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el listado de alumnos asociados al curso';
                $this->records    = new stdClass();
                return;
            }
    
            $response = [
                $this->statusCode = 200,
                $this->result = true,
                $this->message = 'Listado de alumnos',
                $this->records = $students,
            ];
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
}
