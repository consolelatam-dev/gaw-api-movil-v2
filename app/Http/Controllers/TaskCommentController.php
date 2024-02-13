<?php

namespace App\Http\Controllers;

use App\Task;
use App\TaskComment;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use stdClass;

class TaskCommentController extends Controller
{
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function index(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'task_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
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
                $this->records    = [];
                return;
            }

            $task = Task::find($taskId);

            if(is_null($task)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener comentarios, inténtelo más tarde';
                $this->records    = [];
                return;
            }

            $commentsWithUser = $task->comments()->with('user')->get();

            $comments = [];
            foreach ($commentsWithUser as $c) {
                $comment = [
                    'id'         => $c->id,
                    'task_id'    => $c->task_id,
                    'user_id'    => $c->user_id,
                    'content'    => $c->content,
                    'created_at' => (string) $c->created_at,
                    'nombre'     => $c->user->first_name . ' ' . $c->user->last_name,
                ];

                array_push($comments, $comment);
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Comentarios';
            $this->records    = $comments;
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
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $validator = Validator::make($request->all(), [
                'task_id' => 'numeric|required',
                'user_id' => 'numeric|required',
                'content' => 'required',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $taskComment = new TaskComment($request->all());
            $savedTaskComment = $taskComment->save();

            if(!$savedTaskComment) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al guardar comentario, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $comment = TaskComment::whereId($taskComment->id)
                ->with('user')
                ->get()
                ->first();
            
            $comment = [
                'id'         => $comment->id,
                'task_id'    => $comment->task_id,
                'user_id'    => $comment->user_id,
                'content'    => $comment->content,
                'created_at' => (string) $comment->created_at,
                'nombre'     => $comment->user->first_name . ' ' . $comment->user->last_name,
            ];

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Comentario guardado';
            $this->records    = $comment;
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
                'comment_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $commentId = $request->input('comment_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $comment = TaskComment::find($commentId);

            if(is_null($comment)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el comentario';
                $this->records    = new stdClass();
                return;
            }

            $comment = [
                'id'         => $comment->id,
                'task_id'    => $comment->task_id,
                'user_id'    => $comment->user_id,
                'content'    => $comment->content,
                'created_at' => (string) $comment->created_at,
                'nombre'     => $comment->user->first_name . ' ' . $comment->user->last_name,
            ];

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Comentario';
            $this->records    = $comment;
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

    public function delete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'comment_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $commentId = $request->input('comment_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $comment = TaskComment::find($commentId);

            if(is_null($comment)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar el comentario';
                $this->records    = new stdClass();
                return;
            }

            $deletedComment = $comment->delete();

            if(!$deletedComment) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar el comentario';
                $this->records    = new stdClass();
                return;
            }

            $comment->deleted_at = is_null($comment->deleted_at) ? null : (string) $comment->deleted_at;

            $comment = [
                'id'         => $comment->id,
                'task_id'    => $comment->task_id,
                'user_id'    => $comment->user_id,
                'content'    => $comment->content,
                'created_at' => (string) $comment->created_at,
                'nombre'     => $comment->user->first_name . ' ' . $comment->user->last_name,
            ];

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Comentario eliminado';
            $this->records    = $comment;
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

    // METODOS DE LA PARTE MOVIL UTILIZADOS POR LA WEB
    public function indexWeb(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'task_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $taskId = $request->input('task_id');
            $user = Auth::user();

            if(is_null($user)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = [];
                return;
            }

            
            $task = Task::find($taskId);

            if(is_null($task)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener comentarios, inténtelo más tarde';
                $this->records    = [];
                return;
            }

            $commentsWithUser = $task->comments()->with('user')->get();

            $comments = [];
            foreach ($commentsWithUser as $c) {
                $comment = [
                    'id'         => $c->id,
                    'task_id'    => $c->task_id,
                    'user_id'    => $c->user_id,
                    'content'    => $c->content,
                    'created_at' => (string) $c->created_at,
                    'nombre'     => $c->user->first_name . ' ' . $c->user->last_name,
                ];

                array_push($comments, $comment);
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Comentarios';
            $this->records    = $comments;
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
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $validator = Validator::make($request->all(), [
                'task_id' => 'numeric|required',
                'content' => 'required',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $taskComment = new TaskComment([
                'user_id' => $user->id,
                'task_id' => $request->input('task_id'),
                'content' => $request->input('content'),
            ]);
            $savedTaskComment = $taskComment->save();

            if(!$savedTaskComment) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al guardar comentario, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $comment = TaskComment::whereId($taskComment->id)
                ->with('user')
                ->get()
                ->first();
            
            $comment = [
                'id'         => $comment->id,
                'task_id'    => $comment->task_id,
                'user_id'    => $comment->user_id,
                'content'    => $comment->content,
                'created_at' => (string) $comment->created_at,
                'nombre'     => $comment->user->first_name . ' ' . $comment->user->last_name,
            ];

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Comentario guardado';
            $this->records    = $comment;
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
