<?php

namespace App\Http\Controllers;

use App\CourseUnit;
use App\Topic;
use App\Movil\Nucleo\Planificacion\Textos;
use App\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use stdClass;

class TopicController extends Controller
{
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function index(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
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

            if($userAuth->isTeacher()) {
                $topics = DB::table('topics as t')
                    ->select('t.*')
                    ->join('course_units as cu', 'cu.id', '=', 't.course_unit_id')
                    ->join('docente_cursos as dc', 'dc.id', '=', 'cu.teacher_course_id')
                    ->where([
                        ['dc.user_id', '=', $userId],
                        ['dc.estado', '=', 1],
                        ['cu.id', '=', $courseUnitId],
                        ['cu.open', '=', 1],
                        ['t.deleted_at', '=', null]
                    ])
                    ->get();

                $topics = is_null($topics) ? [] : $topics;
            } else if($userAuth->isStudent()) {
                $topics = DB::table('topics as t')
                    ->select('t.*')
                    ->join('course_units as cu', 'cu.id', '=', 't.course_unit_id')
                    ->join('docente_cursos as dc', 'dc.id', '=', 'cu.teacher_course_id')
                    ->join('notas as n', 'n.docente_curso_id', '=', 'dc.id')
                    ->join('ficha_inscripciones as fi', 'fi.id', '=', 'n.ficha_inscripcion_id')
                    ->where([
                        ['fi.estudiante_id', '=', $userId],
                        ['cu.id', '=', $courseUnitId],
                        ['cu.open', '=', 1],
                        ['t.deleted_at', '=', null]
                    ])
                    ->get();
                $topics = is_null($topics) ? [] : $topics;
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Temas';
            $this->records    = $topics;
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

    public function store(Request $request)
    {
        try {
            $userAuth = Auth::guard('mobile')->user();

            if(is_null($userAuth)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass;
                return;
            }

            $validator = Validator::make($request->all(), [
                'course_unit_id' => 'required|numeric',
                'title'          => 'required|max:' . Textos::TITULO,
                'description'    => 'nullable|string|max:' . Textos::DESCRIPCION,
                'credits'        => 'required|numeric',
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
                $this->message    = 'Este rol no puede agregar temas';
                $this->records    = new stdClass();
                return;
            }

            $topic = new Topic($request->except(['id', 'created_at', 'updated_at', 'deleted_at']));
            $totalPointsTopicsPerCourseUnit = $this->getTotalPointsTopicsPerCourseUnit($topic->course_unit_id);
            $courseUnitTotalPoints = $this->getTotalPointsPerCourseUnit($topic->course_unit_id);

            if(is_null($topic) || is_null($totalPointsTopicsPerCourseUnit) || is_null($courseUnitTotalPoints)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al crear el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($topic->credits + $totalPointsTopicsPerCourseUnit) > $courseUnitTotalPoints) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más temas a esta unidad, supera el limite de creditos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $savedTopic = $topic->save();

            if(!$savedTopic) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al guardar el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            $topic = Topic::find($topic->id);
            
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tema agregado';
            $this->records = $topic;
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
                'topic_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $topicId = $request->input('topic_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $topic = Topic::select('topics.*')
                ->where('id', $topicId)
                ->get();

            if(is_null($topic) || $topic->isEmpty()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al obtener el tema';
                $this->records    = new stdClass();
                return;
            }

            $topic = $topic->first();

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tema';
            $this->records    = $topic;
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
                'topic' => 'required|array',
                'topic.title' => 'max:' . Textos::TITULO,
                'topic.description' => 'nullable|string|max:' . Textos::DESCRIPCION,
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $topic  = new Topic($request->input('topic'));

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
                $this->message    = 'Este rol no puede actualizar temas';
                $this->records    = new stdClass();
                return;
            }

            $topicToUpdate = Topic::find($topic->id);

            if(is_null($topicToUpdate)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'El id de la tarea no existe';
                $this->records    = new stdClass();
                return;
            }

            $beforeTopicValue = $topicToUpdate->credits;

            $topicToUpdate->course_unit_id = $topic->course_unit_id;
            $topicToUpdate->title = $topic->title;
            $topicToUpdate->description = $topic->description;
            $topicToUpdate->credits = $topic->credits;

            $totalPointsTopicsPerCourseUnit = $this->getTotalPointsTopicsPerCourseUnit($topic->course_unit_id) - $beforeTopicValue;
            $courseUnitTotalPoints = $this->getTotalPointsPerCourseUnit($topic->course_unit_id);

            if(is_null($totalPointsTopicsPerCourseUnit) || is_null($courseUnitTotalPoints)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($topicToUpdate->credits + $totalPointsTopicsPerCourseUnit) > $courseUnitTotalPoints) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más temas a esta unidad, supera el limite de puntos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $updatedTopic = $topicToUpdate->save();

            if(!$updatedTopic) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar el tema, inténtelo más tarde';
                $this->result     = new stdClass();
                return;
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tema actualizado';
            $this->records    = $topicToUpdate;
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
                'topic_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $topicId = $request->input('topic_id');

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
                $this->message    = 'Este rol no puede eliminar temas';
                $this->records    = new stdClass();
                return;
            }

            $topic = Topic::find($topicId);

            if(is_null($topic)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $deletedTopic = $topic->delete();
            
            if(!$deletedTopic) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $topic->created_at = (string) $topic->created_at;
            $topic->updated_at = (string) $topic->updated_at;
            $topic->deleted_at = is_null($topic->deleted_at) ? null : (string) $topic->deleted_at;

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tema eliminado';
            $this->records    = $topic;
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

    private function getTotalPointsTopicsPerCourseUnit($courseUnitId) {
        $total = DB::table('course_units as cu')
            ->select(DB::raw('SUM(t.credits) as total'))
            ->join('topics as t', 't.course_unit_id', '=', 'cu.id')
            ->where('cu.id', $courseUnitId)
            ->get()
            ->first()
            ->total;
        return is_null($total) ? 0 : $total;
    }

    private function getTotalPointsPerCourseUnit($courseUnitId) {
        $value = DB::table('course_units as cu')
            ->select('cu.value')
            ->where('cu.id', $courseUnitId)
            ->get()
            ->first()
            ->value;
        return is_null($value) ? 0 : $value;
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
            if($user->isTeacher()) {
                $topics = DB::table('topics as t')
                    ->select('t.*')
                    ->join('course_units as cu', 'cu.id', '=', 't.course_unit_id')
                    ->join('docente_cursos as dc', 'dc.id', '=', 'cu.teacher_course_id')
                    ->where([
                        ['dc.user_id', '=', $userId],
                        ['dc.estado', '=', 1],
                        ['cu.id', '=', $courseUnitId],
                        ['cu.open', '=', 1],
                        ['t.deleted_at', '=', null]
                    ])
                    ->get();

                $topics = is_null($topics) ? [] : $topics;
            } else if($user->isStudent()) {
                $topics = DB::table('topics as t')
                    ->select('t.*')
                    ->join('course_units as cu', 'cu.id', '=', 't.course_unit_id')
                    ->join('docente_cursos as dc', 'dc.id', '=', 'cu.teacher_course_id')
                    ->join('notas as n', 'n.docente_curso_id', '=', 'dc.id')
                    ->join('ficha_inscripciones as fi', 'fi.id', '=', 'n.ficha_inscripcion_id')
                    ->where([
                        ['fi.estudiante_id', '=', $userId],
                        ['cu.id', '=', $courseUnitId],
                        ['cu.open', '=', 1],
                        ['t.deleted_at', '=', null]
                    ])
                    ->get();
                $topics = is_null($topics) ? [] : $topics;
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Temas';
            $this->records    = $topics;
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

    public function storeWeb(Request $request)
    {
        try {
            $user = Auth::user();

            if(is_null($user)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass;
                return;
            }

            $validator = Validator::make($request->all(), [
                'course_unit_id' => 'required|numeric',
                'title'          => 'required|max:' . Textos::TITULO,
                'description'    => 'nullable|string|max:' . Textos::DESCRIPCION,
                'credits'        => 'required|numeric',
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
                $this->message    = 'Este rol no puede agregar temas';
                $this->records    = new stdClass();
                return;
            }

            $topic = new Topic($request->except(['id', 'created_at', 'updated_at', 'deleted_at']));
            $totalPointsTopicsPerCourseUnit = $this->getTotalPointsTopicsPerCourseUnit($topic->course_unit_id);
            $courseUnitTotalPoints = $this->getTotalPointsPerCourseUnit($topic->course_unit_id);

            if(is_null($topic) || is_null($totalPointsTopicsPerCourseUnit) || is_null($courseUnitTotalPoints)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al crear el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($topic->credits + $totalPointsTopicsPerCourseUnit) > $courseUnitTotalPoints) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más temas a esta unidad, supera el limite de creditos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $savedTopic = $topic->save();

            if(!$savedTopic) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al guardar el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            $topic = Topic::find($topic->id);
            
            $this->statusCode = 200;
            $this->result = true;
            $this->message = 'Tema agregado';
            $this->records = $topic;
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
                'topic' => 'required|array',
                'topic.title' => 'max:' . Textos::TITULO,
                'topic.description' => 'nullable|string|max:' . Textos::DESCRIPCION,
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $user = Auth::user();
            $topic  = new Topic($request->input('topic'));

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
                $this->message    = 'Este rol no puede actualizar temas';
                $this->records    = new stdClass();
                return;
            }

            $topicToUpdate = Topic::find($topic->id);

            if(is_null($topicToUpdate)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'El id de la tarea no existe';
                $this->records    = new stdClass();
                return;
            }

            $beforeTopicValue = $topicToUpdate->credits;

            $topicToUpdate->course_unit_id = $topic->course_unit_id;
            $topicToUpdate->title = $topic->title;
            $topicToUpdate->description = $topic->description;
            $topicToUpdate->credits = $topic->credits;

            $totalPointsTopicsPerCourseUnit = $this->getTotalPointsTopicsPerCourseUnit($topic->course_unit_id) - $beforeTopicValue;
            $courseUnitTotalPoints = $this->getTotalPointsPerCourseUnit($topic->course_unit_id);

            if(is_null($totalPointsTopicsPerCourseUnit) || is_null($courseUnitTotalPoints)) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar el tema, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }
            
            if(($topicToUpdate->credits + $totalPointsTopicsPerCourseUnit) > $courseUnitTotalPoints) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'No puedes agregar más temas a esta unidad, supera el limite de puntos permitidos';
                $this->records    = new stdClass();
                return;
            }

            $updatedTopic = $topicToUpdate->save();

            if(!$updatedTopic) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar el tema, inténtelo más tarde';
                $this->result     = new stdClass();
                return;
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Tema actualizado';
            $this->records    = $topicToUpdate;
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
