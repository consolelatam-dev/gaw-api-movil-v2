<?php

use App\MultiAnswerQuestion;
use Illuminate\Database\Seeder;

class MultiAnswerQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(MultiAnswerQuestion::class, 100)->create();
    }
}
