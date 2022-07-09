<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GamesMainBoxes extends Migration
{
    public function up()
    {
        Schema::create('games_main_boxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('games_id');
            $table->foreignId('files_id');
            $table->foreignId('games_consoles_id');

            $table->foreign('games_id')->references('id')->on('games');
            $table->foreign('files_id')->references('id')->on('files');
            $table->foreign('games_consoles_id')->references('id')->on('games_consoles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games_main_boxes');
    }
}
