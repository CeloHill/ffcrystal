<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ContextMenuTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('context_menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('system_menus_id');
            $table->string('model', 200);
            $table->timestamps();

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
        Schema::dropIfExists('context_menu');
    }
}
