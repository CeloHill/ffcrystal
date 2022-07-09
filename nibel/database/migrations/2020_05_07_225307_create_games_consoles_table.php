<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamesConsolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games_consoles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id');
            $table->string('title', 30);
            $table->string('short_title', 7);
            $table->string('company', 30);
            $table->integer('cover')->nullable();
            $table->integer('logo')->nullable();
            $table->integer('order', 3);
            $table->boolean('active'); 
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('users_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games_consoles');
    }
}
