<?php

use App\Facades\RouteGeneratorFacade as RouteGenerator;
use App\Http\Controllers\MultiAnswerOptionController;
use App\Http\Controllers\MultiAnswerQuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SubmittedTaskController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

Route::post('login', 'AuthMobileController@login');
Route::post('logged', 'AuthMobileController@logged');

Route::group(['middleware' => 'mobile'], function () {
    RouteGenerator::mobileResource(UnitController::class, 'unit', 'units');
    RouteGenerator::mobileResource(TopicController::class, 'topic', 'topics');
    RouteGenerator::mobileResource(TaskController::class, 'task', 'tasks', [
        'append' => function () {
            Route::post('comments/{task}', 'TaskController@comments')->name('comments');
        }
    ]);
    RouteGenerator::mobileResource(TaskCommentController::class, 'taskComment', 'taskComments', [
        'except' => ['index'],
        'append' => function () {
            Route::post('index/{task}', 'TaskCommentController@index')->name('index');
        },
    ]);
    RouteGenerator::mobileResource(SubmittedTaskController::class, 'submittedTask', 'submittedTasks', [
        'except' => ['index'],
        'append' => function () {
            Route::post('score/{submittedTask}', 'SubmittedTaskController@score')->name('score');
        }
    ]);
    RouteGenerator::mobileResource(QuizController::class, 'quiz', 'quizzes');
    RouteGenerator::mobileResource(MultiAnswerQuestionController::class, 'multiAnswerQuestion', 'multiAnswerQuestions');
    RouteGenerator::mobileResource(MultiAnswerOptionController::class, 'multiAnswerOption', 'multiAnswerOptions');
});
