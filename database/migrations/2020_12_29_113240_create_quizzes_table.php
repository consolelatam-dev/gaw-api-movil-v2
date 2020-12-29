<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('topic_id')->unsigned();
            $table->string('title', 64);
            $table->string('description')->nullable();
            $table->float('value');
            $table->time('timing')->nullable();
            $table->timestamp('active_since')->useCurrent();
            $table->timestamp('active_until')->useCurrent();
            $table->boolean('random_questions')->default(false);
            $table->boolean('show_rating')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('topic_id')
                ->references('id')
                ->on('topics')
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
        Schema::dropIfExists('quizzes');
    }
}
