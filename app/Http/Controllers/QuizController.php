<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuizRequest;
use App\Quiz;
use App\AssignedQuiz;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Support\Facades\Auth;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class QuizController extends Controller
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
        $quizzes = Quiz::whereHas('topic.courseUnit.teacherCourse.docente', function ($query) use ($auth) {
            return $query->where('id', $auth->id);
        })->orderBy('created_at', 'desc')->get();

        return $this->successResponse($quizzes);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(QuizRequest $request)
    {
        $quiz = Quiz::create($this->validated($request));
        $childs = $quiz->topic->courseUnit->teacherCourse->ciclogrado->fichasActivas;
        foreach ($childs as $file) {
            AssignedQuiz::create([
                'user_id' => $file->estudiante->id,
                'quiz_id' => $quiz->id
            ]);
        }
        return $this->successResponse($quiz);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function show(Quiz $quiz)
    {
        return $this->successResponse($quiz->with(
            'multiAnswerQuestions.options',
            'openQuestions.answers',
            'closedQuestions',
            'topic.courseUnit.topics',
            'topic.courseUnit.teacherCourse.curso'
        )->with(['assigned.user' => function($query) {
            return $query->select('id', 'first_name', 'last_name', 'direccion');
        }])->where('id', $quiz->id)->get()->first());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function update(QuizRequest $request, Quiz $quiz)
    {
        return $this->conditionalResponse($quiz->update(
            $this->validated($request)
        ), $quiz, updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function destroy(Quiz $quiz)
    {
        return $this->conditionalResponse($quiz->delete(), $quiz, deleteError);
    }

    /**
     * Multi Answer Questions List
     *
     * Finid and return all multi answer questions related
     *
     * @param \App\Quiz $quiz Quiz to find
     * @return \Illuminate\Http\Response
     **/
    public function multiAnswerQuestions(Quiz $quiz)
    {
        return $this->successResponse($quiz->multiAnswerQuestions);
    }

    /**
     * Open Questions List
     *
     * Find and return all the open questions related
     *
     * @param \App\Quiz $quiz Specified resource
     * @return \Illuminate\Http\Response
     **/
    public function openQuestions(Quiz $quiz)
    {
        return $this->successResponse($quiz->openQuestions);
    }

    /**
     * Closed Questions List
     *
     * Find and return all the closed questions related
     *
     * @param \App\Quiz $quiz Specified resource
     * @return \Illuminate\Http\Response
     **/
    public function closedQuestions(Quiz $quiz)
    {
        return $this->successResponse($quiz->closedQuestions);
    }
}
