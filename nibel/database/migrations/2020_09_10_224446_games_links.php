<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GamesLinks extends Migration
{
    public function up()
    {
        Schema::create('games_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('games_id');
            $table->string('website', 250);
            $table->string('steam', 250);
            $table->string('epic', 250);
            $table->string('apple_iphone', 250);
            $table->string('apple_ipad', 250);
            $table->string('android', 250);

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
        Schema::dropIfExists('games_links');
    }
}
