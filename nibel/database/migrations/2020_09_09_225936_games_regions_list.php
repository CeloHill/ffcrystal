<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GamesRegionsList extends Migration
{
    public function up()
    {
        Schema::create('games_regions_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('games_regions_id');
            $table->foreignId('games_id');

            $table->foreign('games_regions_id')->references('id')->on('games_regions');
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
        Schema::dropIfExists('games_regions_list');
    }
}
