<?php

use App\ClosedQuestion;
use App\ClosedQuestionAnswer;
use App\DocenteCursos;
use App\MultiAnswerOption;
use App\MultiAnswerQuestion;
use App\MultiAnswerQuestionAnswer;
use App\OpenQuestion;
use App\OpenQuestionAnswer;
use App\Quiz;
use App\AssignedQuiz;
use App\AssignedTask;
use App\Task;
use App\TaskComment;
use App\Topic;
use App\CourseUnit;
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

$factory->define(CourseUnit::class, function (Generator $faker) {
    return [
        'teacher_course_id' => $faker->randomElement(DocenteCursos::where('ciclo_grado_id', 204)->where('created_at', '>=', '2021-01-01')->pluck('id')),
        'name' => $faker->words(2, true),
        'description' => $faker->words(3, true),
        'status' => 1,
        'value' => 100,
        'percentage' => $faker->boolean(25) ? 0.20 : 0.40,
        'course_unit_note' => 10,
        'open' => $faker->boolean(75)
    ];
});

$factory->define(Topic::class, function (Generator $faker) {
    return [
        // 'course_unit_id' => $faker->randomElement(CourseUnit::all()->pluck('id')),
        'title' => $faker->words(3, true),
        'description' => $faker->words(3, true),
        'credits' => $faker->numberBetween(0, 100)
    ];
});

$factory->define(Task::class, function (Generator $faker) {
    return [
        'topic_id' => 1,
        'title' => $faker->realText(64),
        'description' => $faker->realText(255),
        'value' => 10,
        'active_since' => $faker->dateTimeBetween('-1 month', 'now'),
        'active_until' => $faker->dateTimeBetween('now', '+1 month'),
        'accept_delays' => $faker->boolean
    ];
});

$factory->define(TaskComment::class, function (Generator $faker) {
    return [
        // 'task_id' => $faker->randomElement(Task::all()->pluck('id')),
        // 'user_id' => $faker->randomElement(User::all()->pluck('id')),
        'status' => $faker->boolean(75) ? 0 : 1,
        'content' => $faker->realText(64)
    ];
});

$factory->define(AssignedTask::class, function (Generator $faker) {
    // //Get and Store an example picture
    // $url = 'https://picsum.photos/200.jpg';
    // $info = pathinfo($url);
    // $info['basename'] = $faker->word . '.jpg';
    // $contents = file_get_contents($url);
    // $file = 'storage/app/tests/' . $info['basename'];
    // file_put_contents($file, $contents);

    $task = Task::find($faker->randomElement(Task::all()->pluck('id')));
    return [
        'task_id' => $task->id,
        'user_id' => 853,
        'status' => $faker->randomElement([2, 3]),
        // 'score' => 0,
        // 'mime' => null,
        // 'path' => null,
        // 'delivered_at' => Carbon::now()
    ];
});

$factory->define(Quiz::class, function (Generator $faker) {
    return [
        // 'topic_id' => $faker->randomElement(Topic::all()->pluck('id')),
        'title' => $faker->realText(64),
        'description' => $faker->realText(),
        'value' => $faker->randomElement([5, 10, 15]),
        'timing' => $faker->time(),
        'active_since' => $faker->dateTimeBetween('-1 month', 'now'),
        'active_until' => $faker->dateTimeBetween('now', '+1 month'),
        'random_questions' => $faker->boolean,
        'show_rating' => $faker->boolean
    ];
});

$factory->define(AssignedQuiz::class, function (Generator $faker) {
    return [
        'user_id' => 853,
        // 'quiz_id' => $faker->randomElement(Quiz::all()->pluck('id')),
        'status' => 0, // Assigned
        // 'commentary' => $faker->sentence,
        // 'timing' => $faker->time(),
        // 'delivered_at' => Carbon::now(),
    ];
});

$factory->define(MultiAnswerQuestion::class, function (Generator $faker) {
    return [
        'title' => $faker->realText(25),
        'description' => $faker->realText(100),
        // 'quiz_id' => $faker->randomElement(Quiz::all()->pluck('id')),
        'value' => $faker->randomElement([0.5, 1]),
    ];
});

$factory->define(MultiAnswerOption::class, function (Generator $faker) {
    // $multiAnswerQuestionIds = MultiAnswerQuestion::all()->pluck('id');
    return [
        // 'multi_answer_question_id' => $faker->randomElement($multiAnswerQuestionIds),
        'content' => $faker->words(4, true),
        'is_right' => $faker->boolean(25)
    ];
});

$factory->define(MultiAnswerQuestionAnswer::class, function (Generator $faker) {
    $multiAnswer = $faker->randomElement(MultiAnswerQuestion::all());
    return [
        'multi_answer_question_id' => $multiAnswer->id,
        'multi_answer_option_id' => $faker->randomElement($multiAnswer->options->pluck('id')),
        'assigned_quiz_id' => $multiAnswer->quiz->id,
        'was_correct' => $faker->boolean
    ];
});

$factory->define(OpenQuestion::class, function (Generator $faker) {
    return [
        // 'quiz_id' => $faker->randomElement(Quiz::all()->pluck('id')),
        'title' => $faker->sentence(2),
        'description' => $faker->realText(50),
        'value' => $faker->randomElement([0.5, 1, 2])
    ];
});

$factory->define(OpenQuestionAnswer::class, function (Generator $faker) {
    $openQuestion = $faker->randomElement(OpenQuestion::all());
    return [
        'open_question_id' => $openQuestion->id,
        'assigned_quiz_id' => $faker->randomElement(AssignedQuiz::all()->pluck('id')),
        'answer' => $faker->sentence,
        'score' => $openQuestion->value,
        'commentary' => $faker->paragraph(2)
    ];
});

$factory->define(ClosedQuestion::class, function (Generator $faker) {
    return [
        // 'quiz_id' => $faker->randomElement(Quiz::all()->pluck('id')),
        'title' => $faker->words(3, true) . '?',
        'description' => $faker->realText(50),
        'value' => $faker->randomElement([0.5, 1]),
        'strict' => $faker->boolean,
        'correct_answer' => $faker->word
    ];
});

$factory->define(ClosedQuestionAnswer::class, function (Generator $faker) {
    $closedQuestion = $faker->randomElement(ClosedQuestion::all());
    return [
        'closed_question_id' => $closedQuestion->id,
        'assigned_quiz_id' => $faker->randomElement(AssignedQuiz::all()->pluck('id')),
        'answer' => $faker->boolean ? $closedQuestion->correct_answer : $faker->word,
        'was_correct' => $faker->boolean
    ];
});
