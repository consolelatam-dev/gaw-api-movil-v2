<?php

use App\AssignedQuiz;
use Illuminate\Database\Seeder;

class AssignedQuizzesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(AssignedQuiz::class, 10)->create();
    }
}
