<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('users_id');
            $table->foreignId('games_series_id');
            $table->foreignId('games_categories_id');
            $table->foreignId('games_types_id');
            $table->integer('games_parent_id')->nullable();
            $table->string('title', 250);
            $table->string('alternative_titles', 250)->nullable();
            $table->string('url', 100)->unique();
            $table->longText('sinopse');
            $table->integer('img_top')->nullable();
            $table->integer('main_art')->nullable();
            $table->tinyInteger('players')->nullable();
            $table->boolean('online')->nullable();
            $table->string('website', 250)->nullable();     
            $table->text('features')->nullable();
            $table->integer('views');            
            $table->boolean('active');            
            $table->timestamps();
            $table->softDeletes();           

            $table->foreign('users_id')->references('id')->on('users');
            $table->foreign('games_series_id')->references('id')->on('games_series');
            $table->foreign('games_consoles_id')->references('id')->on('games_consoles');
            $table->foreign('games_categories_id')->references('id')->on('games_categories');
            $table->foreign('games_types_id')->references('id')->on('games_types');
            $table->foreign('img_top')->references('id')->on('files');
            $table->foreign('main_art')->references('id')->on('files');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games');
    }
}
