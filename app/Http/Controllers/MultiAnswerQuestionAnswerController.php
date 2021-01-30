<?php

namespace App\Http\Controllers;

use App\Http\Requests\MultiAnswerQuestionAnswerRequest;
use App\MultiAnswerQuestion;
use App\MultiAnswerQuestionAnswer;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;

class MultiAnswerQuestionAnswerController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MultiAnswerQuestionAnswerRequest $request)
    {
        $correctIdOptions = MultiAnswerQuestion::find($request['multi_answer_question_id'])
            ->options
            ->where('is_right', true)
            ->pluck('id')
            ->toArray();

        $wasCorrect = in_array($request['multi_answer_option_id'], $correctIdOptions);

        return $this->successResponse(MultiAnswerQuestionAnswer::create(
            $this->validated($request, [
                'merge' => [
                    'was_correct' => $wasCorrect
                ]
            ])
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\MultiAnswerQuestionAnswer  $multiAnswerQuestionAnswer
     * @return \Illuminate\Http\Response
     */
    public function show(MultiAnswerQuestionAnswer $multiAnswerQuestionAnswer)
    {
        return $this->successResponse($multiAnswerQuestionAnswer);
    }
}
