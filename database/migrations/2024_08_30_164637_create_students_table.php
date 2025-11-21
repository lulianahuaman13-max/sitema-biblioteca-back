<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('type_student_id')->unsigned();
            $table->bigInteger('degree_id')->unsigned();
            $table->bigInteger('section_id')->unsigned();

            $table->boolean('state')->default(true);
            $table->string('dni', 20)->unique();
            $table->string('name', 70);
            $table->string('last_name', 100);
            $table->string('address', 200)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('phone', 20)->nullable();

            $table->foreign('type_student_id')->references('id')->on('type_students');
            $table->foreign('degree_id')->references('id')->on('degrees');
            $table->foreign('section_id')->references('id')->on('sections');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
};
