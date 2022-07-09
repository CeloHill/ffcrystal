<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('files', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('users_id');
            $table->foreignId('files_types_id');
            $table->string('title', 250);
            $table->string('original_title', 250);
            $table->string('folder', 250);
            $table->string('description', 250);
            $table->string('extension', 5);
            $table->bigInteger('size');
            $table->boolean('active');            
            $table->timestamps();
            $table->softDeletes();           

            $table->foreign('users_id')->references('id')->on('user');
            $table->foreign('files_types_id')->references('id')->on('file_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('files');
    }
}
