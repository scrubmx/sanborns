<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->string('name');
            $table->char('sanborns_id', 21)->nullable();
            $table->char('conekta_id', 21)->nullable();
            $table->char('openpay_id', 20)->nullable();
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
