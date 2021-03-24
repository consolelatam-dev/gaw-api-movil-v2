<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\AssignedTask;
use App\Task;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Support\Facades\Auth;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class TaskController extends Controller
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
        $auth = Auth::guard('mobile')->setToken(request('token'))->user();

        $tasks = Task::whereHas('topic.courseUnit.teacherCourse.docente', function ($query) use ($auth) {
            return $query->where('id', $auth->id);
        })->orderBy('created_at', 'desc')->get();

        return $this->successResponse($tasks);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TaskRequest $request)
    {
        $task = Task::create($this->validated($request));
        $childs = $task->topic->courseUnit->teacherCourse->ciclogrado->fichasActivas;
        foreach ($childs as $file) {
            AssignedTask::create([
                'task_id' => $task->id,
                'user_id' => $file->estudiante->id,
            ]);
        }
        return $this->successResponse($task);
    }

    /**
     * Display the specified resource.
     *
     * @param  Task  $task
     * @return \Illuminate\Http\Response
     */
    public function show(Task $task)
    {
        return $this->successResponse(Task::with('assigned.task', 'assigned.user', 'comments.user', 'topic')->find($task->id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Task  $task
     * @return \Illuminate\Http\Response
     */
    public function update(TaskRequest $request, Task $task)
    {
        return $this->conditionalResponse($task->update(
            $this->validated($request)
        ), Task::with('topic')->find($task->id), updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Task  $task
     * @return \Illuminate\Http\Response
     */
    public function destroy(Task $task)
    {
        return $this->conditionalResponse($task->delete(), $task, deleteError);
    }

    /**
     * Display the task comments
     *
     * Find and return all the task comments references
     *
     * @param Task $task
     * @return \Illuminate\Http\Response
     **/
    public function comments(Task $task)
    {
        return $this->successResponse($task->comments()->with('user')->get());
    }

    /**
     * Display the task responses
     *
     * Find and return all the assigned tasks responsed
     *
     * @param Task $task Task for find
     * @return \Illuminate\Http\Response
     **/
    public function assigned(Task $task)
    {
        return $this->successResponse($task->assigned);
    }
}
