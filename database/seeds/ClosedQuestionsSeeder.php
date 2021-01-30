<?php

use App\ClosedQuestion;
use Illuminate\Database\Seeder;

class ClosedQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(ClosedQuestion::class, 100)->create();
    }
}
