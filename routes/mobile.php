<?php

use App\Facades\RouteGeneratorFacade as RouteGenerator;
use App\MultiAnswerOption;
use App\MultiAnswerQuestion;
use App\Quiz;
use App\SubmittedTask;
use App\Task;
use App\TaskComment;
use App\Topic;
use App\Unit;
use Illuminate\Support\Facades\Route;

Route::post('login', 'AuthMobileController@login');
Route::post('logged', 'AuthMobileController@logged');

Route::group(['middleware' => 'mobile'], function () {
    RouteGenerator::mobileResource(Unit::class);
    RouteGenerator::mobileResource(Topic::class);
    RouteGenerator::mobileResource(Task::class, [
        'merge' => function () {
            Route::post('comments/{task}', 'TaskController@comments')->name('comments');
        }
    ]);
    RouteGenerator::mobileResource(TaskComment::class, [
        'except' => ['index'],
        'merge' => function () {
            Route::post('index/{task}', 'TaskCommentController@index')->name('index');
        },
    ]);
    RouteGenerator::mobileResource(SubmittedTask::class, [
        'except' => ['index'],
        'merge' => function () {
            Route::post('score/{submittedTask}', 'SubmittedTaskController@score')->name('score');
        }
    ]);
    RouteGenerator::mobileResource(Quiz::class);
    RouteGenerator::mobileResource(MultiAnswerQuestion::class);
    RouteGenerator::mobileResource(MultiAnswerOption::class);
});
