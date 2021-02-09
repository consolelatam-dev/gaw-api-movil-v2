<?php

namespace App\Http\Controllers;

use App\Http\Requests\SolvedQuizCommentaryRequest;
use App\Http\Requests\SolvedQuizRequest;
use App\Http\Requests\SolvedQuizStatusRequest;
use App\SolvedQuiz;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class SolvedQuizController extends Controller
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
        $solvedQuizzes = Auth::guard('mobile')->user()->solvedQuizzes();
        $activeQuizzes = $solvedQuizzes->with('quiz')->whereHas('quiz.topic.unit', function ($query) {
            return $query->where('open', true);
        })->get();

        return $this->successResponse($activeQuizzes);
    }

    /**
     * Deliver resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deliver(SolvedQuizRequest $request, SolvedQuiz $solvedQuiz)
    {
        return $this->conditionalResponse($solvedQuiz->update(
            $this->validated($request, [
                'merge' => [
                    'status' => 2, // Delivered
                    'delivered_at' => Carbon::now()
                ]
            ])
        ), $solvedQuiz, updateError);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\SolvedQuiz  $solvedQuiz
     * @return \Illuminate\Http\Response
     */
    public function show(SolvedQuiz $solvedQuiz)
    {
        return $this->successResponse($solvedQuiz->with(
            'quiz.multiAnswerQuestions.options',
            'quiz.openQuestions',
            'quiz.closedQuestions',
            'openQuestionAnswers',
            'closedQuestionAnswers',
            'multiAnswerQuestionAnswers',
            'multiAnswerQuestionAnswers'
        )->where('id', $solvedQuiz->id)->get()->first());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\SolvedQuiz  $solvedQuiz
     * @return \Illuminate\Http\Response
     */
    public function update(SolvedQuizStatusRequest $request, SolvedQuiz $solvedQuiz)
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
