<?php

use Illuminate\Database\Seeder;
use App\Quiz;
use App\MultiAnswerQuestion;
use App\MultiAnswerOption;
use App\ClosedQuestion;
use App\OpenQuestion;
use App\SolvedQuiz;
use App\Topic;
use App\Unit;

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
            factory(Topic::class, 3)->create([
                'unit_id' => $unit->id
            ])->each(function ($topic) {

                // Quizzes
                factory(Quiz::class, 2)->create([
                    'topic_id' => $topic->id
                ])->each(function ($quiz) {

                    // Solved Quizzes
                    factory(SolvedQuiz::class)->create([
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
            });
        });
    }
}
