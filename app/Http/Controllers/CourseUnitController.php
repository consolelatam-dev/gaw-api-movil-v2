<?php

namespace App\Http\Controllers;

use App\Traits\ResponseStandardization;
use App\Traits\CustomRequestables;
use App\Http\Requests\CourseUnitRequest;
use App\CourseUnit;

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
        return $this->successResponse(CourseUnit::where('open', true)->with(
            'topics',
            'teacherCourse.curso',
            'teacherCourse.docente'
        )->get());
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
        return $this->successResponse($courseUnit);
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
