<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmittedTaskRequest;
use App\Http\Requests\SubmittedTaskScoreRequest;
use App\SubmittedTask;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;

use const App\Traits\updateError;

class SubmittedTaskController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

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
        return $this->successResponse(SubmittedTask::create($validated));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\SubmittedTask  $submittedTask
     * @return \Illuminate\Http\Response
     */
    public function show(SubmittedTask $submittedTask)
    {
        return $this->successResponse($submittedTask);
    }

    /**
     * Score the specified submitted task
     *
     * Find and update the score of an submitted task
     *
     * @param  \Illuminate\Http\Request  $request
     * @param SubmittedTask $submittedTask The specified resource
     * @return \Illuminate\Http\Response
     **/
    public function setScore(SubmittedTaskScoreRequest $request, SubmittedTask $submittedTask)
    {
        if ($request->score <= $submittedTask->task->value) {
            return $this->conditionalResponse($submittedTask->update(
                $this->validated($request)
            ), $submittedTask, updateError);
        } else {
            return $this->errorResponse('Score is greater than value', 400);
        }
    }
}
