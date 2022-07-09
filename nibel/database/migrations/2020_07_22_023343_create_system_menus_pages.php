<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemMenusPages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_menus_pages', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('users_id');
            $table->foreignId('system_menus_id');
            $table->string('title', 250);
            $table->string('subtitle', 250)->nullable();
            $table->string('actions', 250)->nullable();
            $table->string('title_singular', 500)->nullable();
            $table->string('search_placeholder', 500)->nullable();
            $table->string('api_main_url', 100)->nullable();
            $table->boolean('active');
            $table->timestamps();
            $table->softDeletes();           

            $table->foreign('users_id')->references('id')->on('users');
            $table->foreign('system_menus_id')->references('id')->on('system_menus');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('system_menus_pages', function (Blueprint $table) {
            //
        });
    }
}
