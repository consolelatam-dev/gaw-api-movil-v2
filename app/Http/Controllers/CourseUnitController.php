<?php

namespace App\Http\Controllers;

use App\Traits\ResponseStandardization;
use App\Traits\CustomRequestables;
use App\Http\Requests\CourseUnitRequest;
use App\CourseUnit;
use Exception;
use Illuminate\Support\Facades\Auth;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class CourseUnitController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $auth = Auth::guard('mobile')->setToken(request('token'))->user();

        switch ($auth->role) {
            case 3:
                $units = CourseUnit::whereHas('teacherCourse.docente', function ($query) use ($auth) {
                    return $query->where('id', $auth->id);
                })->with('teacherCourse.curso')->get();
                break;
            case 5:
                $units = CourseUnit::where('open', true)
                    ->whereHas('topics.tasks.assigned', function ($query) use ($auth) {
                        return $query->where('user_id', $auth->id);
                    })->whereHas('topics.quizzes.assigned', function ($query) use ($auth) {
                        return $query->where('user_id', $auth->id);
                    })->with(
                        'topics.tasks.assigned',
                        'topics.quizzes.assigned',
                        'teacherCourse.ciclogrado',
                        'teacherCourse.docente'
                    )->get();

                break;
            default:
                throw new Exception('The role strategy is unimplemented');
                break;
        }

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
        return $this->successResponse(CourseUnit::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\CourseUnit  $courseUnit
     * @return \Illuminate\Http\Response
     */
    public function show(CourseUnit $courseUnit)
    {
        return $this->successResponse(CourseUnit::with(
            'topics',
            'topics.tasks.assigned',
            'topics.quizzes'
        )->find($courseUnit->id));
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
