<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contests', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('subtitle')->nullable();
            $table->text('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('web')->nullable();
            $table->text('legal')->nullable();
            $table->string('index_image')->nullable();
            $table->string('single_image')->nullable();
            $table->enum('status', ['published', 'draft', 'scheduled'])->default('published');
            $table->enum('category', ['tradicional', 'plus'])->default('tradicional');
            $table->date('closing_at')->comment('Deadline to answer the trivia');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contests');
    }
}
