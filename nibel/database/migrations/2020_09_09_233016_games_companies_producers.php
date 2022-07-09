<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GamesCompaniesProducers extends Migration
{
    public function up()
    {
        Schema::create('games_companies_producers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('games_companies_id');
            $table->foreignId('games_id');

            $table->foreign('games_companies_id')->references('id')->on('games_companies');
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
        Schema::dropIfExists('games_companies_producers');
    }
}
