<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->string('id')->unique();
            $table->char('sanborns_id', 2)->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->mediumInteger('amount')->unsigned();
            $table->tinyInteger('frequency')->unsigned();
            $table->enum('interval', ['month', 'year']);
            $table->tinyInteger('trial_days')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plans');
    }
}
