<?php

namespace App\Http\Controllers;

use App\ClosedQuestion;
use App\Http\Requests\ClosedQuestionRequest;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class ClosedQuestionController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ClosedQuestionRequest $request)
    {
        return $this->successResponse(ClosedQuestion::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ClosedQuestion  $closedQuestion
     * @return \Illuminate\Http\Response
     */
    public function show(ClosedQuestion $closedQuestion)
    {
        return $this->successResponse($closedQuestion);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ClosedQuestion  $closedQuestion
     * @return \Illuminate\Http\Response
     */
    public function update(ClosedQuestionRequest $request, ClosedQuestion $closedQuestion)
    {
        return $this->conditionalResponse($closedQuestion->update(
            $this->validated($request)
        ), $closedQuestion, updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ClosedQuestion  $closedQuestion
     * @return \Illuminate\Http\Response
     */
    public function destroy(ClosedQuestion $closedQuestion)
    {
        return $this->conditionalResponse($closedQuestion->delete(), $closedQuestion, deleteError);
    }
}
