<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('company_apartment')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('street');
            $table->string('postal_code');
            $table->string('city_provience');
            $table->string('buzzer_code')->nullable();
            $table->string('mobile_no');
            $table->string('delivery_instrcution')->nullable();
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
        Schema::dropIfExists('addresses');
    }
}
