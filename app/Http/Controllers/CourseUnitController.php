<?php

namespace App\Http\Controllers;

use App\CourseUnit;
use App\Ciclos as Cycle;
use App\CicloGrados as GradeCycle;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use stdClass;


class CourseUnitController extends Controller
{
    private $statusCode;
    private $result;
    private $message;
    private $records;

    /**
     * Index the grade cycles of the authenticated user
     */
    public function gradeCycleIndex()
    {
        $auth = $this->getMobileAuth()->id;
        $currentCycle = Cycle::where('ciclo', Carbon::now()->format('Y'))->first();
        $cycleGrades = GradeCycle::where('ciclo_id', $currentCycle->id)
            ->whereHas('docenteCursos', function ($query) use ($auth) {
                return $query->where('user_id', $auth);
            })->with('grado')->get();

        return $this->successResponse($cycleGrades);
    }

    /**
     * Show the specified grade cycle with the courses assigned
     */
    public function showGradeCycle(GradeCycle $gradeCycle)
    {
        $auth = $this->getMobileAuth();
        $gradeCycle = GradeCycle::with([
            'teacherCourses' => function ($query) use ($auth) {
                return $query->where('user_id', $auth->id)->with('curso', 'courseUnits');
            },
        ])->find($gradeCycle->id);

        return $this->successResponse($gradeCycle);
    }

    public function index()
    {
        try {
            $userAuth = Auth::guard('mobile')->user();
            $units = CourseUnit::whereHas('teacherCourse.docente', function($query) use ($userAuth) {
                $query->where('id', $userAuth->id);
            })
            ->with('teacherCourse.curso', 'teacherCourse.cicloGrado')
            ->get();

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Unidades';
            $this->records    = $units;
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
                'teacher_course_id' => 'required',
                'name'              => 'max:64',
                'description'       => 'max:255',
                'value'             => 'required|numeric',
                'percentage'        => 'required|numeric',
                'open'              => 'boolean'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parámetros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            if(!$userAuth->isTeacher()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Este rol no puede agregar unidades';
                $this->records    = new stdClass();
                return;
            }

            $unit = new CourseUnit($request->all());
            $savedUnit = $unit->save();

            if(!$savedUnit) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al guardar una unidad, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $unit = CourseUnit::with('teacherCourse.curso', 'teacherCourse.cicloGrado')
                ->find($unit->id);

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Unidad';
            $this->records    = $unit;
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
                'course_unit_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $courseUnitId = $request->input('course_unit_id');

            $userAuth = Auth::guard('mobile')->user();
            $user = User::find($userId);

            if(is_null($userAuth) || is_null($user) || ($userAuth->id != $user->id)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Usuario incorrecto';
                $this->records    = new stdClass();
                return;
            }

            $unit = CourseUnit::with([
                'teacherCourse.curso',
                'teacherCourse.cicloGrado',
                'topics.tasks',
                'topics.quizzes'
            ])
            ->find($courseUnitId);

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Unidad';
            $this->records    = $unit;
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

    /**
     * Show the specified resource with detailed student relations
     */
    public function students(CourseUnit $unit)
    {
        $courseUnits = CourseUnit::with([
            'teacherCourse.cicloGrado.fichasActivas.estudiante' => function ($query) {
                return $query->select('id', 'first_name', 'last_name', 'direccion');
            }
        ])->find($unit->id);

        return $this->successResponse($courseUnits);
    }

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
                'course_unit' => 'required|array',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $courseUnit  = new CourseUnit($request->input('course_unit'));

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
                $this->message    = 'Este rol no puede actualizar unidades';
                $this->records    = new stdClass();
                return;
            }

            $courseUnitToUpdate = CourseUnit::find($courseUnit->id);

            if(is_null($courseUnitToUpdate)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'El id de la unidad no existe';
                $this->records    = new stdClass();
                return;
            }

            $courseUnitToUpdate->teacher_course_id = $courseUnit->teacher_course_id; 
            $courseUnitToUpdate->name = $courseUnit->name; 
            $courseUnitToUpdate->description = $courseUnit->description; 
            $courseUnitToUpdate->value = $courseUnit->value; 
            $courseUnitToUpdate->percentage = $courseUnit->percentage; 
            $courseUnitToUpdate->open = $courseUnit->open; 
            $updatedCourseUnit = $courseUnitToUpdate->save();

            if(!$updatedCourseUnit) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al actualizar la unidad, inténtelo más tarde';
                $this->result     = new stdClass();
                return;
            }

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Unidad actualizada';
            $this->records    = $courseUnitToUpdate;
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
                'course_unit_id' => 'required|numeric',
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = new stdClass();
                return;
            }

            $userId = $request->input('user_id');
            $courseUnitId  = $request->input('course_unit_id');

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
                $this->message    = 'Este rol no puede eliminar unidades';
                $this->records    = new stdClass();
                return;
            }

            $courseUnit = CourseUnit::find($courseUnitId);

            if(is_null($courseUnit)) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar la unidad, inténtelo más tarde';
                $this->records    = new stdClass();
                return;
            }

            $deletedCourseUnit = $courseUnit->delete();

            if(!$deletedCourseUnit) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al eliminar la unidad, inténtelo más tarde';
                $this->result     = new stdClass();
                return;
            }

            $courseUnit->deleted_at = is_null($courseUnit->deleted_at) ? null : (string) $courseUnit->deleted_at;

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Unidad eliminada';
            $this->records    = $courseUnit;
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

    /**
     * Topics related
     *
     * Find and return all the topics related to this unit
     *
     * @param \App\CourseUnit $unit
     * @return \Illuminate\Http\Response
     **/
    public function topics(CourseUnit $unit)
    {
        return $this->successResponse($unit->topics);
    }
}
