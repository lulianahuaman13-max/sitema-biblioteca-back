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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('book_id')->unsigned();
            $table->bigInteger('student_id')->unsigned();
            $table->bigInteger('user_id')->unsigned()->comment('ID del Usuario que registro');

            $table->boolean('state')->default(0);
            $table->date('loan_date');
            $table->date('return_date');
            $table->Integer('quantity');
            $table->string('observation')->nullable();

            $table->foreign('book_id')->references('id')->on('books');
            $table->foreign('student_id')->references('id')->on('students');
            $table->foreign('user_id')->references('id')->on('users');
            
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
        Schema::dropIfExists('loans');
    }
};
