<?php

use App\Task;
use App\TaskComment;
use App\Topic;
use App\Unit;
use Carbon\Carbon;
use Faker\Generator;

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| Here you may define all of your model factories. Model factories give
| you a convenient way to create models for testing and seeding your
| database. Just tell the factory how a default model should look.
|
*/

$factory->define(App\User::class, function (Faker\Generator $faker) {
    static $password;

    return [
        'municipio_id' => 1,
        'first_name' => $faker->name,
        'last_name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'fecha_nacimiento' => Carbon::now(),
        'genero' => 0,
        'role' => 5,
        'password' => $password ?: $password = bcrypt('secret'),
        'remember_token' => str_random(10),
    ];
});

$factory->define(Topic::class, function (Generator $faker) {
    return [
        'unit_id' => 1,
        'title' => $faker->words(3, true),
        'description' => $faker->words(3, true),
        'credits' => $faker->numberBetween(0, 100)
    ];
});

$factory->define(Unit::class, function (Generator $faker) {
    return [
        'teacher_course_id' => 1,
        'name' => $faker->words(2, true),
        'description' => $faker->words(3, true),
        'status' => 1,
        'value' => 100,
        'percentage' => 0.20,
        'unit_note' => 10,
        'open' => $faker->boolean
    ];
});

$factory->define(Task::class, function (Generator $faker) {
    return [
        'topic_id' => 1,
        'title' => $faker->words(3, true),
        'description' => $faker->sentence,
        'value' => 10,
        'active_since' => $faker->dateTimeBetween('-1 month', 'now'),
        'active_unitl' => $faker->dateTimeBetween('now', '+1 month'),
        'accept_delays' => $faker->boolean
    ];
});

$factory->define(TaskComment::class, function (Generator $faker) {
    return [
        'task_id' => $faker->randomElement(Task::all()->pluck('id')),
        'user_id' => 1,
        'content' => $faker->sentence
    ];
});
