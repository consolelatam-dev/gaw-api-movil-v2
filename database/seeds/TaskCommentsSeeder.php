<?php

use App\TaskComment;
use Illuminate\Database\Seeder;

class TaskCommentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(TaskComment::class, 20)->create();
    }
}
