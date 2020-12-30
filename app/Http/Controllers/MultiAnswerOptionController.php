<?php

namespace App\Http\Controllers;

use App\Http\Requests\MultiAnswerOptionRequest;
use App\MultiAnswerOption;
use App\Traits\CustomRequestables;
use Illuminate\Http\Request;

class MultiAnswerOptionController extends Controller
{
    use CustomRequestables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(MultiAnswerOption::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MultiAnswerOptionRequest $request)
    {
        return response(MultiAnswerOption::create(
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
        return response($multiAnswerOption);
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
        return $multiAnswerOption->update($this->validated($request))
            ? response($multiAnswerOption)
            : abort(500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\MultiAnswerOption  $multiAnswerOption
     * @return \Illuminate\Http\Response
     */
    public function destroy(MultiAnswerOption $multiAnswerOption)
    {
        return $multiAnswerOption->delete()
            ? response()->json(['deleted' => true])
            : abort(500);
    }
}
