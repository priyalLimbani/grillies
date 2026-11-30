<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_points', function (Blueprint $table) {
            $table->increments('id');
            $table->string('phone');
            $table->double('points',7,1)->default(0)->nullable();
            $table->boolean('otp_requested')->default(0)->nullable();
            $table->string('otp')->default(0)->nullable();
            $table->double('lastredeemed_pts',7,1)->default(0)->nullable();
            $table->double('lastredeemed_amount',7,1)->default(0)->nullable();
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
        Schema::dropIfExists('user_points');
    }
}
