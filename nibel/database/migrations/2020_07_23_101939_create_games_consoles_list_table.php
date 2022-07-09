<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamesConsolesListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games_consoles_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('games_consoles_id');
            $table->foreignId('games_id');

            $table->foreign('games_consoles_id')->references('id')->on('games_consoles');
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
        Schema::dropIfExists('games_consoles_list');
    }
}
