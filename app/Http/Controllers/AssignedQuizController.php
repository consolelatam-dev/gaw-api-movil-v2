<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignedQuizCommentaryRequest;
use App\Http\Requests\AssignedQuizRequest;
use App\Http\Requests\AssignedQuizStatusRequest;
use App\AssignedQuiz;
use App\CourseUnit;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class AssignedQuizController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    public $relations = [
        'openQuestionAnswers',
        'closedQuestionAnswers',
        'multiAnswerQuestionAnswers',
        'quiz.openQuestions',
        'quiz.closedQuestions',
        'quiz.multiAnswerQuestions.options'
    ];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $auth = Auth::guard('mobile')->user();
        $query = $auth->assignedQuizzes()->whereHas('quiz.topic.courseUnit', function ($query) {
            return $query->where('open', true);
        })->with('quiz.topic.courseUnit')->get();
        return $this->successResponse($query);
    }

    /**
     * Deliver resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deliver(AssignedQuizRequest $request, AssignedQuiz $assignedQuiz)
    {
        return $this->conditionalResponse($assignedQuiz->update(
            $this->validated($request, [
                'merge' => [
                    'status' => 2, // Delivered
                    'delivered_at' => Carbon::now()
                ]
            ])
        ), AssignedQuiz::with($this->relations)->find($assignedQuiz->id), updateError);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\AssignedQuiz  $assignedQuiz
     * @return \Illuminate\Http\Response
     */
    public function show(AssignedQuiz $assignedQuiz)
    {
        return $this->successResponse(
            AssignedQuiz::with(
                'openQuestionAnswers.openQuestion',
                'closedQuestionAnswers',
                'multiAnswerQuestionAnswers',
                'quiz.openQuestions',
                'quiz.closedQuestions',
                'quiz.multiAnswerQuestions.options'
            )->find($assignedQuiz->id)
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\AssignedQuiz  $assignedQuiz
     * @return \Illuminate\Http\Response
     */
    public function update(AssignedQuizStatusRequest $request, AssignedQuiz $assignedQuiz)
    {
        return $this->conditionalResponse($assignedQuiz->update(
            $this->validated($request)
        ), AssignedQuiz::with($this->relations)->find($assignedQuiz->id), updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\AssignedQuiz  $assignedQuiz
     * @return \Illuminate\Http\Response
     */
    public function destroy(AssignedQuiz $assignedQuiz)
    {
        return $this->conditionalResponse($assignedQuiz->delete(), $assignedQuiz, deleteError);
    }

    /**
     * Set Commentary
     *
     * Set the commentary for the assigned quiz
     *
     * @param \Illuminate\Http\Request
     * @param \App\AssignedQuiz $assignedQuiz The specified resource
     * @return \Illuminate\Http\Response
     **/
    public function setCommentary(AssignedQuizCommentaryRequest $request, AssignedQuiz $assignedQuiz)
    {
        return $this->conditionalResponse($assignedQuiz->update(
            $this->validated($request)
        ), $assignedQuiz, updateError);
    }
}
