<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskCommentRequest;
use App\Task;
use App\TaskComment;
use App\Traits\CustomRequestables;
use Illuminate\Http\Request;

class TaskCommentController extends Controller
{
    use CustomRequestables;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TaskCommentRequest $request)
    {
        return response(TaskComment::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  TaskComment  $taskComment
     * @return \Illuminate\Http\Response
     */
    public function show(TaskComment $taskComment)
    {
        return response($taskComment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  TaskComment  $taskComment
     * @return \Illuminate\Http\Response
     */
    public function destroy(TaskComment $taskComment)
    {
        return $taskComment->delete()
            ? response()->json(['deleted' => true])
            : abort(500);
    }
}
