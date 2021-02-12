<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmittedTaskRequest;
use App\Http\Requests\SubmittedTaskScoreRequest;
use App\Http\Requests\SubmittedTaskStatusRequest;
use App\SubmittedTask;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use const App\Traits\updateError;

class SubmittedTaskController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $submittedTasks = Auth::guard('mobile')->user()->submittedTasks();
        $activeTasks = $submittedTasks->with('task')->whereHas('task.topic.unit', function ($query) {
            return $query->where('open', true);
        })->get();
        return $this->successResponse($activeTasks);
    }

    /**
     * Deliver a newly created resource in storage.
     * Equivalent to Store Method
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deliver(SubmittedTaskRequest $request, SubmittedTask $submittedTask)
    {
        return $this->conditionalResponse($submittedTask->update(
            $this->validated($request, [
                'except' => 'file',
                'merge' => [
                    'path' => $request->file('file')->store('tasks'),
                    'status' => 2,
                    'delivered_at' => Carbon::now()
                ]
            ])
        ), $submittedTask, updateError);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\SubmittedTask  $submittedTask
     * @return \Illuminate\Http\Response
     */
    public function show(SubmittedTask $submittedTask)
    {
        return $this->successResponse(
            $submittedTask
                ->with('task.comments.user')
                ->where('id', $submittedTask->id)
                ->get()
                ->first()
        );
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
                $this->validated($request, [
                    'merge' => [
                        'status' => 3
                    ]
                ])
            ), $submittedTask, updateError);
        } else {
            return $this->errorResponse('Score is greater than value', 400);
        }
    }

    /**
     * Set status
     *
     * Set the status to the specified resource
     *
     * @param \Illuminate\Http\Request $request HTTP Request
     * @param \App\SubmittedTask $submittedTask Specified Resource
     * @return \Illuminate\Http\Response
     **/
    public function setStatus(SubmittedTaskStatusRequest $request, SubmittedTask $submittedTask)
    {
        return $this->conditionalResponse($submittedTask->update(
            $this->validated($request)
        ), $submittedTask, updateError);
    }
}
