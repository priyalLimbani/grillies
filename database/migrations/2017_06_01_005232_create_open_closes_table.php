<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateOpenClosesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('open_closes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('restaurant_id');
            $table->string('open');
            $table->string('delivery_close')->default('0');
            $table->string('pickup_close')->default('0');
            $table->string('reason')->nullable();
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
        Schema::dropIfExists('open_closes');
    }
}
