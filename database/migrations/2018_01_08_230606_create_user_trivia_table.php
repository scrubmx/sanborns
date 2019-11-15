<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserTriviaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_trivia', function (Blueprint $table) {
            $table->integer('user_id')->unsigned();
            $table->integer('trivia_id')->unsigned();
            $table->tinyInteger('score')->unsigned()->default(0);
            $table->timestamp('answered_at')->nullable();

            $table->unique(['user_id', 'trivia_id']);

            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('trivia_id')->references('id')->on('trivia')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_trivia');
    }
}
