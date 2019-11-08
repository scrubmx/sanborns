<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArticlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->string('excerpt')->nullable();
            $table->text('content');
            $table->integer('author_id')->unsigned();
            $table->integer('category_id')->unsigned();
            $table->string('image_index')->nullable();
            $table->string('image_show')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->integer('views')->unsigned()->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('author_id')
                  ->references('id')
                  ->on('article_authors')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            $table->foreign('category_id')
                  ->references('id')
                  ->on('article_categories')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('articles');
    }
}
