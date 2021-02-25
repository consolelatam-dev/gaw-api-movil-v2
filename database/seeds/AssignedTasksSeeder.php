<?php

use App\AssignedTask;
use Illuminate\Database\Seeder;

class AssignedTasksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(AssignedTask::class, 5)->create();
    }
}
