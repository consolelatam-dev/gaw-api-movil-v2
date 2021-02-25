<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOpenQuestionAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('open_question_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('open_question_id')->unsigned();
            $table->integer('assigned_quiz_id')->unsigned();
            $table->string('answer')->nullable();
            $table->float('score')->nullable();
            $table->string('commentary')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('open_question_id')
                ->references('id')
                ->on('open_questions')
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
        Schema::dropIfExists('open_question_answers');
    }
}
