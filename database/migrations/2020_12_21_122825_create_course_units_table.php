<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCourseUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('course_units', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('teacher_course_id');
            $table->string('name', 64);
            $table->string('description')->nullable();
            $table->tinyInteger('status')->default(2);
            $table->integer('value');
            $table->float('percentage');
            $table->tinyInteger('course_unit_note');
            $table->tinyInteger('open');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('course_units');
    }
}
