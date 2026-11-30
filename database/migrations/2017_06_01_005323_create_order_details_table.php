<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateOrderDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('order_id');
            $table->integer('category_id');
            $table->integer('item_id');
            $table->string('label')->nullable();
            $table->integer('quantity');
            $table->integer('bun_id')->nullable();
            $table->integer('tortilla_id')->nullable();
            $table->string('filling')->nullable();
            $table->integer('cheese_id')->nullable();
            $table->integer('extra_cheese')->nullable();
            $table->string('veggies')->default('0');
            $table->string('sauce')->default('0');
            $table->integer('grill_sauce_id')->nullable();
            $table->integer('beans_id')->nullable();
            $table->integer('salsa_id')->nullable();
            $table->integer('combo_id')->nullable();
            $table->integer('can_id')->nullable();
            $table->string('fruit_topping')->nullable();
            $table->integer('dipping_sauce')->nullable();
            $table->integer('protein')->nullable();
            $table->float('amount', 5, 2);
            $table->longtext('special_instrcution')->nullable();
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
        Schema::dropIfExists('order_details');
    }
}
