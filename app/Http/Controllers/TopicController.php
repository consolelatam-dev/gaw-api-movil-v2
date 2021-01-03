<?php

namespace App\Http\Controllers;

use App\Http\Requests\TopicRequest;
use App\Topic;
use App\Traits\CustomRequestables;

class TopicController extends Controller
{
    use CustomRequestables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(Topic::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TopicRequest $request)
    {
        return response(
            Topic::create(
                $this->validated($request)
            )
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
        return response($topic);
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
        return $topic->update($this->validated($request))
            ? response($topic)
            : abort(500, 'Not Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Topic  $topic
     * @return \Illuminate\Http\Response
     */
    public function destroy(Topic $topic)
    {
        return $topic->delete()
            ? response()->json(['deleted' => true])
            : abort(500, 'Not Destroyed');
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
        return response($topic->tasks);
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
        return response($topic->quizzes);
    }
}
