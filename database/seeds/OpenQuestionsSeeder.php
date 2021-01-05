<?php

use App\OpenQuestion;
use Illuminate\Database\Seeder;

class OpenQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(OpenQuestion::class, 100)->create();
    }
}
