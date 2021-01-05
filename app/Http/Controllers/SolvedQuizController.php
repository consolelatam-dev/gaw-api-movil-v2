<?php

namespace App\Http\Controllers;

use App\Http\Requests\SolvedQuizCommentaryRequest;
use App\Http\Requests\SolvedQuizRequest;
use App\SolvedQuiz;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class SolvedQuizController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SolvedQuizRequest $request)
    {
        return $this->successResponse(SolvedQuiz::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\SolvedQuiz  $solvedQuiz
     * @return \Illuminate\Http\Response
     */
    public function show(SolvedQuiz $solvedQuiz)
    {
        return $this->successResponse($solvedQuiz);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\SolvedQuiz  $solvedQuiz
     * @return \Illuminate\Http\Response
     */
    public function update(SolvedQuizRequest $request, SolvedQuiz $solvedQuiz)
    {
        return $this->conditionalResponse($solvedQuiz->update(
            $this->validated($request)
        ), $solvedQuiz, updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\SolvedQuiz  $solvedQuiz
     * @return \Illuminate\Http\Response
     */
    public function destroy(SolvedQuiz $solvedQuiz)
    {
        return $this->conditionalResponse($solvedQuiz->delete(), $solvedQuiz, deleteError);
    }

    /**
     * Set Commentary
     *
     * Set the commentary for the solved quiz
     *
     * @param \Illuminate\Http\Request
     * @param \App\SolvedQuiz $solvedQuiz The specified resource
     * @return \Illuminate\Http\Response
     **/
    public function setCommentary(SolvedQuizCommentaryRequest $request, SolvedQuiz $solvedQuiz)
    {
        return $this->conditionalResponse($solvedQuiz->update(
            $this->validated($request)
        ), $solvedQuiz, updateError);
    }
}
