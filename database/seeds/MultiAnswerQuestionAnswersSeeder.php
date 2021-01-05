<?php

use App\MultiAnswerQuestionAnswer;
use Illuminate\Database\Seeder;

class MultiAnswerQuestionAnswersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(MultiAnswerQuestionAnswer::class, 10)->create();
    }
}
