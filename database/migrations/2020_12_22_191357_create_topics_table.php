<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTopicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('course_unit_id')->unsigned();
            $table->string('title', 128);
            $table->string('description')->nullable();
            $table->integer('credits')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('course_unit_id')
                ->references('id')
                ->on('course_units')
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
        Schema::dropIfExists('topics');
    }
}
