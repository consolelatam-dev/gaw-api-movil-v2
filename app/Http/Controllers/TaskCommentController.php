<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskCommentRequest;
use App\Task;
use App\TaskComment;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

use const App\Traits\deleteError;

class TaskCommentController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TaskCommentRequest $request)
    {
        $stored = TaskComment::create(
            $this->validated($request)
        );

        return $this->successResponse(TaskComment::where('id', $stored->id)->with('user')->get()->first());
    }

    /**
     * Display the specified resource.
     *
     * @param  TaskComment  $taskComment
     * @return \Illuminate\Http\Response
     */
    public function show(TaskComment $taskComment)
    {
        return $this->successResponse($taskComment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  TaskComment  $taskComment
     * @return \Illuminate\Http\Response
     */
    public function destroy(TaskComment $taskComment)
    {
        return $this->conditionalResponse($taskComment->delete(), $taskComment, deleteError);
    }
}
