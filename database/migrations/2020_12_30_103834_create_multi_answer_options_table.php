<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMultiAnswerOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('multi_answer_options', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('multi_answer_question_id')->unsigned();
            $table->string('content');
            $table->boolean('is_right')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('multi_answer_question_id')
                ->references('id')
                ->on('multi_answer_questions')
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
        Schema::dropIfExists('multi_answer_options');
    }
}
