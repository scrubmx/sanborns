<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->string('id')->unique();
            $table->integer('user_id')->unsigned();
            $table->string('plan_id');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('trial_end')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('paid_until')->nullable();
            $table->date('next_payment_date')
                  ->virtualAs('NULLIF(GREATEST(IFNULL(paid_until, 0), IFNULL(trial_end, 0)), 0)')
                  ->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('plan_id')->references('id')->on('plans')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
}
