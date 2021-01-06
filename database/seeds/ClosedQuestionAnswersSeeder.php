<?php

use App\ClosedQuestionAnswer;
use Illuminate\Database\Seeder;

class ClosedQuestionAnswersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(ClosedQuestionAnswer::class, 50)->create();
    }
}
