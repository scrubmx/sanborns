<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->text('description')->nullable();
            $table->string('cities');
            $table->string('discount', 90)->nullable();
            $table->boolean('featured')->default(0);
            $table->string('web')->nullable();
            $table->text('legal');
            $table->enum('status', ['published', 'draft', 'scheduled'])->default('published');
            $table->date('valid_from');
            $table->date('valid_to');
            $table->string('excerpt')->nullable();
            $table->integer('category_id')->unsigned();
            $table->integer('ally_id')->unsigned();
            $table->string('index_image')->nullable();
            $table->string('single_image')->nullable();
            $table->timestamp('published_at');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('category_id')->references('id')->on('benefit_categories')->onDelete('cascade');
            $table->foreign('ally_id')->references('id')->on('alliances')->onDelete('cascade');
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
