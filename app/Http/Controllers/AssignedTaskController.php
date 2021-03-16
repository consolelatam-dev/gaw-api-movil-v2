<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignedTaskRequest;
use App\Http\Requests\AssignedTaskScoreRequest;
use App\Http\Requests\AssignedTaskStatusRequest;
use App\AssignedTask;
use App\CourseUnit;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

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
        $auth = Auth::guard('mobile')->user();
        $assigned = $auth->assignedTasks()->whereHas('task.topic.courseUnit', function ($query) {
            return $query->where('open', true);
        })->with('task.topic.courseUnit')->get();

        return $this->successResponse($assigned);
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
        return $this->successResponse(AssignedTask::with('task.comments.user')->find($assignedTask->id));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  AssignedTask  $assignedTask
     * @return \Illuminate\Http\Response
     */
    public function update(AssignedTaskStatusRequest $request, AssignedTask $assignedTask)
    {
        return $this->conditionalResponse(
            $assignedTask->update($this->validated($request)),
            $assignedTask,
            updateError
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

    public function download(AssignedTask $assignedTask)
    {
        return response()->file(storage_path('app\\' . $assignedTask->path));
    }
}
