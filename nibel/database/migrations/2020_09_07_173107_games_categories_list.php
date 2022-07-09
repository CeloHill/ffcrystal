<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GamesCategoriesList extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games_categories_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('games_categories_id');
            $table->foreignId('games_id');

            $table->foreign('games_categories_id')->references('id')->on('games_categories');
            $table->foreign('games_id')->references('id')->on('games');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games_categories_list');
    }
}
