<?php

use App\OpenQuestionAnswer;
use Illuminate\Database\Seeder;

class OpenQuestionAnswersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(OpenQuestionAnswer::class, 50)->create();
    }
}
