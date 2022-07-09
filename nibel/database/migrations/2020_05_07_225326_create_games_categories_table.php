<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamesCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('games_categories_group_id');
            $table->string('title', 30);
            $table->boolean('active');
            $table->timestamps();

            $table->foreign('games_categories_group_id')->references('id')->on('games_categories_group');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games_categories');
    }
}
