<?php

use App\Facades\RouteGeneratorFacade as Router;
use App\Helpers\Routing\RouteParameter as Param;
use App\Helpers\Routing\RouterContext as Context;
use App\Helpers\Routing\RouterOptions as Options;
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
    Router::apiResource($unitContext = new Context(UnitController::class), new Options([
        'merge' => function () use ($unitContext) {
            $param = new Param('topics', $unitContext);
            Route::post($param->getRoute(true), $param->getControllerFunction())->name($param->function);
        }
    ]));

    Router::apiResource($topicsContext = new Context(TopicController::class), new Options([
        'merge' => function () use ($topicsContext) {
            $tasks = new Param('tasks', $topicsContext);
            $quizzes = new Param('quizzes', $topicsContext);
            Route::post($tasks->getRoute(true), $tasks->getControllerFunction())->name($tasks->function);
            Route::post($quizzes->getRoute(true), $quizzes->getControllerFunction())->name($quizzes->function);
        }
    ]));

    Router::apiResource($tasksContext = new Context(TaskController::class), new Options([
        'merge' => function () use ($tasksContext) {
            $param = new Param('comments', $tasksContext);
            Route::post($param->getRoute(true, false), $param->getControllerFunction())->name($param->function);
        }
    ]));

    Router::apiResource(TaskCommentController::class, new Options([
        'except' => ['index', 'update'],
    ]));

    Router::apiResource($submittedTaskContext = new Context(SubmittedTaskController::class), new Options([
        'except' => ['index', 'update'],
        'merge' => function () use ($submittedTaskContext) {
            $param = new Param('setScore', $submittedTaskContext);
            Route::post($param->getRoute(true, false), $param->getControllerFunction())->name($param->function);
        }
    ]));

    Router::apiResource($quizContext = new Context(QuizController::class), new Options([
        'merge' => function () use ($quizContext) {
            $param = new Param('multiAnswerQuestions', $quizContext);
            Route::post($param->getRoute(true), $param->getControllerFunction())->name($param->function);
        }
    ]));

    Router::apiResource(MultiAnswerQuestionController::class);
    Router::apiResource(MultiAnswerOptionController::class);
});
