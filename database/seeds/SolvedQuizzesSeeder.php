<?php

use App\SolvedQuiz;
use Illuminate\Database\Seeder;

class SolvedQuizzesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(SolvedQuiz::class, 10)->create();
    }
}
