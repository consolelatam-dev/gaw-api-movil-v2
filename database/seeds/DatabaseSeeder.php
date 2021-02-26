<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(SpecificSeeder::class);
        // $this->call(CourseUnitsSeeder::class);
        // $this->call(TopicsSeeder::class);
        // $this->call(TasksSeeder::class);
        // $this->call(TaskCommentsSeeder::class);
        // $this->call(AssignedTasksSeeder::class);
        // $this->call(QuizzesSeeder::class);
        // $this->call(AssignedQuizzesSeeder::class);
        // $this->call(MultiAnswerQuestionsSeeder::class);
        // $this->call(MultiAnswerOptionsSeeder::class);
        // $this->call(MultiAnswerQuestionAnswersSeeder::class);
        // $this->call(OpenQuestionsSeeder::class);
        // $this->call(OpenQuestionAnswersSeeder::class);
        // $this->call(ClosedQuestionsSeeder::class);
        // $this->call(ClosedQuestionAnswersSeeder::class);
    }
}
