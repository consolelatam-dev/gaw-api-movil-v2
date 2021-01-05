<?php

namespace App\Http\Controllers;

use App\Http\Requests\MultiAnswerQuestionAnswerRequest;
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
        return $this->successResponse(MultiAnswerQuestionAnswer::create(
            $this->validated($request)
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
