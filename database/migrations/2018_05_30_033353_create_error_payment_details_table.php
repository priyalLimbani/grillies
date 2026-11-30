<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateErrorPaymentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('error_payment_details', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->integer('no_of_transaction');
            $table->float('actual_amount', 8, 2);
            $table->float('amount_paid', 8, 2);
            $table->float('amount_due', 8, 2);
            $table->string('clear_amount')->nullable();
            $table->integer('error_payment_transaction_id')->nullable();
            $table->string('paymentmode')->nullable();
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
        Schema::dropIfExists('error_payment_details');
    }
}
