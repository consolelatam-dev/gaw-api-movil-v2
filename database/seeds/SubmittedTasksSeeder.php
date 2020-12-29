<?php

use App\SubmittedTask;
use Illuminate\Database\Seeder;

class SubmittedTasksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(SubmittedTask::class, 5)->create();
    }
}
