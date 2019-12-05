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
            $table->string('payment_plan');
            $table->mediumInteger('amount')->unsigned();
            $table->char('transaction_code', 4);
            $table->char('response_code', 2)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->char('store', 3);
            $table->char('sku', 3);
            $table->tinyInteger('defer_days')->default(0);
            $table->string('sequence');
            $table->char('reference', 6);
            $table->date('sale_date')->nullable();
            $table->string('filename_uploaded', 25);
            $table->string('filename_response', 25)->nullable();
            $table->timestamps();

            $table->unique(['sanborns_id', 'sale_date']);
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
