<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\SubmittedTask;
use App\Task;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;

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
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TaskRequest $request)
    {
        try {
            $task = Task::create($this->validated($request));
            $childs = $task->topic->unit->teacherCourse->ciclogrado->fichasActivas;
            foreach ($childs as $file) {
                SubmittedTask::create([
                    'task_id' => $task->id,
                    'user_id' => $file->estudiante->id,
                ]);
            }
            return $this->successResponse($task);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  Task  $task
     * @return \Illuminate\Http\Response
     */
    public function show(Task $task)
    {
        return $this->successResponse($task);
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
        ), $task, updateError);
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
        return $this->successResponse($task->comments);
    }

    /**
     * Display the task responses
     *
     * Find and return all the submitted tasks responsed
     *
     * @param Task $task Task for find
     * @return \Illuminate\Http\Response
     **/
    public function submitted(Task $task)
    {
        return $this->successResponse($task->submitted);
    }
}
