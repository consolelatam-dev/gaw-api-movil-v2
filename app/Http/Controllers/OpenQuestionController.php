<?php

namespace App\Http\Controllers;

use App\Http\Requests\OpenQuestionRequest;
use App\OpenQuestion;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class OpenQuestionController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(OpenQuestionRequest $request)
    {
        return $this->successResponse(OpenQuestion::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\OpenQuestion  $openQuestion
     * @return \Illuminate\Http\Response
     */
    public function show(OpenQuestion $openQuestion)
    {
        return $this->successResponse($openQuestion);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\OpenQuestion  $openQuestion
     * @return \Illuminate\Http\Response
     */
    public function update(OpenQuestionRequest $request, OpenQuestion $openQuestion)
    {
        return $this->conditionalResponse($openQuestion->update(
            $this->validated($request)
        ), $openQuestion, updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\OpenQuestion  $openQuestion
     * @return \Illuminate\Http\Response
     */
    public function destroy(OpenQuestion $openQuestion)
    {
        return $this->conditionalResponse($openQuestion->delete(), $openQuestion, deleteError);
    }
}
