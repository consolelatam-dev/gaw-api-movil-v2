<?php

namespace App\Http\Controllers;

use App\Traits\ResponseStandardization;
use App\Traits\CustomRequestables;
use App\Http\Requests\CourseUnitRequest;
use App\CourseUnit;
use App\DocenteCursos;
use App\Ciclos as Cycle;
use App\CicloGrados as GradeCycle;
use App\DocenteCursos as TeacherCourse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class CourseUnitController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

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

    public function showGradeCycle(GradeCycle $gradeCycle)
    {
        $auth = $this->getMobileAuth()->id;

        $gradeCycle = GradeCycle::whereHas('teacherCourses', function ($query) use ($auth) {
            return $query->where('user_id', $auth);
        })->with('teacherCourses.curso', 'teacherCourses.courseUnits')->find($gradeCycle->id);

        return $this->successResponse($gradeCycle);
    }

    public function parents()
    {
        $auth = Auth::guard('mobile')->setToken(request('token'))->user();
        $teacherCourses = DocenteCursos::whereHas('docente', function ($query) use ($auth) {
            return $query->where('id', $auth->id);
        })->with('cicloGrado', 'curso')->get();

        return $this->successResponse($teacherCourses);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $auth = Auth::guard('mobile')->setToken(request('token'))->user();
        $units = CourseUnit::whereHas('teacherCourse.docente', function ($query) use ($auth) {
            return $query->where('id', $auth->id);
        })->with(
            'teacherCourse.curso',
            'teacherCourse.cicloGrado'
        )->get();

        return $this->successResponse($units);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CourseUnitRequest $request)
    {
        $created = CourseUnit::create(
            $this->validated($request)
        );

        return $this->successResponse(CourseUnit::with(
            'teacherCourse.curso',
            'teacherCourse.cicloGrado'
        )->find($created->id));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\CourseUnit  $courseUnit
     * @return \Illuminate\Http\Response
     */
    public function show(CourseUnit $courseUnit)
    {
        $courseUnits = CourseUnit::with([
            'teacherCourse.curso',
            'teacherCourse.cicloGrado',
            'topics.tasks',
            'topics.quizzes'
        ])->find($courseUnit->id);

        return $this->successResponse($courseUnits);
    }

    /**
     * Show the specified resource with detailed student relations
     */
    public function students(CourseUnit $courseUnit)
    {
        $courseUnits = CourseUnit::with([
            'teacherCourse.cicloGrado.fichasActivas.estudiante' => function ($query) {
                return $query->select('id', 'first_name', 'last_name', 'direccion');
            }
        ])->find($courseUnit->id);

        return $this->successResponse($courseUnits);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  CourseUnit  $courseUnit
     * @return \Illuminate\Http\Response
     */
    public function update(CourseUnitRequest $request, CourseUnit $courseUnit)
    {
        return $this->conditionalResponse(
            $courseUnit->update($this->validated($request)),
            $courseUnit,
            updateError
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  CourseUnit  $courseUnit
     * @return \Illuminate\Http\Response
     */
    public function destroy(CourseUnit $courseUnit)
    {
        return $this->conditionalResponse(
            $courseUnit->delete(),
            $courseUnit,
            deleteError
        );
    }

    /**
     * Topics related
     *
     * Find and return all the topics related to this courseUnit
     *
     * @param \App\CourseUnit $courseUnit
     * @return \Illuminate\Http\Response
     **/
    public function topics(CourseUnit $courseUnit)
    {
        return $this->successResponse($courseUnit->topics);
    }
}
