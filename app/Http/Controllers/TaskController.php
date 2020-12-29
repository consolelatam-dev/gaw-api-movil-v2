<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Task;
use App\Traits\CustomRequestables;

class TaskController extends Controller
{
    use CustomRequestables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(Task::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TaskRequest $request)
    {
        return response(
            Task::create(
                $this->validated(
                    $request
                )
            )
        );
    }

    /**
     * Display the specified resource.
     *
     * @param  Task  $task
     * @return \Illuminate\Http\Response
     */
    public function show(Task $task)
    {
        return response($task);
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
        return $task->update($this->validated($request))
            ? response($task)
            : abort(500, 'Not Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Task  $task
     * @return \Illuminate\Http\Response
     */
    public function destroy(Task $task)
    {
        return $task->delete()
            ? response('true')
            : abort(500, 'Not Destroyed');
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
        return response($task->comments);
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
        return response($task->submitted);
    }
}
