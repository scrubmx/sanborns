<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExperiencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content');
            $table->text('legal');
            $table->text('excerpt');
            $table->string('location');
            $table->enum('category', ['tradicional', 'plus'])->default('tradicional');
            $table->boolean('reservable')->default(0);
            $table->smallInteger('stock')->unsigned()->default(0);
            $table->string('image_index')->nullable();
            $table->string('image_show')->nullable();
            $table->date('expires_at')->nullable();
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
        Schema::dropIfExists('experiences');
    }
}
