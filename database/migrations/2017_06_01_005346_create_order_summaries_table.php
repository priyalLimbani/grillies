<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateOrderSummariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_summaries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_id')->nullable();
            $table->integer('address_id')->nullable();
            $table->string('name')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('restaurant_id');
            $table->string('order_name')->nullable();
            $table->string('order_type_id');
            $table->string('promo_code')->nullable();
            $table->timestamp('delivery_time')->nullable();
            $table->string('order_status')->default('pending');
            $table->longtext('cancellation_reason')->nullable();
            $table->string('payment_mode')->default('cash');
            $table->string('payment_status')->default('pending');
            $table->float('orders_amount_total', 10, 2);
            $table->float('discount', 10, 2)->default('0');
            $table->integer('tip')->nullable();
            $table->float('sub_total', 10, 2);
            $table->float('tax', 10, 2);
            $table->float('grand_total', 10, 2);
            $table->boolean('is_orderby_manager')->default(0);
            $table->float('payableamount', 10, 2);
            $table->float('available_pts', 10, 2)->nullable()->default(0);
            $table->float('applied_pts', 10, 2)->nullable()->default(0);
            $table->float('applied_ptsamount', 10, 2)->nullable()->default(0);
            $table->boolean('is_points_credited')->nullable()->default(0);
            $table->float('points_debit',10,2)->nullable()->default(0);
            $table->float('points_credit',10,2)->nullable()->default(0);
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
        Schema::dropIfExists('order_summaries');
    }
}
