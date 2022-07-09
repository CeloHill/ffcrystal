<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemMenus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_menus', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('users_id');
            $table->foreignId('system_modules_id');
            $table->bigInteger('system_menus_parent')->nullable();
            $table->string('title', 250);
            $table->string('icone', 100)->nullable();
            $table->string('url', 100);
            $table->string('description', 60);
            $table->boolean('order');            
            $table->boolean('active');            
            $table->timestamps();
            $table->softDeletes();           

            $table->foreign('users_id')->references('id')->on('users');
            $table->foreign('system_modules_id')->references('id')->on('system_modules');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_menus');
    }
}
