<?php

use App\Facades\RouteGeneratorFacade as Router;
use App\Helpers\Routing\RouteParameter as Param;
use App\Helpers\Routing\RouterContext as Context;
use App\Http\Controllers\ClosedQuestionAnswerController;
use App\Http\Controllers\ClosedQuestionController;
use App\Http\Controllers\MultiAnswerOptionController;
use App\Http\Controllers\MultiAnswerQuestionAnswerController;
use App\Http\Controllers\MultiAnswerQuestionController;
use App\Http\Controllers\OpenQuestionAnswerController;
use App\Http\Controllers\OpenQuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AssignedQuizController;
use App\Http\Controllers\AssignedTaskController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\CourseUnitController;
use Illuminate\Support\Facades\Route;

Route::post('login', 'AuthMobileController@login');
Route::get('version', 'AuthMobileController@version')->name('version');
Route::post('change-password', 'AuthMobileController@changePassword');

Route::group(['middleware' => 'mobile'], function () {
    Route::get('logged', 'AuthMobileController@logged');
    Route::post('logout', 'AuthMobileController@logout');
    Route::post('renew', 'AuthMobileController@renew');

    // Tareas
    Route::post('tasks', 'TaskController@index');
    Route::post('addTask', 'TaskController@store');
    Route::post('showTask', 'TaskController@show');
    Route::post('updateTask', 'TaskController@update');
    Route::post('deleteTask', 'TaskController@delete');

    // Temas
    Route::post('topics', 'TopicController@index');
    Route::post('addTopic', 'TopicController@store');
    Route::post('showTopic', 'TopicController@show');
    Route::post('updateTopic', 'TopicController@update');
    Route::post('deleteTopic', 'TopicController@delete');

    // Unidades
    Route::post('courseUnits', 'CourseUnitController@index');
    Route::post('addCourseUnit', 'CourseUnitController@store');
    Route::post('showCourseUnit', 'CourseUnitController@show');
    Route::post('updateCourseUnit', 'CourseUnitController@update');
    Route::post('deleteCourseUnit', 'CourseUnitController@delete');

    // Comentarios
    Route::post('taskComments', 'TaskCommentController@index');
    Route::post('addTaskComment', 'TaskCommentController@store');
    Route::post('showTaskComment', 'TaskCommentController@show');
    Route::post('updateTaskComment', 'TaskCommentController@update');
    Route::post('deleteTaskComment', 'TaskCommentController@delete');

    Route::post('assignedTasks', 'AssignedTaskController@index');
    Route::post('showAssignedTask', 'AssignedTaskController@show');
    // Route::post('assignedTasks', 'AssignedTaskController@index');
    // Route::post('assignedTasks', 'AssignedTaskController@index');

    Route::post('deliverTask', 'AssignedTaskController@deliver');

    // Route::get('assignables', 'AssignableController@index');
    // Route::get('assignables/show', 'AssignableController@show');

    // Router::apiResource($assignedTaskContext = new Context(AssignedTaskController::class), [
    //     'except' => ['destroy', 'store'],
    //     'append' => function () use ($assignedTaskContext) {
    //         $setScore = new Param('setScore', $assignedTaskContext);
    //         $deliver = new Param('deliver', $assignedTaskContext);
    //         $download = new Param('download', $assignedTaskContext);
    //         Route::patch($setScore->getRoute(), $setScore->getControllerFunction())->name($setScore->function);
    //         Route::post($deliver->getRoute(), $deliver->getControllerFunction())->name($deliver->function);
    //         Route::get($download->getRoute(), $download->getControllerFunction())->name($download->function);
    //     }
    // ]);

    Router::apiResource($quizContext = new Context(QuizController::class), [
        'append' => function () use ($quizContext) {
            $multiAnswer = new Param('multiAnswerQuestions', $quizContext);
            $open = new Param('openQuestions', $quizContext);
            $closed = new Param('closedQuestions', $quizContext);
            Route::get($multiAnswer->getRoute(), $multiAnswer->getControllerFunction())->name($multiAnswer->function);
            Route::get($open->getRoute(), $open->getControllerFunction())->name($open->function);
            Route::get($closed->getRoute(), $closed->getControllerFunction())->name($closed->function);
        }
    ]);

    Router::apiResource($assignedQuizContext = new Context(AssignedQuizController::class), [
        'append' => function () use ($assignedQuizContext) {
            $setCommentary = new Param('setCommentary', $assignedQuizContext);
            $deliver = new Param('deliver', $assignedQuizContext);
            Route::patch($setCommentary->getRoute(), $setCommentary->getControllerFunction())->name($setCommentary->function);
            Route::post($deliver->getRoute(), $deliver->getControllerFunction())->name($deliver->function);
        },
        'except' => ['store']
    ]);

    Router::apiResource($multiAnswerQuestionContext = new Context(MultiAnswerQuestionController::class), [
        'except' => ['index'],
        'append' => function () use ($multiAnswerQuestionContext) {
            $options = new Param('options', $multiAnswerQuestionContext);
            Route::get($options->getRoute(), $options->getControllerFunction())->name($options->function);
        }
    ]);

    Router::apiResource(MultiAnswerQuestionAnswerController::class, [
        'except' => ['index', 'update', 'destroy']
    ]);

    Router::apiResource(MultiAnswerOptionController::class, [
        'except' => ['index'],
    ]);

    Router::apiResource(OpenQuestionController::class, [
        'except' => ['index']
    ]);

    Router::apiResource($openQuestionAnswerContext = new Context(OpenQuestionAnswerController::class), [
        'except' => ['index', 'destroy'],
        'append' => function () use ($openQuestionAnswerContext) {
            $setCommentary = new Param('rate', $openQuestionAnswerContext);
            Route::patch($setCommentary->getRoute(), $setCommentary->getControllerFunction())->name($setCommentary->function);
        }
    ]);

    Router::apiResource(ClosedQuestionController::class, [
        'except' => ['index']
    ]);

    Router::apiResource(ClosedQuestionAnswerController::class, [
        'except' => ['index', 'update', 'destroy']
    ]);
    Route::post('test', 'TestController@test');
    
    // chat
    Route::get('user-chat/{id}', 'Chat\UserChatController@loggedInUserChat');
    Route::post('user-contacts', 'Chat\UserChatController@chatUserContactList');
    Route::post('new-message', 'MessageController@store');
    Route::post('messages', 'MessageController@messagesBetweenTwoUsers');
    Route::post('user-status', 'Chat\UserChatController@userChatStatus');
});
