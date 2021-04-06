<?php

namespace App\Http\Controllers;

use App\Traits\CustomRequestables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignableController extends Controller
{
    use CustomRequestables;


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Generate an select query
        $selectQuery = DB::raw('title, DATE(active_until) as active_until');

        // Get the authenticated user from the Auth method
        $auth = $this->getMobileAuth();

        // Get the user assigned tasks
        $tasks = $auth->assignedTasks()->whereHas('task.topic.courseUnit', function ($query) {
            return $query->where('open', true);
        })
            ->join('tasks', 'assigned_tasks.task_id', '=', 'tasks.id')
            ->select($selectQuery)
            ->get();

        // Get the user assigned Quizzes
        $quizzes = $auth->assignedQuizzes()->whereHas('quiz.topic.courseUnit', function ($query) {
            return $query->where('open', true);
        })
            ->join('quizzes', 'assigned_quizzes.quiz_id', '=', 'quizzes.id')
            ->select($selectQuery)
            ->get();

        // Returns an succes response with the results
        return response()->success($this->format($tasks, $quizzes));
    }

    /**
     * Display an specified resource
     * 
     * @param \Illuminate\Http\Request Query parameters
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request) {
        // Variables assignation
        $date = Carbon::parse($request->input('date'))->format('Y-m-d');
        $auth = $this->getMobileAuth();

        // Request Validation
        if ($date == null) {
            return response()->error('Date is required', 400);
        }

        // Database Query
        $tasks = $auth->assignedTasks()->whereHas('task', function($query) use ($date) {
            return $query->whereRaw("date(active_until) = '$date'");
        })->with('task')->get();

        $quizzes = $auth->assignedQuizzes()->whereHas('quiz', function($query) use ($date) {
            return $query->whereRaw("date(active_until) = '$date'");
        })->with('quiz')->get();

        // Returns the response with the results
        return response()->success($this->format($tasks, $quizzes));
    }

    /**
     * Format the querys
     */
    private function format($tasks, $quizzes)
    {
        return [
            'tasks' => $tasks,
            'quizzes' => $quizzes
        ];
    }
}
