<?php

namespace App\Http\Controllers;

use App\Http\Requests\MultiAnswerQuestionRequest;
use App\MultiAnswerOption;
use App\MultiAnswerQuestion;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class MultiAnswerQuestionController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MultiAnswerQuestionRequest $request)
    {
        $created = MultiAnswerQuestion::create(
            $this->validated($request)
        );

        $options = $request->options;
        if ($options == null) {
            $options = [];
        }

        $modelOptions = [];
        foreach ($options as $option) {
            $modelOptions[] = new MultiAnswerOption($option);
        }

        $created->options()->saveMany($modelOptions);
        return $this->successResponse(MultiAnswerQuestion::with('options')->find($created->id));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\MultiAnswerQuestion  $multiAnswerQuestion
     * @return \Illuminate\Http\Response
     */
    public function show(MultiAnswerQuestion $multiAnswerQuestion)
    {
        return $this->successResponse($multiAnswerQuestion);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\MultiAnswerQuestion  $multiAnswerQuestion
     * @return \Illuminate\Http\Response
     */
    public function update(MultiAnswerQuestionRequest $request, MultiAnswerQuestion $multiAnswerQuestion)
    {
        return $this->conditionalResponse($multiAnswerQuestion->update(
            $this->validated($request)
        ), $multiAnswerQuestion, updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\MultiAnswerQuestion  $multiAnswerQuestion
     * @return \Illuminate\Http\Response
     */
    public function destroy(MultiAnswerQuestion $multiAnswerQuestion)
    {
        return $this->conditionalResponse($multiAnswerQuestion->delete(), $multiAnswerQuestion, deleteError);
    }

    /**
     * Multi Answer Options
     *
     * Returns the options related for the specified answer
     *
     * @param \App\MultiAnswerQuestion $multiAnswerQuestion The specified resource
     * @return \Illuminate\Http\Response
     **/
    public function options(MultiAnswerQuestion $multiAnswerQuestion)
    {
        return $this->successResponse($multiAnswerQuestion->options);
    }
}
