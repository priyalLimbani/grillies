<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateCashRegistersTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('cash_registers', function (Blueprint $table) {
      $table->increments('id');
      $table->unsignedInteger('restaurant_id');
      $table->date('date');
      $table->string('status', 20);
      $table->integer('b_100')->default(0);
      $table->integer('b_50')->default(0);
      $table->integer('b_20')->default(0);
      $table->integer('b_10')->default(0);
      $table->integer('b_5')->default(0);
      $table->integer('b_2')->default(0);
      $table->integer('b_1')->default(0);
      $table->integer('b_025')->default(0);
      $table->integer('b_010')->default(0);
      $table->integer('b_005')->default(0);
      $table->decimal('total', 10,2)->default(0);
      $table->decimal('till', 10,2)->default(250.00);
      $table->decimal('cash_web', 10,2)->default(0);
      $table->decimal('cash_instore', 10,2)->default(0);
      $table->decimal('cash_expense', 10,2)->default(0);
      $table->text('cash_providers')->nullable();
      $table->decimal('difference', 10,2)->default(0);
      $table->string('done_by', 100);
      $table->timestamps();
      $table->unique(['restaurant_id', 'date', 'status'], 'cash_register_restaurant_date_status_unique');
    });
  }
  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('cash_registers');
  }
}
