<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMultiAnswerQuestionAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('multi_answer_question_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('multi_answer_question_id')->unsigned();
            $table->integer('multi_answer_option_id')->unsigned()->nullable();
            $table->integer('assigned_quiz_id')->unsigned();
            $table->boolean('was_correct');
            $table->timestamps();

            $table->foreign('multi_answer_question_id')
                ->references('id')
                ->on('multi_answer_questions')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('multi_answer_option_id')
                ->references('id')
                ->on('multi_answer_options')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('assigned_quiz_id')
                ->references('id')
                ->on('assigned_quizzes')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('multi_answer_question_answers');
    }
}
