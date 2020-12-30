<?php

namespace App\Http\Controllers;

use App\Http\Requests\MultiAnswerQuestionRequest;
use App\MultiAnswerQuestion;
use App\Traits\CustomRequestables;
use Illuminate\Http\Request;

class MultiAnswerQuestionController extends Controller
{
    use CustomRequestables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(MultiAnswerQuestion::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MultiAnswerQuestionRequest $request)
    {
        return response(MultiAnswerQuestion::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\MultiAnswerQuestion  $multiAnswerQuestion
     * @return \Illuminate\Http\Response
     */
    public function show(MultiAnswerQuestion $multiAnswerQuestion)
    {
        return response($multiAnswerQuestion);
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
        return $multiAnswerQuestion->update($this->validated($request))
            ? response($multiAnswerQuestion)
            : abort(500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\MultiAnswerQuestion  $multiAnswerQuestion
     * @return \Illuminate\Http\Response
     */
    public function destroy(MultiAnswerQuestion $multiAnswerQuestion)
    {
        return $multiAnswerQuestion->delete()
            ? response(['deleted' => true])
            : abort(500);
    }
}
