<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuizRequest;
use App\Quiz;
use App\Traits\CustomRequestables;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    use CustomRequestables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(Quiz::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(QuizRequest $request)
    {
        return response(Quiz::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function show(Quiz $quiz)
    {
        return response($quiz);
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
        return $quiz->update($this->validated($request))
            ? $quiz
            : abort(500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function destroy(Quiz $quiz)
    {
        return $quiz->delete()
            ? response()->json(['deleted' => true])
            : abort(500);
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
        return response($quiz->multiAnswerQuestions);
    }
}
