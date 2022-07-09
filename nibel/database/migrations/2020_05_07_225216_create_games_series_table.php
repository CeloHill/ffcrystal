<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamesSeriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games_series', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id');
            $table->string('title')->unique();
            $table->string('description')->nullable();
            $table->integer('cover')->nullable();
            $table->integer('logo')->nullable();
            $table->timestamps();
            $table->softDeletes(); 

            $table->foreign('cover')->references('id')->on('files');
            $table->foreign('logo')->references('id')->on('files');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games_series');
    }
}
