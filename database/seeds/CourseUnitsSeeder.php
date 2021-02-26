<?php

use App\CourseUnit;
use Illuminate\Database\Seeder;

class CourseUnitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(CourseUnit::class, 10)->create();
    }
}
