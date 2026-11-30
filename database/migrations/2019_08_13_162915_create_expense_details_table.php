<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateExpenseDetailsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('expense_details', function (Blueprint $table) {
      $table->increments('id');
      $table->unsignedInteger('expense_id');
      $table->unsignedInteger('item_id');
      $table->unsignedInteger('quantity');
      $table->decimal('unit_value', 10, 2);
      $table->decimal('total_value', 10, 2);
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
    Schema::dropIfExists('expense_details');
  }
}
