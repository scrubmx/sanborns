<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBenefitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('benefits', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content')->nullable();
            $table->string('excerpt')->nullable();
            $table->enum('type', ['Plus', 'Tradicional'])->default('Tradicional');
            $table->integer('alliance_id')->unsigned();
            $table->string('cities');
            $table->string('discount', 90)->nullable();
            $table->boolean('featured')->default(0);
            $table->string('web')->nullable();
            $table->text('legal');
            $table->string('image_index')->nullable();
            $table->string('image_show')->nullable();
            $table->date('expires_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('alliance_id')->references('id')->on('alliances')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('benefits');
    }
}
