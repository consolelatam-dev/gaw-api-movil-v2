<?php

use Illuminate\Database\Seeder;
use App\Quiz;
use App\MultiAnswerQuestion;
use App\MultiAnswerOption;
use App\ClosedQuestion;
use App\OpenQuestion;
use App\AssignedQuiz;
use App\AssignedTask;
use App\Task;
use App\TaskComment;
use App\Topic;
use App\Unit;
use App\User;

class SpecificSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Units
        factory(Unit::class, 4)->create()->each(function ($unit) {

            // Topics
            factory(Topic::class, 4)->create([
                'unit_id' => $unit->id
            ])->each(function ($topic) {

                // Quizzes
                factory(Quiz::class, 3)->create([
                    'topic_id' => $topic->id
                ])->each(function ($quiz) {

                    // Solved Quizzes
                    factory(AssignedQuiz::class)->create([
                        'quiz_id' => $quiz->id
                    ]);

                    // Open Questions
                    factory(OpenQuestion::class, 2)->create([
                        'quiz_id' => $quiz->id
                    ]);

                    // Closed Questions
                    factory(ClosedQuestion::class, 2)->create([
                        'quiz_id' => $quiz->id
                    ]);

                    // Multi Answer Questions
                    factory(MultiAnswerQuestion::class, 3)->create([
                        'quiz_id' => $quiz->id
                    ])->each(function ($multiAnswerQuestion) {

                        // Multi Answer Options
                        factory(MultiAnswerOption::class, 4)->create([
                            'multi_answer_question_id' => $multiAnswerQuestion->id
                        ]);
                    });
                });

                // Task
                factory(Task::class, 3)->create([
                    'topic_id' => $topic->id
                ])->each(function ($task) {

                    // Task Comment
                    factory(TaskComment::class, 10)->create([
                        'task_id' => $task->id,
                    ]);

                    factory(AssignedTask::class)->create([
                        'task_id' => $task->id,
                        'status' => 0,
                    ]);
                });
            });
        });
    }
}
