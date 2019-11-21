<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->date('birthday')->nullable();
            $table->char('rfc', 13);
            $table->enum('gender', ['male', 'female'])->nullable()->default(null);
            $table->string('email');
            $table->char('phone', 10);
            $table->char('mobile', 10);
            $table->string('address');
            $table->string('address_number_exterior');
            $table->string('address_number_interior');
            $table->char('postal_code', 5);
            $table->char('state', 3);
            $table->string('municipality');
            $table->string('colony');
            $table->string('housing_status');
            $table->bigInteger('rent')->unsigned()->nullable();
            $table->tinyInteger('economic_dependents')->unsigned()->nullable();
            $table->tinyInteger('years_in_current_residence')->unsigned()->nullable();
            $table->boolean('currently_working')->default(0);
            $table->boolean('years_in_current_work')->default(0);
            $table->boolean('contacted')->default(0);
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
        Schema::dropIfExists('leads');
    }
}
