<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRedemptionSystemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('redemption_systems', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('minimum_redemption')->default(0)->nullable();
            $table->decimal('amount',7,2)->default(0)->nullable();;
            $table->decimal('points',7,2)->default(0)->nullable();;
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
        Schema::dropIfExists('redemption_systems');
    }
}
