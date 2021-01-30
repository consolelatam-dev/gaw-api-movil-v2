<?php

namespace App\Http\Controllers;

use App\ClosedQuestion;
use App\ClosedQuestionAnswer;
use App\Http\Requests\ClosedQuestionAnswerRequest;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

class ClosedQuestionAnswerController extends Controller
{
    use ResponseStandardization;
    use CustomRequestables;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ClosedQuestionAnswerRequest $request)
    {
        $wasCorrect = ClosedQuestion::find($request->closed_question_id)
            ->correct_answer == $request['answer'];

        $toStore = $this->validated($request, [
            'merge' => [
                'was_correct' => $wasCorrect
            ]
        ]);

        return $this->successResponse(ClosedQuestionAnswer::create($toStore));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ClosedQuestionAnswer  $closedQuestionAnswer
     * @return \Illuminate\Http\Response
     */
    public function show(ClosedQuestionAnswer $closedQuestionAnswer)
    {
        return $this->successResponse($closedQuestionAnswer);
    }
}
