<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('event_id')->unsigned();
            $table->string('folio');
            $table->string('price')->default('Cortesia')->nullable();
            $table->string('access')->default('General')->nullable();
            $table->string('zone')->nullable();
            $table->string('row')->nullable();
            $table->string('seat')->nullable();
            $table->date('valid_to')->nullable();
            $table->date('redeemed_at')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'folio']);
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
