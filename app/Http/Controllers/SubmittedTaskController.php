<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmittedTaskRequest;
use App\Http\Requests\SubmittedTaskScoreRequest;
use App\SubmittedTask;
use App\Traits\CustomRequestables;

class SubmittedTaskController extends Controller
{
    use CustomRequestables;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SubmittedTaskRequest $request)
    {
        $validated = $this->validated($request, [
            'except' => 'file',
            'merge' => [
                'path' => $request->file('file')->store('tasks')
            ]
        ]);
        return response(SubmittedTask::create($validated));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\SubmittedTask  $submittedTask
     * @return \Illuminate\Http\Response
     */
    public function show(SubmittedTask $submittedTask)
    {
        return response($submittedTask);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\SubmittedTask  $submittedTask
     * @return \Illuminate\Http\Response
     */
    public function update(SubmittedTaskRequest $request, SubmittedTask $submittedTask)
    {
        return $submittedTask->update($this->validated($request))
            ? response($submittedTask)
            : abort(500, 'Not Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\SubmittedTask  $submittedTask
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubmittedTask $submittedTask)
    {
        return $submittedTask->delete()
            ? response('True')
            : abort(500, 'Not Destroyed');
    }

    /**
     * Score the specified submitted task
     *
     * Find and update the score of an submitted task
     *
     * @param SubmittedTask $submittedTask The specified resource
     * @return \Illuminate\Http\Response
     **/
    public function score(SubmittedTaskScoreRequest $request, SubmittedTask $submittedTask)
    {
        if ($request->score <= $submittedTask->task->value) {
            return $submittedTask->update($this->validated($request))
                ? response('true')
                : abort(500, 'false');
        } else {
            abort(400, 'Score is greater than value');
        }
    }
}
