<?php

namespace App\Http\Controllers;

use App\Http\Requests\TopicRequest;
use App\Topic;
use App\Traits\CustomRequestables;
use App\Traits\ResponseStandardization;
use Illuminate\Support\Facades\Auth;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class TopicController extends Controller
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
        $topics = Topic::whereHas('courseUnit.teacherCourse.docente', function ($query) use ($auth) {
            return $query->where('id', $auth->id);
        })->with(
            'courseUnit.teacherCourse.cicloGrado'
        )->get();

        return $this->successResponse($topics);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TopicRequest $request)
    {
        return $this->successResponse(
            Topic::create($this->validated($request))
        );
    }

    /**
     * Display the specified resource.
     *
     * @param  Topic  $topic
     * @return \Illuminate\Http\Response
     */
    public function show(Topic $topic)
    {
        return $this->successResponse($topic);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Topic  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TopicRequest $request, Topic $topic)
    {
        return $this->conditionalResponse($topic->update(
            $this->validated($request)
        ), $topic, updateError);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Topic  $topic
     * @return \Illuminate\Http\Response
     */
    public function destroy(Topic $topic)
    {
        return $this->conditionalResponse($topic->delete(), $topic, deleteError);
    }

    /**
     * Related Tasks
     *
     * Find and return the topic related tasks
     *
     * @param \App\Topic $topic
     * @return \Illuminate\Http\Response
     **/
    public function tasks(Topic $topic)
    {
        return $this->successResponse($topic->tasks);
    }

    /**
     * Related Quizzes
     *
     * Find and return all the topic related quizzes
     *
     * @param \App\Topic $topic
     * @return \Illuminate\Http\Response
     **/
    public function quizzes(Topic $topic)
    {
        return $this->successResponse($topic->quizzes);
    }
}
