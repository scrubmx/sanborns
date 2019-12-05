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
            $table->increments('id');
            $table->unsignedInteger('sanborns_id')->unique()->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->char('phone', 10)->nullable();
            $table->enum('gender', ['male', 'female'])->nullable()->default(null);
            $table->char('state', 2)->nullable();
            $table->date('birthday')->nullable();
            $table->string('password', 60)->nullable();
            $table->char('provisional_password', 8)->nullable();
            $table->timestamp('first_login')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('state')
                  ->references('id')
                  ->on('states')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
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
