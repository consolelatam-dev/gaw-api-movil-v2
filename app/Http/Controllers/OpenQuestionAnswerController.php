<?php

namespace App\Http\Controllers;

use App\Http\Requests\OpenQuestionAnswerRateRequest;
use App\Http\Requests\OpenQuestionAnswerRequest;
use App\OpenQuestionAnswer;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

use const App\Traits\updateError;

class OpenQuestionAnswerController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(OpenQuestionAnswerRequest $request)
    {
        $merge = empty($request->answer) ? ['score' => 0] : [];

        return $this->successResponse(OpenQuestionAnswer::create(
            $this->validated($request, ['merge' => $merge])
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\OpenQuestionAnswer  $openQuestionAnswer
     * @return \Illuminate\Http\Response
     */
    public function show(OpenQuestionAnswer $openQuestionAnswer)
    {
        return $this->successResponse($openQuestionAnswer);
    }

    /**
     * Update the specified resource
     */
    public function update(OpenQuestionAnswerRequest $request, OpenQuestionAnswer $openQuestionAnswer)
    {
        if ($openQuestionAnswer->update($this->validated($request))) {
            return response()->success($openQuestionAnswer);
        } else {
            return response()->error(updateError);
        }
    }

    /**
     * Rate Quiz
     *
     * Set the value of delegated parameters of the answer
     *
     * @param \Illuminate\Http\Request $request The request
     * @param \App\OpenQuestionAnswer $openQuestionAnswer The selected resource
     * @return \Illuminate\Http\Response
     **/
    public function rate(OpenQuestionAnswerRateRequest $request, OpenQuestionAnswer $openQuestionAnswer)
    {
        return $this->conditionalResponse($openQuestionAnswer->update(
            $this->validated($request)
        ), $openQuestionAnswer, updateError);
    }
}
