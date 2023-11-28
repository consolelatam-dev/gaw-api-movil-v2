<?php

namespace App\Http\Controllers;

use App\AssignedTask;
use App\Http\Requests\AssignedTaskUpdateRequest;
use App\User;
use App\Helpers\FileUploadHandler;
// use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use stdClass;

use const App\Traits\updateError;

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
        $userId = $request->input('user_id');
        $file = $request->file('file_upload');

        $fileUploadHandler = new FileUploadHandler();
        $uploadedFile = $fileUploadHandler->upload($file);

        if(!$uploadedFile) {
            $this->statusCode = 400;
            $this->result = false;
            $this->message = 'Ha ocurrido un error al subir la tarea, intentelo mas tarde';
            $this->records = new stdClass();
            return;
        }

        $this->statusCode = 200;
        $this->result = true;
        $this->message = 'Tarea subida con exito';
        $this->records = new stdClass();

        $response = [
            'result'  => $this->result,
            'message' => $this->message,
            'records' => $this->records,
        ];
        return response()->json($response, $this->statusCode);



        // return $this->conditionalResponse($assignedTask->update(
        //     $this->validated($request, [
        //         'except' => 'file',
        //         'merge' => [
        //             'path' => $request->file('file')->store('tasks'),
        //             'status' => 2,
        //             'delivered_at' => Carbon::now()
        //         ]
        //     ])
        // ), $assignedTask, updateError);
    }

    public function update(AssignedTaskUpdateRequest $request, AssignedTask $assignedTask)
    {
        dd('update');
        return $this->conditionalResponse(
            $assignedTask->update($this->validated($request)),
            $assignedTask,
            updateError
        );
    }

    public function download()
    {
        $fileUploadHandler = new FileUploadHandler();
        $download = $fileUploadHandler->download();

        if(!$download) {
            $this->statusCode = 400;
            $this->result = false;
            $this->message = 'Ha ocurrido un error al descargar la tarea, intentelo mas tarde';
            $this->records = new stdClass();
            return;
        }

        $this->statusCode = 200;
        $this->result = true;
        $this->message = 'Tarea descargada con exito';
        $this->records = $download;

        $response = [
            'result'  => $this->result,
            'message' => $this->message,
            'records' => $this->records,
        ];

        return response($download, $this->statusCode, [
            'Content-Type' => 'image/png'
        ]);
        
        // return $this->fileResponse(storage_path('app/' . $assignedTask->path));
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
        $fileName = $request->input('file_name');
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
}
