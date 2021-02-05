<?php

use App\MultiAnswerOption;
use Illuminate\Database\Seeder;

class MultiAnswerOptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(MultiAnswerOption::class, 100)->create();
    }
}
