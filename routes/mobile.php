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
    Router::apiResource(UnitController::class);
    Router::apiResource(TopicController::class);

    Router::apiResource($tasksContext = new Context(TaskController::class), new Options([
        'merge' => function () use ($tasksContext) {
            $param = new Param('comments', $tasksContext);
            Route::post($param->getModelRouteBinding(), $param->getControllerFunction())->name($param->function);
        }
    ]));

    Router::apiResource($taskCommentContext = new Context(TaskCommentController::class), new Options([
        'except' => ['index'],
        'merge' => function () use ($taskCommentContext) {
            $param = new Param('index', $taskCommentContext);
            Route::post($param->getModelRouteBinding(), $param->getControllerFunction())->name($param->function);
        },
    ]));
    
    Router::apiResource($submittedTaskContext = new Context(SubmittedTaskController::class), new Options([
        'except' => ['index'],
        'merge' => function () use ($submittedTaskContext) {
            $param = new Param('score', $submittedTaskContext);
            Route::post($param->getModelRouteBinding(), $param->getControllerFunction())->name($param->function);
        }
    ]));
    
    Router::apiResource(QuizController::class);
    Router::apiResource(MultiAnswerQuestionController::class);
    Router::apiResource(MultiAnswerOptionController::class);
});
