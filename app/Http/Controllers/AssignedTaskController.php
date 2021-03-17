<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignedTaskRequest;
use App\AssignedTask;
use App\Http\Requests\AssignedTaskUpdateRequest;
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
    public function update(AssignedTaskUpdateRequest $request, AssignedTask $assignedTask)
    {
        return $this->conditionalResponse(
            $assignedTask->update($this->validated($request)),
            $assignedTask,
            updateError
        );
    }

    public function download(AssignedTask $assignedTask)
    {
        return $this->fileResponse(storage_path('app\\' . $assignedTask->path));
    }
}
