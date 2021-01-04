<?php

namespace App\Http\Controllers;

use App\Http\Requests\MultiAnswerOptionRequest;
use App\MultiAnswerOption;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class MultiAnswerOptionController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MultiAnswerOptionRequest $request)
    {
        return $this->successResponse(MultiAnswerOption::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\MultiAnswerOption  $multiAnswerOption
     * @return \Illuminate\Http\Response
     */
    public function show(MultiAnswerOption $multiAnswerOption)
    {
        return $this->successResponse($multiAnswerOption);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\MultiAnswerOption  $multiAnswerOption
     * @return \Illuminate\Http\Response
     */
    public function update(MultiAnswerOptionRequest $request, MultiAnswerOption $multiAnswerOption)
    {
        return $this->conditionalResponse($multiAnswerOption->update(
            $this->validated($request)
        ), $multiAnswerOption, updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\MultiAnswerOption  $multiAnswerOption
     * @return \Illuminate\Http\Response
     */
    public function destroy(MultiAnswerOption $multiAnswerOption)
    {
        return $this->conditionalResponse($multiAnswerOption->delete(), $multiAnswerOption, deleteError);
    }
}
