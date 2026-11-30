<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateExpensesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('expenses', function (Blueprint $table) {
      $table->increments('id');
      $table->unsignedInteger('restaurant_id');
      $table->unsignedInteger('vendor_id');
      $table->string('status', 20)->default('Pending');
      $table->string('invoice', 60)->nullable();
      $table->decimal('total_estimated', 10, 2)->default(0);
      $table->decimal('amount', 10, 2)->default(0);
      $table->date('shipping_date')->nullable();
      $table->string('type', 20)->nullable();
      $table->string('payment_status', 20)->nullable();
      $table->string('payment_type', 20)->nullable();
      $table->string('cheque_nro', 60)->nullable();
      $table->string('cheque_status', 20)->nullable();
      $table->date('cheque_date')->nullable();
      $table->string('notes')->nullable();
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
    Schema::dropIfExists('expenses');
  }
}
