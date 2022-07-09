<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_status_id');
            $table->foreignId('system_users_id');
            $table->string('name');
            $table->string('password');
            $table->date('birthday')->nullable();
            $table->char('sex', 1)->nullable();
            $table->char('biografy')->nullable();
            $table->boolean('active');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes(); 

            $table->foreign('users_status_id')->references('id')->on('users_status');
            $table->foreign('system_users_id')->references('id')->on('system_users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
