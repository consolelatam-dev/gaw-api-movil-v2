<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClosedQuestionAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('closed_question_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('closed_question_id')->unsigned();
            $table->integer('assigned_quiz_id')->unsigned();
            $table->string('answer')->nullable();
            $table->boolean('was_correct');
            $table->timestamps();

            $table->foreign('closed_question_id')
                ->references('id')
                ->on('closed_questions')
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
        Schema::dropIfExists('closed_question_answers');
    }
}
