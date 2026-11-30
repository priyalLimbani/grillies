<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
class CreateEmployeesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('employees', function (Blueprint $table) {
      $table->increments('id');
      $table->string('first_name', 100);
      $table->string('last_name', 100);
      $table->string('phone', 100)->nullable()->blank(true);
      $table->string('email')->nullable()->blank(true);
      $table->unsignedInteger('restaurant_id');
      $table->string('employee_id', 100)->nullable()->blank(true);
      $table->string('position', 100)->nullable()->blank(true);
      $table->decimal('hours', 8,2)->nullable()->blank(true);
      $table->decimal('per_hour_amount', 8,2)->nullable()->blank(true);
      $table->decimal('lumpsum_amount',8,2)->nullable()->blank(true);
      $table->integer('lumpsum_time')->nullable()->blank(true);
      $table->boolean('disabled')->default(0);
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
    Schema::dropIfExists('employes');
  }
}
