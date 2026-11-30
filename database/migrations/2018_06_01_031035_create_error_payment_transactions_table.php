<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateErrorPaymentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('error_payment_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('error_payment_detail_id')->nullable();
            $table->string('order_id')->nullable();
            $table->string('CardType')->nullable();
            $table->string('TransAmount')->nullable();
            $table->string('TxnNumber')->nullable();
            $table->string('ReceiptId')->nullable();
            $table->string('TransType')->nullable();
            $table->string('ReferenceNum')->nullable();
            $table->string('ResponseCode')->nullable();
            $table->string('ISO')->nullable();
            $table->string('Message')->nullable();
            $table->string('IsVisaDebit')->nullable();
            $table->string('AuthCode')->nullable();
            $table->string('Complete')->nullable();
            $table->string('TransDate')->nullable();
            $table->string('TransTime')->nullable();
            $table->string('Ticket')->nullable();
            $table->string('TimedOut')->nullable();
            $table->string('StatusCode')->nullable();
            $table->string('StatusMessage')->nullable();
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
        Schema::dropIfExists('error_payment_transactions');
    }
}
