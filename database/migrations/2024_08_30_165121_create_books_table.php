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
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('matter_id')->unsigned();
            $table->bigInteger('author_id')->unsigned();
            $table->bigInteger('editorial_id')->unsigned();

            $table->boolean('state')->default(true);
            $table->string('name', 300);
            $table->Integer('quantity');
            $table->Integer('year_publication')->nullable();
            $table->Integer('page_number')->nullable();
            $table->string('description', 600)->nullable();
            $table->string('image', 100)->nullable();

            $table->foreign('matter_id')->references('id')->on('matters');
            $table->foreign('author_id')->references('id')->on('authors');
            $table->foreign('editorial_id')->references('id')->on('editorials');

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
        Schema::dropIfExists('books');
    }
};
