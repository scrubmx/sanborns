<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChargesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('charges', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('sanborns_id')->unsigned();
            $table->mediumInteger('amount')->unsigned();
            $table->char('transaction_code', 3);
            $table->char('response_code', 2)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->char('store', 3);
            $table->char('sku', 3);
            $table->tinyInteger('defer_days')->default(0);
            $table->string('payment_plan');
            $table->string('sequence');
            $table->char('reference', 6);
            $table->date('sale_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('charges');
    }
}
