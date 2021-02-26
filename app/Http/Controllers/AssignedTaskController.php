<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignedTaskRequest;
use App\Http\Requests\AssignedTaskScoreRequest;
use App\Http\Requests\AssignedTaskStatusRequest;
use App\AssignedTask;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use const App\Traits\updateError;

class AssignedTaskController extends Controller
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
        $assignedTasks = Auth::guard('mobile')->user()->assignedTasks();
        $activeTasks = $assignedTasks->with('task')->whereHas('task.topic.courseUnit', function ($query) {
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
    public function deliver(AssignedTaskRequest $request, AssignedTask $assignedTask)
    {
        return $this->conditionalResponse($assignedTask->update(
            $this->validated($request, [
                'except' => 'file',
                'merge' => [
                    'path' => $request->file('file')->store('tasks'),
                    'status' => 2,
                    'delivered_at' => Carbon::now()
                ]
            ])
        ), $assignedTask, updateError);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\AssignedTask  $assignedTask
     * @return \Illuminate\Http\Response
     */
    public function show(AssignedTask $assignedTask)
    {
        return $this->successResponse(
            $assignedTask
                ->with('task.comments.user')
                ->where('id', $assignedTask->id)
                ->get()
                ->first()
        );
    }

    /**
     * Score the specified assigned task
     *
     * Find and update the score of an assigned task
     *
     * @param  \Illuminate\Http\Request  $request
     * @param AssignedTask $assignedTask The specified resource
     * @return \Illuminate\Http\Response
     **/
    public function setScore(AssignedTaskScoreRequest $request, AssignedTask $assignedTask)
    {
        if ($request->score <= $assignedTask->task->value) {
            return $this->conditionalResponse($assignedTask->update(
                $this->validated($request, [
                    'merge' => [
                        'status' => 3
                    ]
                ])
            ), $assignedTask, updateError);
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
     * @param \App\AssignedTask $assignedTask Specified Resource
     * @return \Illuminate\Http\Response
     **/
    public function setStatus(AssignedTaskStatusRequest $request, AssignedTask $assignedTask)
    {
        return $this->conditionalResponse($assignedTask->update(
            $this->validated($request)
        ), $assignedTask, updateError);
    }
}
